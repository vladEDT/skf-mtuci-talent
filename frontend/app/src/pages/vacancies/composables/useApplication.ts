import type { Ref } from 'vue';
import type { Vacancy } from '@/entities/vacancy';
import type { ApiError } from '@/shared/api';

import { vacancies } from '@/entities/vacancy';

export function useApplication(
  selected: Ref<Vacancy | undefined>,
  detail: Ref<boolean>,
  refresh: () => Promise<void>
) {
  const toast = useToast();
  const applying = ref(false);
  const message = ref('');
  const failure = ref('');
  watch(detail, () => {
    message.value = '';
    failure.value = '';
  });
  async function apply() {
    const job = selected.value;
    if (!job || job.applied || applying.value) return;
    applying.value = true;
    failure.value = '';
    try {
      await vacancies.apply(job.id, message.value.trim());
      selected.value = { ...job, applied: true };
      toast.add({
        title: 'Отклик отправлен',
        description: 'Центр карьеры получил вашу анкету.',
        color: 'success',
      });
      await refresh();
    } catch (error) {
      const status = (error as ApiError).status;
      if (status === 409) selected.value = { ...job, applied: true };
      else
        failure.value =
          status === 404
            ? 'Вакансия больше не принимает отклики.'
            : status === 403
              ? 'Для отклика нужна подтверждённая анкета.'
              : 'Не удалось отправить отклик. Повторите попытку.';
      if ([403, 404, 409].includes(status ?? 0)) await refresh();
    } finally {
      applying.value = false;
    }
  }
  return { applying, message, failure, apply };
}
