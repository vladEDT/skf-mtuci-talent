import type { SectionProps } from '../model/section';

import { computed, ref } from 'vue';

export function usePortfolioSection(props: SectionProps) {
  const expanded = ref(false);
  const limit = computed(() => (props.layout === 'projects' ? 4 : 3));
  const visible = computed(() =>
    props.alwaysVisible || expanded.value ? props.count : Math.min(props.count, limit.value)
  );
  const collapsible = computed(() => !props.alwaysVisible && props.count > limit.value);
  function toggle() {
    expanded.value = !expanded.value;
  }
  return { expanded, visible, collapsible, toggle };
}
