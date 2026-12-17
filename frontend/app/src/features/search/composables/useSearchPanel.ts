import type { SearchPanelProps } from '../model/SearchPanel';

import { emptyFilters, useCatalogStore } from '@/entities/student';

export function useSearchPanel(props: SearchPanelProps) {
  const store = useCatalogStore();
  const f = computed(() => store.filters);
  const tags = computed(() => props.facets.tags);
  const labels = [
    ['course', 'Курс'],
    ['study_group', 'Группа'],
    ['program', 'Направление'],
  ] as const;
  function toggle(t: string) {
    f.value.tags = f.value.tags.includes(t)
      ? f.value.tags.filter(v => v !== t)
      : [...f.value.tags, t];
  }
  const expanded = ref(false);
  const shown = computed(() =>
    expanded.value ? tags.value : [...new Set([...tags.value.slice(0, 6), ...f.value.tags])]
  );

  const fields = computed(() =>
    labels.map(([key, title]) => ({
      key,
      title,
      items: props.facets[key].map(v => ({
        label: String(v) + (key === 'course' ? ' курс' : ''),
        value: String(v),
      })),
    }))
  );
  const hasFilters = computed(() => Object.values(f.value).some(value => value.length > 0));
  function reset() {
    store.filters = emptyFilters();
  }

  return { f, tags, fields, toggle, expanded, shown, hasFilters, reset };
}
