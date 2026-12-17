import { useCatalogStore } from '@/entities/student';

export function useCatalogSelection() {
  const route = useRoute();
  const saving = ref(false);
  const store = useCatalogStore();
  const onlySelected = ref(false);
  const preset = computed(() => Number(route.query.list) || undefined);
  function selectAll(ids: number[]) {
    store.selected = [...new Set([...store.selected, ...ids])];
  }
  function reset() {
    store.selected = [];
    onlySelected.value = false;
  }
  function saved() {
    reset();
    if (preset.value) navigateTo('/shortlists?list=' + preset.value);
  }
  function pick(id: number) {
    store.selected = store.selected.includes(id)
      ? store.selected.filter(i => i !== id)
      : [...store.selected, id];
    if (!store.selected.length) onlySelected.value = false;
  }

  return { store, onlySelected, saving, pick, reset, saved, selectAll, preset };
}
