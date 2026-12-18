<script setup lang="ts">
import type { FloatLabelProps } from './types';

defineProps<FloatLabelProps>();
</script>
<template>
  <label
    :for="htmlFor"
    class="pointer-events-none absolute start-4 end-4 truncate transition-all duration-200 peer-focus:top-1.5 peer-focus:text-xs/4 peer-focus:text-primary peer-autofill:top-1.5 peer-autofill:text-xs/4 peer-aria-invalid:text-error"
    :class="raised ? 'top-1.5 text-xs/4 text-subtle' : 'top-4 text-sm/6 text-subtle'"
  >
    <slot /><span v-if="required" aria-hidden="true" class="ml-1 text-error">*</span>
  </label>
</template>
