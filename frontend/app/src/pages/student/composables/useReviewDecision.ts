import type { Student } from '@/entities/student';
import type { ApiError } from '@/shared/api';

import { students } from '@/entities/student';

export function useReviewDecision() {
  const toast = useToast();
  const rejecting = ref(false);
  const form = reactive({ reason: '' });
  const busy = ref(false);
  const failure = ref('');
  const stale = ref(false);
  function validate() {
    return form.reason.trim() ? [] : [{ name: 'reason', message: 'Укажите, что нужно исправить.' }];
  }
  async function decide(student: Student, status: 'approved' | 'rejected') {
    if (busy.value || stale.value) return;
    const reason = status === 'rejected' ? form.reason.trim() : undefined;
    if (status === 'rejected' && !reason) return;
    busy.value = true;
    failure.value = '';
    try {
      await students.decide(student, status, reason);
      toast.add({ title: reason ? 'Анкета отклонена' : 'Профиль опубликован', color: 'success' });
      await navigateTo('/moderation', { replace: true });
    } catch (error) {
      stale.value = [403, 404, 409].includes((error as ApiError).status ?? 0);
      failure.value = stale.value
        ? 'Анкета изменилась или уже проверена. Вернитесь к списку и откройте её заново.'
        : 'Не удалось сохранить решение. Повторите попытку.';
    } finally {
      busy.value = false;
    }
  }
  return { rejecting, form, busy, failure, stale, validate, decide };
}
