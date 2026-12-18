import type { SectionProps } from '../model/section';

import { computed, ref } from 'vue';

export function usePortfolioSection(props: SectionProps) {
  const expanded = ref(false);
  const limit = 3;
  const visible = computed(() =>
    props.alwaysVisible || expanded.value ? props.count : Math.min(props.count, limit)
  );
  const collapsible = computed(() => !props.alwaysVisible && props.count > limit);
  function toggle() {
    expanded.value = !expanded.value;
  }
  return { expanded, visible, collapsible, toggle };
}
