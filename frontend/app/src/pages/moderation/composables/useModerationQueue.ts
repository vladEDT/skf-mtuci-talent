import type { ReviewStatus } from '@/entities/student';

import { students } from '@/entities/student';

export function useModerationQueue() {
  const route = useRoute();
  const filter = computed<ReviewStatus>(() =>
    route.query.status === 'rejected' ? 'rejected' : 'pending'
  );
  const page = computed(() => Math.max(1, Number.parseInt(String(route.query.page), 10) || 1));
  const tabs = [
    { label: 'На модерации', value: 'pending' },
    { label: 'Отклонённые', value: 'rejected' },
  ];
  function changeFilter(status: string | number) {
    return navigateTo({ path: '/moderation', query: { status: String(status) } });
  }
  function changePage(value: number) {
    return navigateTo({ path: '/moderation', query: { status: filter.value, page: value } });
  }
  const request = useAsyncData(
    () => ['moderation', filter.value, page.value].join('-'),
    () => students.queue(filter.value, page.value)
  );
  return { filter, page, tabs, changeFilter, changePage, request };
}
