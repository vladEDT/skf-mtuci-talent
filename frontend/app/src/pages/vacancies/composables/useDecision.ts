import type { Applicant, Decision } from '@/entities/vacancy';
import type { ApiError } from '@/shared/api';

import { vacancies } from '@/entities/vacancy';

export function useDecision(refresh: () => Promise<void>) {
  const route = useRoute();
  const toast = useToast();
  const applicant = ref<Applicant>();
  const decision = ref<Decision>('reviewing');
  const reason = ref('');
  const changing = ref(false);
  const saving = ref(false);
  const problem = ref('');
  const unchanged = computed(
    () =>
      applicant.value?.status === decision.value &&
      (decision.value !== 'rejected' || reason.value.trim() === applicant.value.rejection_reason)
  );
  watch(
    () => route.params.id,
    () => {
      changing.value = false;
    }
  );
  function change(item: Applicant) {
    applicant.value = item;
    decision.value = item.status === 'submitted' ? 'reviewing' : item.status;
    reason.value = item.rejection_reason ?? '';
    problem.value = '';
    changing.value = true;
  }
  async function submit() {
    const item = applicant.value;
    if (!item || saving.value || unchanged.value) return;
    if (decision.value === 'rejected' && !reason.value.trim()) {
      problem.value = 'Укажите причину отказа';
      return;
    }
    saving.value = true;
    problem.value = '';
    try {
      await vacancies.decide(
        Number(route.params.id),
        item.id,
        item.revision,
        decision.value,
        reason.value
      );
      changing.value = false;
      toast.add({
        title: 'Статус обновлён',
        description: 'Студенту отправлено уведомление.',
        color: 'success',
      });
      await refresh();
    } catch (e) {
      const status = (e as ApiError).status;
      if (status === 409 || status === 404) {
        changing.value = false;
        toast.add({
          title:
            status === 409
              ? 'Другой сотрудник уже изменил статус. Проверьте новое решение.'
              : 'Отклик больше недоступен',
          color: 'warning',
        });
        await refresh();
      } else problem.value = 'Не удалось обновить статус. Повторите попытку.';
    } finally {
      saving.value = false;
    }
  }
  return { applicant, decision, reason, changing, saving, problem, unchanged, change, submit };
}
