import { ref } from 'vue';
import axios from 'axios';

const categories = ref([]);
const isLoaded = ref(false);
let pendingRequest = null;

/**
 * Shared loader and hierarchy label helper for active product categories.
 */
export function useProductCategories() {
  async function loadProductCategories(force = false) {
    if (isLoaded.value && !force) {
      return categories.value;
    }
    if (pendingRequest && !force) {
      return pendingRequest;
    }

    pendingRequest = axios
      .get('/api/product-categories/all')
      .then(({ data }) => {
        categories.value = Array.isArray(data?.data) ? data.data : [];
        isLoaded.value = true;
        return categories.value;
      })
      .catch((err) => {
        console.error('Failed to load product categories', err);
        return categories.value;
      })
      .finally(() => {
        pendingRequest = null;
      });

    return pendingRequest;
  }

  function getCategoryPath(cat) {
    if (!cat) return '';
    const path = [];
    const visited = new Set();
    let current = cat;

    while (current && !visited.has(current.id)) {
      visited.add(current.id);
      path.unshift(current.category_name);
      current = current.parent_id
        ? categories.value.find((c) => c.id === current.parent_id)
        : null;
    }

    return path.join(' > ');
  }

  return {
    categories,
    isLoaded,
    loadProductCategories,
    getCategoryPath
  };
}
