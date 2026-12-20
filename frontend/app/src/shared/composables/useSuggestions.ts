import type { SuggestionLoader } from './types';

import { ref, watch } from 'vue';

export function useSuggestions(
  text: Readonly<Ref<string>>,
  focused: Ref<boolean>,
  load: SuggestionLoader
) {
  const items = ref<string[]>([]);
  const index = ref(-1);
  const failed = ref(false);
  const loading = ref(false);
  watch([text, focused], ([query, show], _, cleanup) => {
    index.value = -1;
    items.value = [];
    failed.value = false;
    loading.value = show;
    if (!show) return;
    let valid = true;
    const timer = setTimeout(
      async () => {
        try {
          const values = await load(query.trim());
          if (valid) items.value = values;
        } catch {
          if (valid) failed.value = true;
        } finally {
          if (valid) loading.value = false;
        }
      },
      query ? 180 : 0
    );
    cleanup(() => {
      valid = false;
      clearTimeout(timer);
    });
  });

  return { items, index, failed, loading };
}
