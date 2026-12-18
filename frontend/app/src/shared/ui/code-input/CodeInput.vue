<script setup lang="ts">
import type { CodeInputProps } from './types';

import { useCodeInput } from '@/shared/composables/useCodeInput';

const code = defineModel<string>({ required: true });
defineProps<CodeInputProps>();

const { digits } = useCodeInput(code);
</script>
<template>
  <UPinInput
    v-model="digits"
    :length="6"
    type="number"
    otp
    autofocus
    placeholder=" "
    :disabled="disabled"
    aria-label="Шестизначный код из письма"
  />
</template>
