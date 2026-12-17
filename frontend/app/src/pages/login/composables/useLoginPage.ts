import type { ApiError } from '@/shared/api';

import { useIntervalFn } from '@vueuse/core';

import { useSession } from '@/entities/session';

export function useLoginPage() {
  const session = useSession();
  const email = ref('');
  const code = ref('');
  const sent = ref(false);
  const busy = ref(false);
  const error = ref('');
  const seconds = ref(0);
  useIntervalFn(() => {
    if (seconds.value > 0) seconds.value--;
  }, 1000);
  async function submit(resend = false) {
    busy.value = true;
    error.value = '';
    try {
      if (!sent.value || resend) {
        await session.send(email.value.trim());
        sent.value = true;
        code.value = '';
        seconds.value = 60;
      } else {
        await session.verify(email.value, code.value);
        await navigateTo(session.home, { replace: true });
      }
    } catch (e) {
      const status = (e as ApiError).status;
      if (status === 419 || status === 409) {
        location.reload();
        return;
      }
      error.value =
        status === 429
          ? 'Слишком много запросов. Подождите минуту.'
          : status === 422
            ? sent.value
              ? 'Код неверный или устарел. Проверьте письмо или запросите новый код.'
              : 'Проверьте адрес почты.'
            : 'Не удалось связаться с сервисом. Попробуйте ещё раз.';
    } finally {
      busy.value = false;
    }
  }
  function change() {
    sent.value = false;
    seconds.value = 0;
    error.value = '';
    code.value = '';
  }

  return { email, code, sent, busy, error, seconds, submit, change };
}
