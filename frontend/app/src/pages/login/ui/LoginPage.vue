<script setup lang="ts">
import { CodeInput } from '@/shared/ui/code-input';
import { FloatInput } from '@/shared/ui/float-input';

import { useLoginPage } from '../composables/useLoginPage';

const { email, code, sent, busy, error, seconds, submit, change } = useLoginPage();
</script>
<template>
  <section class="signin">
    <div class="intro">
      <img class="campus" src="/campus.svg" alt="" />
      <div class="eyebrow"><UIcon name="i-lucide-radio-tower" />СКФ МТУСИ</div>
      <h1>Кадровый<br />контур</h1>
      <p>Навыки, проекты и достижения студентов в одном каталоге.</p>
    </div>
    <form @submit.prevent="submit()">
      <h2>{{ sent ? 'Проверьте почту' : 'Вход в систему' }}</h2>
      <p>
        {{
          sent
            ? 'Отправили шестизначный код на ' + email + '. Он действует 5 минут.'
            : 'Введите электронную почту, чтобы получить код для входа.'
        }}
      </p>
      <FloatInput
        v-if="!sent"
        v-model="email"
        label="Электронная почта"
        type="email"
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
      <p v-if="error" role="alert">{{ error }}</p>
      <button class="btn primary" :disabled="busy || (sent && code.length !== 6)">
        {{ busy ? 'Подождите…' : sent ? 'Войти' : 'Получить код'
        }}<UIcon name="i-lucide-arrow-right" />
      </button>
      <template v-if="sent">
        <button type="button" class="btn" :disabled="busy || !!seconds" @click="submit(true)">
          Отправить ещё раз {{ seconds ? 'через ' + seconds + ' с' : '' }}
        </button>
        <button type="button" class="btn" :disabled="busy" @click="change">Изменить почту</button>
      </template>
      <small v-else
        >При первом входе создаётся кабинет студента. Доступ сотрудника выдаёт университет.</small
      >
    </form>
  </section>
</template>
