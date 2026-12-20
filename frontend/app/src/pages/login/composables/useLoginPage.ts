import type { LoginMode } from '@/entities/session';
import type { ApiError } from '@/shared/api';

import { useIntervalFn } from '@vueuse/core';

import { loginDestination, loginSchema, useSession } from '@/entities/session';

export function useLoginPage() {
  const session = useSession();
  const route = useRoute();
  const mode = ref<LoginMode>('code');
  const email = ref('');
  const password = ref('');
  const confirmation = ref('');
  const code = ref('');
  const sent = ref(false);
  const busy = ref(false);
  const error = ref('');
  const state = reactive({ email, code, password, confirmation });
  const schema = computed(() => loginSchema(mode.value, sent.value));
  const fieldError = ref<string>();
  watch([email, code, password, confirmation], () => {
    fieldError.value = undefined;
  });
  const success = ref(false);
  const resetting = computed(() => mode.value === 'reset');
  const needsPassword = computed(
    () => mode.value === 'password' || (resetting.value && sent.value)
  );
  const heading = computed(() =>
    resetting.value
      ? sent.value
        ? 'Новый пароль'
        : 'Установка пароля'
      : sent.value
        ? 'Проверьте почту'
        : 'Вход в систему'
  );
  const action = computed(() =>
    busy.value
      ? 'Подождите…'
      : sent.value && resetting.value
        ? 'Сохранить пароль'
        : sent.value || mode.value === 'password'
          ? 'Войти'
          : 'Получить код'
  );
  const waits = reactive({ code: 0, reset: 0 });
  const seconds = computed(() => (resetting.value ? waits.reset : waits.code));
  useIntervalFn(() => {
    if (waits.code > 0) waits.code--;
    if (waits.reset > 0) waits.reset--;
  }, 1000);
  function change(next: LoginMode) {
    if (busy.value) return;
    mode.value = next;
    sent.value = false;
    success.value = false;
    password.value = '';
    confirmation.value = '';
    code.value = '';
    fieldError.value = undefined;
    error.value = '';
  }
  async function submit(resend = false) {
    if (busy.value) return;
    fieldError.value = undefined;
    error.value = '';
    success.value = false;
    const address = email.value.trim().toLowerCase();
    busy.value = true;
    try {
      if (mode.value === 'password') {
        await session.loginWithPassword(address, password.value);
      } else if (!sent.value || resend) {
        if (resetting.value) await session.sendPasswordCode(address);
        else await session.send(address);
        waits[mode.value] = 60;
        sent.value = true;
        code.value = '';
        return;
      } else if (resetting.value) {
        await session.resetPassword({
          email: address,
          code: code.value,
          password: password.value,
          password_confirmation: confirmation.value,
        });
        mode.value = 'password';
        password.value = '';
        confirmation.value = '';
        code.value = '';
        sent.value = false;
        success.value = true;
        return;
      } else await session.verify(address, code.value);
      await navigateTo(loginDestination(session.staff, session.home, route.query.review), {
        replace: true,
      });
    } catch (e) {
      const status = (e as ApiError).status;
      if (status === 429) error.value = 'Слишком много попыток. Попробуйте позже.';
      else if (status !== 422) error.value = 'Не удалось связаться с сервисом. Попробуйте ещё раз.';
      else if (mode.value === 'password') fieldError.value = 'Неверная почта или пароль.';
      else if (sent.value)
        fieldError.value = 'Код неверный или устарел. Проверьте письмо или запросите новый код.';
      else fieldError.value = 'Проверьте адрес почты.';
    } finally {
      busy.value = false;
    }
  }
  return {
    state,
    schema,
    fieldError,
    mode,
    email,
    password,
    confirmation,
    code,
    sent,
    busy,
    error,
    success,
    seconds,
    submit,
    change,
    resetting,
    needsPassword,
    heading,
    action,
  };
}
