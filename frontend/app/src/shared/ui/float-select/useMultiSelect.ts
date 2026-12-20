import type { FloatSelectProps } from './types';

import { useSelectMenu } from './useSelectMenu';

export function useMultiSelect(props: FloatSelectProps, model: Ref<string[]>) {
  const { open, content } = useSelectMenu();
  const selected = computed(() =>
    model.value.map(value => props.items.find(item => item.value === value)?.label ?? value)
  );
  return { open, content, selected };
}
