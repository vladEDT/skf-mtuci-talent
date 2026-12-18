<script setup lang="ts">
import type { PasswordInputProps } from './types';

import { useToggle } from '@vueuse/core';

import { FloatInput } from '@/shared/ui/float-input';

defineProps<PasswordInputProps>();
const password = defineModel<string>({ required: true });
const [visible, toggle] = useToggle(false);
</script>
<template>
  <FloatInput
    v-model="password"
    :label="label"
    :autocomplete="autocomplete"
    :type="visible ? 'text' : 'password'"
    :disabled="disabled"
    required
  >
    <template #trailing>
      <UButton
        type="button"
        variant="ghost"
        color="neutral"
        :icon="visible ? 'i-lucide-eye-off' : 'i-lucide-eye'"
        :aria-label="(visible ? 'Скрыть' : 'Показать') + ' · ' + label"
        :disabled="disabled"
        @click="toggle()"
      />
    </template>
  </FloatInput>
</template>
