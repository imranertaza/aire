import axios from 'axios';
import { ref } from 'vue';

const unitMap = ref({});
const currencySymbols = ref({});
let loaded = false;
let pendingPromise = null;

export function useUnitStandards() {
    const loadUnits = async () => {
        if (loaded) return;
        if (!pendingPromise) {
            pendingPromise = axios
                .get('/api/settings/unit-standards')
                .then(({ data }) => {
                    const list = data?.data || [];
                    const map = {};
                    list.forEach((item) => {
                        map[item.key] = item.selected || item.default_display;
                        if (item.key === 'currency' && item.symbols) {
                            currencySymbols.value = item.symbols;
                        }
                    });
                    unitMap.value = map;
                    loaded = true;
                })
                .catch(() => {
                    loaded = false;
                })
                .finally(() => {
                    pendingPromise = null;
                });
        }
        await pendingPromise;
    };

    const getUnit = (key, fallback = '') => unitMap.value[key] || fallback;

    const getCurrencyCode = () => unitMap.value.currency || 'BDT';

    const getCurrencySymbol = () => {
        const code = getCurrencyCode();
        return currencySymbols.value[code] || (code === 'USD' ? '$' : '৳');
    };

    const formatPrice = (amount, decimals = 2) => {
        const num = Number(amount || 0);
        return getCurrencySymbol() + num.toLocaleString('en-US', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        });
    };

    return {
        unitMap,
        loadUnits,
        getUnit,
        getCurrencyCode,
        getCurrencySymbol,
        formatPrice,
    };
}
