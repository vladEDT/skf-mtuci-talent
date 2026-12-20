import { vacancies } from '@/entities/vacancy';

export function useCandidates() {
  const route = useRoute();
  const id = computed(() => Number(route.params.id));
  const page = ref(1);
  const selected = ref<number[]>([]);
  const saving = ref(false);
  watch(id, () => {
    page.value = 1;
    selected.value = [];
    saving.value = false;
  });
  const request = useAsyncData(
    () => 'candidates-' + id.value,
    (_, { signal }) => vacancies.candidates(id.value, page.value, signal),
    { watch: [page], dedupe: 'cancel' }
  );
  function toggle(id: number) {
    const at = selected.value.indexOf(id);
    if (at === -1) selected.value.push(id);
    else selected.value.splice(at, 1);
  }
  function saved() {
    saving.value = false;
    selected.value = [];
  }
  return { request, selected, page, saving, toggle, saved };
}
