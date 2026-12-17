<script setup lang="ts">
import type { CodeInputProps } from './types';

import { useCodeInput } from '@/shared/composables/useCodeInput';

const code = defineModel<string>({ required: true });
defineProps<CodeInputProps>();

const { digits } = useCodeInput(code);
</script>
<template>
  <div class="otp" :class="{ invalid }">
    <strong>Код из письма</strong>
    <UPinInput
      v-model="digits"
      :length="6"
      type="number"
      otp
      autofocus
      placeholder=" "
      :disabled="disabled"
      :highlight="false"
      :ui="{ root: 'otp-row', base: 'otp-cell' }"
      aria-label="Шестизначный код из письма"
    />
  </div>
</template>
