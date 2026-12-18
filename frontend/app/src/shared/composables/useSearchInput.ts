import { useMediaQuery } from '@vueuse/core';

export function useSearchInput(model: Ref<string>) {
  const compact = useMediaQuery('(max-width: 620px)');
  const input = ref<{ inputRef?: HTMLInputElement }>();
  function clear() {
    model.value = '';
    input.value?.inputRef?.focus();
  }

  return { input, clear, compact };
}
