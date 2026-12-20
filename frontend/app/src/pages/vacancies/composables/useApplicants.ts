import { vacancies } from '@/entities/vacancy';

export function useApplicants() {
  const route = useRoute();
  const id = computed(() => Number(route.params.id));
  const page = ref(1);
  watch([id, () => route.query.notice], () => {
    page.value = 1;
  });
  const date = new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'short',
    hour: '2-digit',
    minute: '2-digit',
    timeZone: 'Europe/Moscow',
  });
  const request = useAsyncData(
    () => 'applications-' + id.value,
    (_, { signal }) => vacancies.applications(id.value, page.value, signal),
    { watch: [page, () => route.query.notice], dedupe: 'cancel' }
  );
  function submitted(value: string) {
    return date.format(new Date(value)) + ' мск';
  }
  return { request, page, submitted };
}
