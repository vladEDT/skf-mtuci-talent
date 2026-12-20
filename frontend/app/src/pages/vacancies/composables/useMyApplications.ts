import { useSession } from '@/entities/session';
import { vacancies } from '@/entities/vacancy';

export function useMyApplications() {
  const route = useRoute();
  const session = useSession();
  const selected = computed(() => String(route.query.application ?? ''));
  const filter = ref<string[]>([]);
  const page = ref(1);
  watch(
    selected,
    () => {
      filter.value = [];
      page.value = 1;
    },
    { flush: 'sync' }
  );
  watch(
    filter,
    () => {
      page.value = 1;
    },
    { flush: 'sync' }
  );
  const request = useAsyncData(
    'my-applications-' + session.user?.id,
    (_, { signal }) => vacancies.mine(page.value, filter.value, selected.value, signal),
    { watch: [page, filter, selected], dedupe: 'cancel' }
  );
  return { session, selected, filter, page, request };
}
