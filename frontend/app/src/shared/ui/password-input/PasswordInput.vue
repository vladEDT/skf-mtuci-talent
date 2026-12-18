<script setup lang="ts">
import type { PasswordInputProps } from './types';

import { useToggle } from '@vueuse/core';

import { FloatInput } from '@/shared/ui/float-input';

defineProps<PasswordInputProps>();
const password = defineModel<string>({ required: true });
const [visible, toggle] = useToggle(false);
</script>
<template>
  <div class="password-input">
    <FloatInput
      v-model="password"
      :label="label"
      :autocomplete="autocomplete"
      :type="visible ? 'text' : 'password'"
      :disabled="disabled"
      required
    />
    <button
      type="button"
      class="btn"
      :aria-label="(visible ? 'Скрыть' : 'Показать') + ' · ' + label"
      :disabled="disabled"
      @click="toggle()"
    >
      <UIcon :name="visible ? 'i-lucide-eye-off' : 'i-lucide-eye'" />
    </button>
  </div>
</template>
<style scoped>
.password-input {
  position: relative;
}
.password-input :deep(input) {
  padding-right: 52px;
}
.btn {
  position: absolute;
  inset: 6px 6px 6px auto;
  width: 44px;
  font-size: 19px;
  padding: 0;
}
</style>
