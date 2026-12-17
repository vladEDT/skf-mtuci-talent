import type { Facets, Student } from '@/entities/student';

import { useDebounceFn } from '@vueuse/core';

import { students, useCatalogStore } from '@/entities/student';

export function useCatalogSearch(onlySelected: Ref<boolean>) {
  const store = useCatalogStore();
  const facets = ref<Facets>({ tags: [], course: [], study_group: [], program: [] });
  const visible = ref<Student[]>([]);
  const loading = ref(true);
  const failed = ref(false);

  let current = 0;
  async function search() {
    const n = ++current;
    loading.value = true;
    failed.value = false;
    try {
      const found = await students.list(
        store.filters,
        onlySelected.value ? store.selected : undefined,
        !facets.value.course.length
      );
      if (n !== current) return;
      visible.value = found.data;
      if (found.facets) facets.value = found.facets;
    } catch {
      if (n === current) failed.value = true;
    } finally {
      if (n === current) loading.value = false;
    }
  }
  const later = useDebounceFn(search, 220);
  watch(
    () => [store.filters, onlySelected.value, onlySelected.value ? store.selected : null],
    () => {
      current++;
      loading.value = true;
      later();
    },
    { deep: true }
  );
  onMounted(search);
  const visibleIds = computed(() => visible.value.map(s => s.id));
  return { facets, visible, visibleIds, loading, failed, search };
}
