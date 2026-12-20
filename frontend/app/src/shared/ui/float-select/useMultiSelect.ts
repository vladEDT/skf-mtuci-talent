import type { FloatSelectProps } from './types';

export function useMultiSelect(props: FloatSelectProps, model: Ref<string[]>) {
  const open = ref(false);
  const selected = computed(() =>
    model.value.map(value => props.items.find(item => item.value === value)?.label ?? value)
  );
  return { open, selected };
}
