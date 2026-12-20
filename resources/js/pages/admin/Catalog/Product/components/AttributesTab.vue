<template>
    <div class="tab-pane fade" id="custom-tabs-attributes" role="tabpanel"
        aria-labelledby="tab-attributes">
        <!-- User-Friendly Toolbar -->
        <div class="d-flex flex-wrap align-items-center justify-content-between mb-3 pb-2 border-bottom gap-2">
            <div class="d-flex flex-wrap align-items-center gap-1">
                <button type="button" class="btn btn-sm mr-1 mb-1"
                    :class="activeGroupFilter === 'all' ? 'btn-dark font-weight-bold' : 'btn-outline-secondary'"
                    @click="activeGroupFilter = 'all'">
                    All ({{ attributesList.length }})
                </button>
                <button v-for="g in orderedGroups" :key="g.id" type="button" class="btn btn-sm mr-1 mb-1"
                    :class="String(activeGroupFilter) === String(g.id)
                        ? (isCompareGroup(g) ? 'btn-primary font-weight-bold' : 'btn-info font-weight-bold')
                        : (isCompareGroup(g) ? 'btn-outline-primary' : 'btn-outline-secondary')"
                    @click="activeGroupFilter = String(g.id)">
                    <i v-if="isCompareGroup(g)" class="fas fa-columns mr-1"></i>
                    {{ g.name }} ({{ countByGroup(g.id) }})
                </button>
            </div>

            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-outline-primary mr-2 font-weight-bold"
                    @click="showImportModal = true">
                    <i class="fas fa-file-import mr-1"></i> Import from Product
                </button>
                <button v-if="compareGroup" type="button" class="btn btn-sm btn-info mr-2 font-weight-bold"
                    @click="addAttributeRow(compareGroup.id)">
                    <i class="fas fa-plus mr-1"></i> Add Compare Spec
                </button>
                <button type="button" class="btn btn-sm btn-primary font-weight-bold"
                    @click="addAttributeRow(activeGroupFilter !== 'all' ? Number(activeGroupFilter) : '')">
                    <i class="fas fa-plus mr-1"></i> Add Attribute
                </button>
            </div>
        </div>

        <!-- Quick-Pick Attribute Name Suggestions for Active Group -->
        <div v-if="activeGroupSuggestions.length > 0" class="alert alert-light border py-2 px-3 mb-3">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-1">
                <span class="small font-weight-bold text-muted">
                    <i class="fas fa-magic text-primary mr-1"></i> Quick-add {{ activeGroupName }} specs:
                </span>
                <button type="button" class="btn btn-xs btn-primary rounded-pill px-2 py-0 font-weight-bold"
                    @click="addAllSuggestedAttributes(Number(activeGroupFilter))">
                    + Add All ({{ activeGroupSuggestions.length }})
                </button>
            </div>
            <div class="d-flex flex-wrap align-items-center">
                <button v-for="sName in activeGroupSuggestions" :key="sName" type="button"
                    class="btn btn-xs btn-outline-primary rounded-pill mr-1 mb-1 px-2 py-0"
                    @click="addSuggestedAttribute(Number(activeGroupFilter), sName)">
                    + {{ sName }}
                </button>
            </div>
        </div>

        <!-- Attributes Table -->
        <div v-if="visibleRows.length === 0" class="alert alert-info mb-0">
            <i class="fas fa-info-circle mr-1"></i>
            No attributes in this view yet. Click <strong>Add Attribute</strong>, use a quick-add suggestion, or
            <strong>Import from Product</strong>.
        </div>

        <div v-else class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 22%;">Attribute Group</th>
                        <th style="width: 24%;">Attribute Name</th>
                        <th>Details / Text</th>
                        <th style="width: 100px;">Sort Order</th>
                        <th style="width: 70px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="{ attr, realIndex } in visibleRows" :key="realIndex"
                        :class="{ 'table-primary-subtle': isCompareGroupId(attr.attribute_group_id) }">
                        <td>
                            <select class="form-control form-control-sm" v-model="attr.attribute_group_id" required>
                                <option value="">-- Select Group --</option>
                                <option v-for="g in orderedGroups" :key="g.id" :value="g.id">
                                    {{ g.name }}{{ isCompareGroup(g) ? ' (Compare Page)' : '' }}
                                </option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" v-model="attr.name"
                                :list="'attr-suggestions-' + (attr.attribute_group_id || 'all')"
                                placeholder="e.g. CADR Rating" required />
                            <datalist :id="'attr-suggestions-' + (attr.attribute_group_id || 'all')">
                                <option v-for="s in suggestionsForGroup(attr.attribute_group_id)" :key="s" :value="s" />
                            </datalist>
                        </td>
                        <td>
                            <textarea class="form-control form-control-sm" v-model="attr.details"
                                rows="1" placeholder="Enter specification value..."></textarea>
                        </td>
                        <td>
                            <input min="0" type="number" class="form-control form-control-sm"
                                v-model.number="attr.sort_order" />
                        </td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                title="Remove attribute"
                                @click="removeAttributeRow(realIndex)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <AttributeImportModal
            :show="showImportModal"
            :attribute-groups="orderedGroups"
            :current-product-id="currentProductId"
            @close="showImportModal = false"
            @import="handleImport"
        />
    </div>
</template>

<script setup>
import axios from 'axios';
import { computed, onMounted, ref } from 'vue';
import { useToast } from '@/composables/useToast';
import AttributeImportModal from './AttributeImportModal.vue';

const props = defineProps({
    modelValue: { type: Object, default: null },
    form: { type: Object, default: null },
    attributeGroups: { type: Array, default: () => [] },
    currentProductId: { type: [Number, String], default: null },
});

const emit = defineEmits(['attributeAdded', 'attributeRemoved']);

const toast = useToast();
const activeGroupFilter = ref('all');
const showImportModal = ref(false);
const suggestionsByGroup = ref({});

const formData = computed(() => props.form || props.modelValue || {});
const attributesList = computed(() => formData.value.attributes || []);

const isCompareGroup = (g) => String(g?.name || '').trim().toLowerCase() === 'compare';
const compareGroup = computed(() => props.attributeGroups.find(isCompareGroup) || null);
const isCompareGroupId = (gid) => compareGroup.value && Number(gid) === Number(compareGroup.value.id);

const orderedGroups = computed(() => {
    return [...props.attributeGroups].sort((a, b) => {
        const ac = isCompareGroup(a);
        const bc = isCompareGroup(b);
        return ac === bc ? 0 : ac ? -1 : 1;
    });
});

const countByGroup = (groupId) =>
    attributesList.value.filter((a) => Number(a.attribute_group_id) === Number(groupId)).length;

const visibleRows = computed(() => {
    return attributesList.value
        .map((attr, realIndex) => ({ attr, realIndex }))
        .filter(({ attr }) => {
            if (activeGroupFilter.value === 'all') return true;
            return String(attr.attribute_group_id) === String(activeGroupFilter.value);
        });
});

const suggestionsForGroup = (gid) => {
    if (!gid) return [];
    return suggestionsByGroup.value[String(gid)] || [];
};

const activeGroupName = computed(() => {
    if (activeGroupFilter.value === 'all') return '';
    const g = props.attributeGroups.find((item) => String(item.id) === String(activeGroupFilter.value));
    return g ? g.name : '';
});

const activeGroupSuggestions = computed(() => {
    if (activeGroupFilter.value === 'all') return [];
    const existingNames = new Set(
        attributesList.value
            .filter((a) => String(a.attribute_group_id) === String(activeGroupFilter.value))
            .map((a) => String(a.name || '').trim().toLowerCase())
    );
    return suggestionsForGroup(activeGroupFilter.value).filter(
        (name) => !existingNames.has(name.trim().toLowerCase())
    );
});

const nextSortOrder = (groupId) => {
    const sameGroup = attributesList.value.filter((a) => Number(a.attribute_group_id) === Number(groupId));
    if (sameGroup.length === 0) return 0;
    return Math.max(...sameGroup.map((a) => Number(a.sort_order || 0))) + 1;
};

const addAttributeRow = (presetGroupId = '', presetName = '') => {
    if (!formData.value.attributes) {
        formData.value.attributes = [];
    }
    const gid = presetGroupId || '';
    const newAttr = {
        attribute_group_id: gid,
        name: presetName,
        details: '',
        sort_order: gid ? nextSortOrder(gid) : formData.value.attributes.length,
    };
    formData.value.attributes.push(newAttr);
    emit('attributeAdded', newAttr);
};

const addSuggestedAttribute = (groupId, name) => {
    addAttributeRow(groupId, name);
};

const addAllSuggestedAttributes = (groupId) => {
    activeGroupSuggestions.value.forEach((name) => {
        addAttributeRow(groupId, name);
    });
};

const removeAttributeRow = (index) => {
    if (formData.value.attributes) {
        formData.value.attributes.splice(index, 1);
        emit('attributeRemoved', index);
    }
};

const handleImport = ({ rows, mode }) => {
    if (!formData.value.attributes) {
        formData.value.attributes = [];
    }

    if (mode === 'replace') {
        formData.value.attributes = rows.map((r) => ({ ...r }));
        toast.success(`Replaced with ${rows.length} imported attribute(s).`);
        return;
    }

    const existingKeys = new Set(
        formData.value.attributes.map(
            (a) => `${a.attribute_group_id}::${String(a.name || '').trim().toLowerCase()}`
        )
    );

    let added = 0;
    rows.forEach((r) => {
        const key = `${r.attribute_group_id}::${String(r.name || '').trim().toLowerCase()}`;
        if (!existingKeys.has(key)) {
            formData.value.attributes.push({ ...r });
            existingKeys.add(key);
            added++;
        }
    });

    if (added > 0) {
        toast.success(`Imported ${added} new attribute(s).`);
    } else {
        toast.info('All selected attributes already exist on this product.');
    }
};

onMounted(async () => {
    try {
        const res = await axios.get('/api/product-attribute-groups/suggestions');
        suggestionsByGroup.value = res.data?.data || {};
    } catch (e) {
        console.error('Failed to load attribute name suggestions:', e);
    }
});
</script>

<style scoped>
.table-primary-subtle {
    background-color: rgba(0, 149, 218, 0.05);
}
</style>
