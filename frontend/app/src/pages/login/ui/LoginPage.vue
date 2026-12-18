<script setup lang="ts">
import { CodeInput } from '@/shared/ui/code-input';
import { FloatInput } from '@/shared/ui/float-input';
import { PasswordInput } from '@/shared/ui/password-input';

import { useLoginPage } from '../composables/useLoginPage';

const {
  state,
  schema,
  fieldError,
  mode,
  password,
  confirmation,
  success,
  needsPassword,
  resetting,
  heading,
  action,
  email,
  code,
  sent,
  busy,
  error,
  seconds,
  submit,
  change,
} = useLoginPage();
</script>
<template>
  <main class="grid min-h-dvh bg-white min-[761px]:grid-cols-[minmax(0,1.08fr)_minmax(405px,1fr)]">
    <aside
      class="relative hidden items-end bg-primary p-[clamp(26px,3.8vw,84px)] text-white min-[761px]:flex"
      aria-label="О сервисе"
    >
      <img
        src="/project-workspace.webp"
        alt=""
        class="absolute inset-0 size-full object-cover object-[center_26%]"
      />
      <div
        class="absolute inset-0 bg-linear-to-t from-violet-950/95 via-violet-950/15 to-transparent"
      ></div>
      <div class="relative">
        <p class="text-[clamp(27px,4vw,82px)] leading-[1.12] font-extrabold tracking-tight">
          Талант СКФ МТУСИ
        </p>
        <p class="mt-4 max-w-[25em] text-[clamp(15px,1.3vw,21px)] leading-relaxed text-violet-50">
          Навыки, проекты и достижения студентов в одном каталоге.
        </p>
      </div>
    </aside>
    <div class="grid min-w-0 place-items-center px-[clamp(24px,6vw,84px)] py-8">
      <UForm
        :key="mode + sent"
        :state="state"
        :schema="schema"
        novalidate
        class="flex w-full max-w-[416px] min-w-0 flex-col gap-4"
        @submit="submit()"
      >
        <img
          class="mb-4 h-auto w-[166px]"
          src="/brand/talent.svg"
          alt="Талант СКФ МТУСИ"
          width="166"
          height="48"
        />
        <h1 class="text-[clamp(28px,2.65vw,40px)] leading-tight font-extrabold tracking-tight">
          {{ heading }}
        </h1>
        <div
          v-if="!sent && !resetting"
          class="grid grid-cols-2 gap-1 rounded-xl bg-violet-50 p-1"
          role="group"
          aria-label="Способ входа"
        >
          <UButton
            v-for="tab in ['code', 'password'] as const"
            :key="tab"
            type="button"
            variant="ghost"
            class="min-h-10 aria-pressed:bg-white aria-pressed:shadow-sm"
            :disabled="busy"
            :aria-pressed="mode === tab"
            @click="change(tab)"
          >
            {{ tab === 'code' ? 'По коду' : 'По паролю' }}
          </UButton>
        </div>
        <p
          v-if="success"
          role="status"
          class="mb-1 text-[15px] leading-relaxed wrap-anywhere text-subtle"
        >
          Пароль сохранён. Войдите с новым паролем.
        </p>
        <p
          v-else-if="sent"
          class="mb-1 text-[15px] leading-relaxed wrap-anywhere text-subtle"
          aria-live="polite"
        >
          Отправили код на <strong>{{ email }}</strong
          >. Он действует 5 минут.
        </p>
        <p v-else-if="resetting" class="mb-1 text-[15px] leading-relaxed wrap-anywhere text-subtle">
          Отправим код на почту, чтобы вы могли задать первый пароль или восстановить доступ.
        </p>
        <p
          v-else-if="mode === 'code'"
          class="mb-1 text-[15px] leading-relaxed wrap-anywhere text-subtle"
        >
          На эту почту придёт одноразовый код для входа.
        </p>
        <UFormField v-if="!sent" name="email" :error="mode !== 'password' ? fieldError : undefined">
          <FloatInput
            v-model="email"
            label="Электронная почта"
            type="email"
            :disabled="busy"
            autocomplete="email"
            required
            maxlength="254"
          />
        </UFormField>
        <UFormField v-else name="code" label="Код из письма" :error="fieldError">
          <CodeInput v-model="code" :disabled="busy" />
        </UFormField>
        <UFormField
          v-if="needsPassword"
          name="password"
          :error="mode === 'password' ? fieldError : undefined"
          :help="
            resetting
              ? 'Минимум 10 символов. После смены пароля войдите заново на всех устройствах.'
              : undefined
          "
        >
          <PasswordInput
            v-model="password"
            :disabled="busy"
            :label="resetting ? 'Новый пароль' : 'Пароль'"
            :autocomplete="resetting ? 'new-password' : 'current-password'"
          />
        </UFormField>
        <UFormField v-if="resetting && sent" name="confirmation">
          <PasswordInput
            v-model="confirmation"
            label="Повторите пароль"
            autocomplete="new-password"
            :disabled="busy"
          />
        </UFormField>
        <UAlert v-if="error" :title="error" color="error" variant="soft" />
        <UButton type="submit" size="xl" block class="group gap-3" :loading="busy" :disabled="busy">
          <span
            class="motion-safe:transition-transform motion-safe:duration-[390ms] ease-smooth motion-safe:group-hover:-translate-x-0.5 motion-safe:group-focus-visible:-translate-x-0.5 motion-safe:group-active:translate-x-0"
            >{{ action }}</span
          >
          <svg
            v-if="!busy"
            aria-hidden="true"
            width="24"
            height="20"
            viewBox="0 0 24 20"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
            class="shrink-0 motion-safe:[&>path]:transition-transform motion-safe:[&>path]:duration-[390ms] [&>path]:ease-smooth"
          >
            <path
              class="origin-[2px_10px] motion-safe:group-hover:scale-x-[1.46] motion-safe:group-focus-visible:scale-x-[1.46] motion-safe:group-active:scale-x-[1.15]"
              d="M2 10H15"
            />
            <path
              class="motion-safe:group-hover:translate-x-1.5 motion-safe:group-focus-visible:translate-x-1.5 motion-safe:group-active:translate-x-0.5"
              d="M10 5L15 10L10 15"
            /></svg
        ></UButton>
        <template v-if="sent">
          <UButton
            type="button"
            variant="ghost"
            class="min-h-10 whitespace-normal"
            :disabled="busy || !!seconds"
            @click="submit(true)"
          >
            Отправить ещё раз {{ seconds ? 'через ' + seconds + ' с' : '' }}
          </UButton>
          <UButton
            type="button"
            variant="ghost"
            class="min-h-10 whitespace-normal"
            :disabled="busy"
            @click="change(mode)"
          >
            Изменить почту
          </UButton>
        </template>
        <UButton
          v-if="resetting"
          type="button"
          variant="ghost"
          class="min-h-10 whitespace-normal"
          :disabled="busy"
          @click="change('password')"
        >
          Вернуться ко входу
        </UButton>
        <UButton
          v-else-if="mode === 'password'"
          type="button"
          variant="ghost"
          class="min-h-10 whitespace-normal"
          :disabled="busy"
          @click="change('reset')"
        >
          Забыли пароль или ещё не задали его?
        </UButton>
        <p
          v-else-if="!sent"
          class="mt-3 border-t border-stroke pt-5 text-[13px] leading-relaxed text-subtle"
        >
          При первом входе создаётся кабинет студента. Доступ сотрудника выдаёт университет.
        </p>
      </UForm>
    </div>
  </main>
</template>
