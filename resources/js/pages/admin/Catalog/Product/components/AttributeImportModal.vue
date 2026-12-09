<template>
    <div v-if="show" class="modal fade show d-block" tabindex="-1" role="dialog"
        style="background: rgba(15, 23, 42, 0.55); z-index: 1060;" @click.self="$emit('close')">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-file-import mr-2"></i> Import Attributes from Another Product
                    </h5>
                    <button type="button" class="close text-white" aria-label="Close" @click="$emit('close')">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <!-- Step 1: Select Source Product -->
                    <div class="form-group">
                        <label class="font-weight-bold">1. Select Source Product</label>
                        <div class="input-group input-group-sm mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                            </div>
                            <input v-model="productSearch" type="text" class="form-control"
                                placeholder="Search product by name..." />
                        </div>
                        <select v-model="selectedProductId" class="form-control" :disabled="loadingProducts"
                            @change="fetchSourceAttributes">
                            <option value="">
                                {{ loadingProducts ? 'Loading products...' : '-- Choose a product to import from --' }}
                            </option>
                            <option v-for="p in filteredProducts" :key="p.id" :value="p.id">
                                {{ p.name }}{{ p.model ? ` (${p.model})` : '' }}
                            </option>
                        </select>
                    </div>

                    <!-- Loading State -->
                    <div v-if="loadingAttributes" class="text-center py-4 text-muted">
                        <i class="fas fa-spinner fa-spin fa-lg mr-2"></i> Loading product attributes...
                    </div>

                    <!-- Empty State -->
                    <div v-else-if="selectedProductId && sourceAttributes.length === 0"
                        class="alert alert-warning mb-0">
                        <i class="fas fa-info-circle mr-1"></i> This product has no attributes configured.
                    </div>

                    <!-- Step 2 & 3: Select Attributes & Copy Options -->
                    <template v-else-if="sourceAttributes.length > 0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-2 gap-2">
                            <label class="font-weight-bold mb-0">2. Choose Attributes to Copy</label>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" @click="selectAll">
                                    Select All
                                </button>
                                <button v-if="hasCompareAttributes" type="button" class="btn btn-outline-info"
                                    @click="selectOnlyCompare">
                                    Only Compare
                                </button>
                                <button type="button" class="btn btn-outline-secondary" @click="clearSelection">
                                    Clear
                                </button>
                            </div>
                        </div>

                        <div class="border rounded p-2 mb-3" style="max-height: 280px; overflow-y: auto; background: #f8fafc;">
                            <div v-for="grp in groupedSourceAttributes" :key="grp.groupId" class="card mb-2 border shadow-none">
                                <div class="card-header py-2 px-3 bg-white d-flex align-items-center justify-content-between">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input"
                                            :id="'imp-grp-' + grp.groupId"
                                            :checked="isGroupFullySelected(grp)"
                                            @change="toggleGroup(grp, $event.target.checked)" />
                                        <label class="custom-control-label font-weight-bold"
                                            :for="'imp-grp-' + grp.groupId">
                                            {{ grp.groupName }}
                                            <span v-if="grp.isCompare" class="badge badge-primary ml-1">Compare</span>
                                        </label>
                                    </div>
                                    <span class="badge badge-light border">{{ grp.items.length }} items</span>
                                </div>
                                <div class="card-body py-2 px-3">
                                    <div v-for="item in grp.items" :key="item._uid"
                                        class="custom-control custom-checkbox py-1 border-bottom last-border-0">
                                        <input type="checkbox" class="custom-control-input"
                                            :id="'imp-attr-' + item._uid"
                                            v-model="selectedUids"
                                            :value="item._uid" />
                                        <label class="custom-control-label d-flex justify-content-between w-100"
                                            :for="'imp-attr-' + item._uid">
                                            <span class="font-weight-600 text-dark">{{ item.name }}</span>
                                            <small class="text-muted text-truncate ml-3" style="max-width: 260px;">
                                                {{ item.details || '—' }}
                                            </small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Admin Copy Behavior Options -->
                        <div class="card bg-light border mb-0">
                            <div class="card-body py-2 px-3">
                                <div class="font-weight-bold small text-uppercase text-muted mb-2">
                                    3. Copy Options
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-md-6 mb-2 mb-md-0">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="copyDetailsToggle"
                                                v-model="copyDetails" />
                                            <label class="custom-control-label font-weight-bold" for="copyDetailsToggle">
                                                Copy Details / Values too
                                            </label>
                                        </div>
                                        <small class="text-muted d-block">
                                            {{ copyDetails ? 'Existing values will be copied.' : 'Only attribute names & groups will be copied (details left blank).' }}
                                        </small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="small font-weight-bold mb-1 d-block">Import Mode</label>
                                        <select v-model="importMode" class="custom-select custom-select-sm">
                                            <option value="append">Append (skip duplicates)</option>
                                            <option value="replace">Replace existing attributes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="$emit('close')">Cancel</button>
                    <button type="button" class="btn btn-primary font-weight-bold"
                        :disabled="selectedUids.length === 0"
                        @click="confirmImport">
                        <i class="fas fa-check mr-1"></i> Import Selected ({{ selectedUids.length }})
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import axios from 'axios';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    show: { type: Boolean, default: false },
    attributeGroups: { type: Array, default: () => [] },
    currentProductId: { type: [Number, String], default: null },
});

const emit = defineEmits(['close', 'import']);

const products = ref([]);
const loadingProducts = ref(false);
const productSearch = ref('');
const selectedProductId = ref('');
const sourceAttributes = ref([]);
const loadingAttributes = ref(false);
const selectedUids = ref([]);
const copyDetails = ref(false);
const importMode = ref('append');

const loadProducts = async () => {
    if (products.value.length > 0) return;
    loadingProducts.value = true;
    try {
        const res = await axios.get('/api/products/all-dropdown?all=1');
        products.value = Array.isArray(res.data?.data) ? res.data.data : [];
    } catch (e) {
        console.error('Failed to load products for attribute import:', e);
    } finally {
        loadingProducts.value = false;
    }
};

watch(() => props.show, (isOpen) => {
    if (isOpen) {
        loadProducts();
    }
});

const filteredProducts = computed(() => {
    const term = productSearch.value.trim().toLowerCase();
    return products.value.filter((p) => {
        if (props.currentProductId && Number(p.id) === Number(props.currentProductId)) {
            return false;
        }
        if (!term) return true;
        return String(p.name || '').toLowerCase().includes(term) ||
            String(p.model || '').toLowerCase().includes(term);
    });
});

const groupLookup = computed(() => {
    const map = {};
    props.attributeGroups.forEach((g) => {
        map[String(g.id)] = g.name;
    });
    return map;
});

const fetchSourceAttributes = async () => {
    sourceAttributes.value = [];
    selectedUids.value = [];
    if (!selectedProductId.value) return;

    loadingAttributes.value = true;
    try {
        const res = await axios.get(`/api/products/${selectedProductId.value}`);
        const prod = res.data?.data || {};
        const raw = prod.product_attributes || prod.attributes || [];
        sourceAttributes.value = raw.map((a, idx) => ({
            _uid: `${a.id || idx}-${a.attribute_group_id}-${idx}`,
            attribute_group_id: a.attribute_group_id,
            name: a.name || '',
            details: a.details || '',
            sort_order: Number(a.sort_order ?? idx),
        }));
        selectedUids.value = sourceAttributes.value.map((a) => a._uid);
    } catch (e) {
        console.error('Failed to load source product attributes:', e);
    } finally {
        loadingAttributes.value = false;
    }
};

const groupedSourceAttributes = computed(() => {
    const groups = {};
    sourceAttributes.value.forEach((item) => {
        const gid = String(item.attribute_group_id || '0');
        const gName = groupLookup.value[gid] || 'Other';
        if (!groups[gid]) {
            groups[gid] = {
                groupId: gid,
                groupName: gName,
                isCompare: gName.trim().toLowerCase() === 'compare',
                items: [],
            };
        }
        groups[gid].items.push(item);
    });
    return Object.values(groups).sort((a, b) => (a.isCompare === b.isCompare ? 0 : a.isCompare ? -1 : 1));
});

const hasCompareAttributes = computed(() => groupedSourceAttributes.value.some((g) => g.isCompare));

const isGroupFullySelected = (grp) =>
    grp.items.length > 0 && grp.items.every((item) => selectedUids.value.includes(item._uid));

const toggleGroup = (grp, checked) => {
    const grpUids = grp.items.map((i) => i._uid);
    if (checked) {
        selectedUids.value = Array.from(new Set([...selectedUids.value, ...grpUids]));
    } else {
        selectedUids.value = selectedUids.value.filter((uid) => !grpUids.includes(uid));
    }
};

const selectAll = () => {
    selectedUids.value = sourceAttributes.value.map((a) => a._uid);
};

const selectOnlyCompare = () => {
    const compareGrp = groupedSourceAttributes.value.find((g) => g.isCompare);
    selectedUids.value = compareGrp ? compareGrp.items.map((i) => i._uid) : [];
};

const clearSelection = () => {
    selectedUids.value = [];
};

const confirmImport = () => {
    const chosen = sourceAttributes.value
        .filter((a) => selectedUids.value.includes(a._uid))
        .map((a) => ({
            attribute_group_id: a.attribute_group_id,
            name: a.name,
            details: copyDetails.value ? (a.details || '') : '',
            sort_order: a.sort_order,
        }));

    emit('import', {
        rows: chosen,
        mode: importMode.value,
    });
    emit('close');
};
</script>
