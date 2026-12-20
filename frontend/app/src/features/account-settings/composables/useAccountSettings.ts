import type { ApiError } from '@/shared/api';
import type { AccountAction } from '../model/settings';

import { useIntervalFn } from '@vueuse/core';
import { z } from 'zod';

import { code, email, passwordSetup, useSession } from '@/entities/session';
import { useServerErrors } from '@/shared/composables/useServerErrors';

export function useAccountSettings() {
  const session = useSession();
  const toast = useToast();
  const action = ref<AccountAction>();
  const sent = ref(false);
  const busy = ref(false);
  const failure = ref('');
  const state = reactive({ email: '', password: '', confirmation: '', code: '' });
  const { errors, clear, apply } = useServerErrors(state);
  const changingEmail = computed(() => action.value === 'email');
  const account = computed(() => session.user);
  const passwordLabel = computed(() =>
    account.value?.has_password ? 'Изменить пароль' : 'Установить пароль'
  );
  const title = computed(() => (changingEmail.value ? 'Сменить почту' : passwordLabel.value));
  const address = computed(() =>
    changingEmail.value ? state.email.trim().toLowerCase() : (account.value?.email ?? '')
  );
  const schema = computed(() => {
    if (changingEmail.value)
      return sent.value
        ? z.object({ code })
        : z.object({
            email: email.refine(
              value => value.toLowerCase() !== account.value?.email,
              'Укажите другой адрес.'
            ),
            password: z.string().min(1, 'Введите текущий пароль.'),
          });
    return sent.value ? passwordSetup : z.object({});
  });
  function validate() {
    const result = schema.value.safeParse(state);
    return result.success
      ? []
      : result.error.issues.map(issue => ({ name: String(issue.path[0]), message: issue.message }));
  }
  const remaining = ref(0);
  const { pause, resume } = useIntervalFn(
    () => {
      if (--remaining.value <= 0) pause();
    },
    1000,
    { immediate: false }
  );
  function reset() {
    Object.assign(state, { email: '', password: '', confirmation: '', code: '' });
    clear();
    failure.value = '';
    sent.value = false;
    pause();
    remaining.value = 0;
  }
  function show(mode: AccountAction) {
    if (mode === 'email' && !account.value?.has_password) return;
    reset();
    action.value = mode;
  }
  function close() {
    if (busy.value) return;
    action.value = undefined;
    reset();
  }
  async function submit(resend = false) {
    if (busy.value || !account.value || !action.value) return;
    busy.value = true;
    clear();
    failure.value = '';
    try {
      if (!sent.value || resend) {
        if (changingEmail.value) await session.sendEmailCode(address.value, state.password);
        else await session.sendPasswordCode(address.value);
        sent.value = true;
        state.code = '';
        remaining.value = 60;
        resume();
        return;
      }
      if (changingEmail.value) await session.changeEmail(address.value, state.password, state.code);
      else
        await session.setAccountPassword({
          email: address.value,
          password: state.password,
          password_confirmation: state.confirmation,
          code: state.code,
        });
      toast.add({
        title: changingEmail.value ? 'Почта изменена' : 'Пароль сохранён',
        color: 'success',
      });
      action.value = undefined;
      reset();
    } catch (e) {
      const status = (e as ApiError).status;
      if (status === 429) failure.value = 'Слишком много попыток. Попробуйте через минуту.';
      else if (status === 422) {
        if (!apply(e)) {
          if (sent.value && !resend) errors.code = 'Код неверный или истёк. Проверьте письмо.';
          else errors.password = 'Проверьте текущий пароль.';
        }
        if (changingEmail.value && (errors.email || errors.password)) sent.value = false;
      } else failure.value = 'Не удалось выполнить действие. Повторите попытку.';
    } finally {
      busy.value = false;
    }
  }
  return {
    account,
    action,
    passwordLabel,
    title,
    changingEmail,
    show,
    close,
    reset,
    state,
    validate,
    submit,
    remaining,
    address,
    errors,
    failure,
    sent,
    busy,
  };
}
