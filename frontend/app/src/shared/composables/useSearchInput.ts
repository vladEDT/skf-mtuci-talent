import { useMediaQuery } from '@vueuse/core';

export function useSearchInput(model: Ref<string>) {
  const compact = useMediaQuery('(max-width: 620px)');
  const input = ref<HTMLInputElement>();
  function clear() {
    model.value = '';
    input.value?.focus();
  }

  return { input, clear, compact };
}
