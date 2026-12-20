import type { Days } from '@/entities/student';

import { useSession } from '@/entities/session';
import { students } from '@/entities/student';

export function useDashboard() {
  const session = useSession();

  const days = ref<Days>(30);

  const request = useAsyncData('my-dashboard', () => students.dashboard(days.value), {
    watch: [days],
    dedupe: 'cancel',
  });
  const report = computed(() => request.data.value?.data);
  const student = computed(() => session.user);
  const statusLabels = { approved: 'В каталоге', pending: 'На модерации', rejected: 'Отклонён' };
  const greeting = computed(() =>
    student.value?.name
      ? 'Здравствуйте, ' + session.displayName.split(' ')[0] + '!'
      : 'Добро пожаловать!'
  );
  return { request, days, report, student, greeting, statusLabels };
}
