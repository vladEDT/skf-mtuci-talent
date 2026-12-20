<script setup lang="ts">
import { useSessionControls } from '@/entities/session';
import { CodeInput } from '@/shared/ui/code-input';
import { ConfirmDialog } from '@/shared/ui/confirm-dialog';
import { FloatInput } from '@/shared/ui/float-input';
import { PasswordInput } from '@/shared/ui/password-input';

import { useAccountSettings } from '../composables/useAccountSettings';

const { confirming, leaving, failed, logout } = useSessionControls();
const {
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
} = useAccountSettings();
</script>
<template>
  <div v-if="account">
    <h2 class="text-xl font-bold tracking-tight">Почта и пароль</h2>
    <p class="mt-2 text-sm wrap-anywhere text-subtle">{{ account.email }}</p>
    <div class="mt-4 grid gap-2">
      <UButton block variant="soft" icon="i-lucide-key-round" size="lg" @click="show('password')">{{
        passwordLabel
      }}</UButton>
      <UButton
        block
        variant="outline"
        icon="i-lucide-mail"
        size="lg"
        :disabled="!account.has_password"
        @click="show('email')"
        >Сменить почту</UButton
      >
    </div>
    <p v-if="!account.has_password" class="mt-3 text-xs leading-5 text-subtle">
      Чтобы сменить почту, сначала установите пароль.
    </p>
    <div class="mt-5 border-t border-stroke pt-4">
      <UButton
        color="error"
        variant="ghost"
        size="lg"
        class="min-h-12 max-sm:min-h-12"
        icon="i-lucide-log-out"
        block
        :loading="leaving"
        @click="confirming = true"
        >Выйти из аккаунта</UButton
      >
      <UAlert v-if="failed" title="Не удалось выйти. Попробуйте ещё раз." color="error" />
    </div>
    <ConfirmDialog
      v-model:open="confirming"
      title="Выйти из аккаунта?"
      description="Для следующего входа на этом устройстве понадобится пароль или код из письма."
      confirm="Выйти"
      @confirm="logout"
    />
    <UModal
      :open="!!action"
      :dismissible="!busy"
      :close="busy ? false : true"
      :title="title"
      :ui="{ content: 'max-w-md' }"
      @update:open="close"
    >
      <template #body>
        <UForm
          :key="String(sent)"
          :state="state"
          :validate="validate"
          class="grid min-w-0 gap-5"
          @submit="submit()"
        >
          <template v-if="sent">
            <p class="text-sm leading-6 wrap-anywhere text-subtle">
              Отправили код на <strong class="text-ink">{{ address }}</strong
              >. Он действует 5 минут.
            </p>
            <UFormField name="code" label="Код из письма" :error="errors.code"
              ><CodeInput v-model="state.code" :disabled="busy"
            /></UFormField>
            <template v-if="!changingEmail">
              <UFormField name="password" :error="errors.password" help="Не менее 10 символов."
                ><PasswordInput
                  v-model="state.password"
                  autocomplete="new-password"
                  label="Новый пароль"
                  :disabled="busy"
              /></UFormField>
              <UFormField name="confirmation" :error="errors.confirmation"
                ><PasswordInput
                  v-model="state.confirmation"
                  autocomplete="new-password"
                  label="Повторите пароль"
                  :disabled="busy"
              /></UFormField>
            </template>
          </template>
          <template v-else-if="changingEmail">
            <p class="text-sm leading-6 text-subtle">
              Введите текущий пароль. На новый адрес отправим код подтверждения.
            </p>
            <UFormField name="email" :error="errors.email"
              ><FloatInput
                v-model="state.email"
                type="email"
                label="Новая почта"
                autocomplete="email"
                required
                :disabled="busy"
                maxlength="254"
            /></UFormField>
            <UFormField name="password" :error="errors.password"
              ><PasswordInput
                v-model="state.password"
                label="Текущий пароль"
                autocomplete="current-password"
                :disabled="busy"
            /></UFormField>
          </template>
          <p v-else class="text-sm leading-6 wrap-anywhere text-subtle">
            Для подтверждения отправим код на <strong class="text-ink">{{ address }}</strong
            >. На следующем шаге введите код и новый пароль.
          </p>
          <p class="flex items-start gap-2 rounded-xl bg-canvas p-3 text-xs leading-5 text-subtle">
            <UIcon name="i-lucide-shield-check" class="size-5 shrink-0 text-primary" />После
            сохранения на других устройствах потребуется войти заново.
          </p>
          <UAlert v-if="failure" color="error" :title="failure" />
          <UButton type="submit" size="xl" block :loading="busy" :disabled="busy">{{
            !sent ? 'Получить код' : changingEmail ? 'Подтвердить почту' : 'Сохранить пароль'
          }}</UButton>
          <div v-if="sent" class="flex flex-wrap justify-center gap-1">
            <UButton
              type="button"
              variant="ghost"
              :disabled="busy || remaining > 0"
              @click="submit(true)"
              >{{
                remaining ? 'Новый код через ' + remaining + ' с' : 'Отправить код ещё раз'
              }}</UButton
            >
            <UButton
              v-if="changingEmail"
              type="button"
              variant="link"
              :disabled="busy"
              @click="reset"
              >Изменить адрес</UButton
            >
          </div>
        </UForm>
      </template>
    </UModal>
  </div>
</template>
