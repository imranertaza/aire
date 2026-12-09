<template>
  <div
    :id="s.customId || undefined"
    class="block-render-categories"
    :class="[
      s.customClass,
      {
        'd-none d-md-block': s.hideMobile,
        'd-md-none d-lg-block': s.hideTablet,
        'd-lg-none': s.hideDesktop
      }
    ]"
    :style="wrapperStyles"
  >
    <!-- Editor Info Bar -->
    <div class="cat-editor-bar mb-3 d-flex align-items-center justify-content-between px-3 py-2 bg-white border">
      <div class="d-flex align-items-center small">
        <span class="cat-editor-icon d-inline-flex align-items-center justify-content-center mr-2">
          <i class="fas fa-th-large"></i>
        </span>
        <strong class="text-dark mr-2">Product Categories</strong>
        <span class="cat-meta-pill">
          {{ isCustomSource ? `${selectedIds.length} selected` : `${s.limit || 6} items` }}
        </span>
        <span class="cat-meta-pill ml-1">{{ columnLabel }}</span>
      </div>
      <span class="cat-live-pill">
        <span class="cat-live-dot"></span> {{ isCustomSource ? 'Custom Selection' : 'Dynamic Sync' }}
      </span>
    </div>

    <!-- Empty Custom Selection Hint -->
    <div
      v-if="isCustomSource && previewCategories.length === 0"
      class="text-center py-4 px-3 bg-white border rounded text-muted small"
    >
      <i class="fas fa-hand-pointer text-primary mr-1"></i>
      No categories selected yet — pick categories from the <strong>Select Categories</strong> dropdown in the inspector.
    </div>

    <!-- Category Grid Preview -->
    <div v-else class="row">
      <div
        v-for="(cat, idx) in previewCategories"
        :key="cat.id || idx"
        class="col-md-4 mb-3 d-flex"
        :class="[s.columns_mobile || 'col-6', s.columns_desktop || 'col-lg-2']"
      >
        <div
          class="cat-preview-card px-3 py-4 text-center w-100 d-flex flex-column align-items-center justify-content-between"
          :class="s.card_shadow || 'shadow-sm'"
          :style="cardStyles"
        >
          <div class="cat-preview-media rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 overflow-hidden">
            <img
              v-if="cat.imageUrl"
              :src="cat.imageUrl"
              :alt="cat.name"
              class="w-100 h-100 p-2"
              style="object-fit: contain;"
            />
            <i v-else :class="cat.icon" class="cat-preview-icon"></i>
          </div>
          <div class="w-100">
            <div class="cat-preview-title text-truncate w-100 mb-2">
              {{ cat.name }}
            </div>
            <span v-if="s.show_count !== false" class="cat-preview-count">
              {{ cat.countLabel || `${cat.count} Products` }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted } from 'vue';
import { getImageUrl } from '@/layouts/helpers/helpers';
import { useProductCategories } from '../composables/useProductCategories';

const props = defineProps({
  block: {
    type: Object,
    required: true
  }
});

const s = computed(() => props.block.settings || {});
const { categories, loadProductCategories } = useProductCategories();

const mockCats = [
  { name: 'Air Purifiers', icon: 'fas fa-wind', count: 18 },
  { name: 'HEPA Filters', icon: 'fas fa-filter', count: 12 },
  { name: 'Air Monitors', icon: 'fas fa-chart-line', count: 6 },
  { name: 'Dehumidifiers', icon: 'fas fa-tint', count: 9 },
  { name: 'Masks & PPE', icon: 'fas fa-head-side-mask', count: 14 },
  { name: 'Smart IoT Sensors', icon: 'fas fa-wifi', count: 8 },
  { name: 'Commercial Units', icon: 'fas fa-building', count: 5 },
  { name: 'Accessories', icon: 'fas fa-tools', count: 11 },
  { name: 'Fresh Air Systems', icon: 'fas fa-fan', count: 7 },
  { name: 'UV Sanitizers', icon: 'fas fa-sun', count: 4 },
  { name: 'Replacement Parts', icon: 'fas fa-cogs', count: 15 },
  { name: 'Bundles', icon: 'fas fa-box-open', count: 3 }
];

const selectedIds = computed(() => {
  return Array.isArray(s.value.category_ids)
    ? s.value.category_ids.map((id) => Number(id)).filter((id) => !isNaN(id) && id > 0)
    : [];
});

const isCustomSource = computed(() => {
  if (s.value.source) return s.value.source === 'selected';
  return selectedIds.value.length > 0;
});

const previewCategories = computed(() => {
  if (isCustomSource.value) {
    return selectedIds.value
      .map((id) => {
        const match = categories.value.find((c) => Number(c.id) === id);
        if (!match) {
          return { id, name: `Category #${id}`, icon: 'fas fa-th-large', countLabel: 'Selected' };
        }
        return {
          id: match.id,
          name: match.category_name,
          imageUrl: match.image ? getImageUrl(match.image) : '',
          icon: 'fas fa-th-large',
          countLabel: 'Selected'
        };
      });
  }

  const l = parseInt(s.value.limit || 6, 10);
  const count = isNaN(l) || l < 1 ? 6 : Math.min(l, 12);
  return mockCats.slice(0, count);
});

onMounted(() => {
  loadProductCategories();
});

const columnLabel = computed(() => {
  const col = s.value.columns_desktop || 'col-lg-2';
  if (col === 'col-lg-3') return '4 / row';
  if (col === 'col-lg-4') return '3 / row';
  return '6 / row';
});

const cardStyles = computed(() => {
  const radiusMap = {
    'rounded-2': '8px',
    'rounded-3': '12px',
    'rounded-4': '16px'
  };
  const styles = {
    borderRadius: radiusMap[s.value.card_rounded] || '16px'
  };
  if (s.value.card_bg) {
    styles.backgroundColor = s.value.card_bg;
  }
  return styles;
});

const wrapperStyles = computed(() => {
  const styles = {};
  if (s.value.marginTop) styles.marginTop = s.value.marginTop;
  if (s.value.marginBottom) styles.marginBottom = s.value.marginBottom;
  return styles;
});
</script>

<style scoped>
.cat-editor-bar {
  border-radius: 10px;
  box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
}

.cat-editor-icon {
  width: 24px;
  height: 24px;
  border-radius: 6px;
  background: rgba(0, 149, 218, 0.1);
  color: #0095DA;
  font-size: 0.72rem;
}

.cat-meta-pill {
  background: #f1f5f9;
  color: #475569;
  border-radius: 999px;
  padding: 2px 8px;
  font-size: 0.68rem;
  font-weight: 600;
}

.cat-live-pill {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: #f0f9ff;
  color: #0369a1;
  border: 1px solid #bae6fd;
  border-radius: 999px;
  padding: 2px 9px;
  font-size: 0.68rem;
  font-weight: 600;
}

.cat-live-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #0ea5e9;
}

.cat-preview-card {
  background-color: #ffffff;
  border: 1px solid #e2e8f0;
  transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease, border-color 0.25s ease;
  cursor: default;
}

.cat-preview-card:hover {
  transform: translateY(-4px);
  border-color: rgba(0, 149, 218, 0.45);
  box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.12) !important;
}

.cat-preview-media {
  width: 72px;
  height: 72px;
  background: linear-gradient(145deg, #f8fafc, #f1f5f9);
  border: 1px solid rgba(15, 23, 42, 0.06);
  transition: transform 0.25s ease, background-color 0.25s ease, border-color 0.25s ease;
}

.cat-preview-card:hover .cat-preview-media {
  transform: scale(1.06);
  background: #f0f9ff;
  border-color: rgba(0, 149, 218, 0.25);
}

.cat-preview-icon {
  font-size: 1.45rem;
  color: #0095DA;
}

.cat-preview-title {
  color: #0f172a;
  font-size: 0.88rem;
  font-weight: 600;
  letter-spacing: -0.01em;
  transition: color 0.2s ease;
}

.cat-preview-card:hover .cat-preview-title {
  color: #0095DA;
}

.cat-preview-count {
  display: inline-flex;
  align-items: center;
  background-color: #f8fafc;
  color: #64748b;
  border: 1px solid #e2e8f0;
  border-radius: 999px;
  padding: 2px 9px;
  font-size: 0.7rem;
  font-weight: 600;
  transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease;
}

.cat-preview-card:hover .cat-preview-count {
  background-color: #f0f9ff;
  color: #0095DA;
  border-color: rgba(0, 149, 218, 0.25);
}
</style>

