<script setup lang="ts">
import { CodeInput } from '@/shared/ui/code-input';
import { FloatInput } from '@/shared/ui/float-input';
import { PasswordInput } from '@/shared/ui/password-input';

import { useLoginPage } from '../composables/useLoginPage';

const {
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
  <main class="signin">
    <aside class="login-photo" aria-label="О сервисе">
      <div class="product">
        <p class="product-title">Талант СКФ МТУСИ</p>
        <p class="product-summary">Навыки, проекты и достижения студентов в одном каталоге.</p>
      </div>
    </aside>
    <div class="login-panel">
      <form @submit.prevent="submit()">
        <img
          class="login-mark"
          src="/brand/talent.svg"
          alt="Талант СКФ МТУСИ"
          width="166"
          height="48"
        />
        <h1>{{ heading }}</h1>
        <div v-if="!sent && !resetting" class="methods" role="group" aria-label="Способ входа">
          <button
            type="button"
            :disabled="busy"
            :aria-pressed="mode === 'code'"
            @click="change('code')"
          >
            По коду
          </button>
          <button
            type="button"
            :disabled="busy"
            :aria-pressed="mode === 'password'"
            @click="change('password')"
          >
            По паролю
          </button>
        </div>
        <p v-if="success" role="status" class="login-description">
          Пароль сохранён. Войдите с новым паролем.
        </p>
        <p v-else-if="sent" class="login-description" aria-live="polite">
          Отправили код на <strong>{{ email }}</strong
          >. Он действует 5 минут.
        </p>
        <p v-else-if="resetting" class="login-description">
          Отправим код на почту, чтобы вы могли задать первый пароль или восстановить доступ.
        </p>
        <p v-else-if="mode === 'code'" class="login-description">
          На эту почту придёт одноразовый код для входа.
        </p>
        <FloatInput
          v-if="!sent"
          v-model="email"
          label="Электронная почта"
          type="email"
          :disabled="busy"
          autocomplete="email"
          required
          maxlength="254"
        />
        <CodeInput
          v-else
          v-model="code"
          :disabled="busy"
          :invalid="!!error"
          @update:model-value="error = ''"
        />
        <PasswordInput
          v-if="needsPassword"
          :key="mode"
          v-model="password"
          :disabled="busy"
          :label="resetting ? 'Новый пароль' : 'Пароль'"
          :autocomplete="resetting ? 'new-password' : 'current-password'"
        />
        <template v-if="resetting && sent">
          <PasswordInput
            v-model="confirmation"
            label="Повторите пароль"
            autocomplete="new-password"
            :disabled="busy"
          />
          <small
            >Минимум 10 символов. После смены пароля потребуется войти заново на всех
            устройствах.</small
          >
        </template>
        <p v-if="error" role="alert">{{ error }}</p>
        <button
          class="btn primary login-submit"
          :aria-busy="busy"
          :disabled="busy || (sent && code.length !== 6)"
        >
          <span>{{ action }}</span>
          <svg
            class="login-arrow"
            aria-hidden="true"
            width="24"
            height="20"
            viewBox="0 0 24 20"
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path class="shaft" d="M2 10H15" />
            <path class="tip" d="M10 5L15 10L10 15" />
          </svg>
        </button>
        <template v-if="sent">
          <button type="button" class="btn" :disabled="busy || !!seconds" @click="submit(true)">
            Отправить ещё раз {{ seconds ? 'через ' + seconds + ' с' : '' }}
          </button>
          <button type="button" class="btn" :disabled="busy" @click="change(mode)">
            Изменить почту
          </button>
        </template>
        <button
          v-if="resetting"
          type="button"
          class="btn"
          :disabled="busy"
          @click="change('password')"
        >
          Вернуться ко входу
        </button>
        <button
          v-else-if="mode === 'password'"
          type="button"
          class="btn"
          :disabled="busy"
          @click="change('reset')"
        >
          Забыли пароль или ещё не задали его?
        </button>
        <p v-else-if="!sent" class="login-note">
          При первом входе создаётся кабинет студента. Доступ сотрудника выдаёт университет.
        </p>
      </form>
    </div>
  </main>
</template>
<style scoped>
.methods {
  display: grid;
  grid-template-columns: 1fr 1fr;
  padding: 4px;
  gap: 4px;
  background: #f3f1fa;
  border-radius: 13px;
}
.methods button {
  padding: 10px 0;
  border-radius: 10px;
  color: var(--muted);
  font-weight: 650;
  transition:
    background-color 0.22s ease,
    color 0.2s ease,
    box-shadow 0.22s ease;
}
.methods button:hover {
  color: var(--purple);
  background-color: #ebe6fc;
}
.methods button[aria-pressed='true'] {
  background-color: white;
  color: var(--purple);
  box-shadow: 0 2px 6px #37256715;
}
form small {
  color: var(--muted);
}
.login-panel {
  padding-block: 32px;
}

.signin {
  display: grid;
  min-height: 100vh;
  min-height: 100dvh;
  background: white;
}
.login-photo {
  display: none;
}
.login-panel {
  display: grid;
  place-items: center;
  padding-inline: clamp(24px, 6vw, 84px);
  min-width: 0;
}
form {
  display: flex;
  flex-direction: column;
  width: min(100%, 416px);
  min-width: 0;
  gap: 16px;
}
.login-mark {
  width: 166px;
  height: auto;
  margin-bottom: 16px;
}
h1 {
  font-size: clamp(28px, 2.65vw, 40px);
  font-weight: 750;
  line-height: 1.15;
  letter-spacing: -0.04em;
}
.login-description,
.login-note {
  color: var(--muted);
  line-height: 1.65;
  overflow-wrap: anywhere;
}
.login-description {
  font-size: 15px;
  margin-bottom: 4px;
}
.login-note {
  font-size: 13px;
  border-top: 1px solid var(--border);
  padding-top: 22px;
  margin-top: 12px;
}
form :deep(.field input) {
  font-size: 16px;
  min-height: 56px;
}
form :deep(.field .float-caption:not(.raised)) {
  top: 18px;
}
form :deep(.field:focus-within .float-caption) {
  top: 6px;
}
.btn.primary {
  min-height: 54px;
  font-size: 15px;
  gap: 12px;
}
@media (prefers-reduced-motion: no-preference) {
  .login-arrow path,
  .login-submit > span {
    transition: transform 340ms var(--motion);
  }
  .shaft {
    transform-origin: 2px 10px;
  }
  .login-submit:focus-visible,
  .login-submit:enabled:hover {
    --arrow-offset: 6px;
    --shaft-scale: 1.46;
    --text-offset: -2px;
  }
  .login-submit:enabled:active {
    --arrow-offset: 2px;
    --shaft-scale: 1.15;
    --text-offset: 0;
  }
  .login-submit > span {
    transform: translateX(var(--text-offset, 0));
  }
  .tip {
    transform: translateX(var(--arrow-offset, 0));
  }
  .shaft {
    transform: scaleX(var(--shaft-scale, 1));
  }
}
[role='alert'] {
  color: #a12044;
}
@media (min-width: 761px) {
  .signin {
    grid-template-columns: minmax(0, 1.08fr) minmax(405px, 1fr);
  }
  .login-photo {
    display: flex;
    align-items: flex-end;
    color: white;
    padding: clamp(26px, 3.8vw, 84px);
    background:
      linear-gradient(
        180deg,
        rgba(37, 23, 85, 0.02) 31%,
        rgba(31, 15, 70, 0.12) 48%,
        rgba(25, 16, 59, 0.63) 76%,
        rgba(26, 12, 65, 0.93) 100%
      ),
      url('/project-workspace.webp') center 26% / cover no-repeat #38267c;
  }
  .product-title {
    font-size: clamp(27px, 4vw, 82px);
    font-weight: 770;
    line-height: 1.12;
    letter-spacing: -0.05em;
  }
  .product-summary {
    margin-top: 16px;
    max-width: 25em;
    line-height: 1.55;
    font-size: clamp(15px, 1.3vw, 21px);
    color: #f3efff;
  }
}
</style>
