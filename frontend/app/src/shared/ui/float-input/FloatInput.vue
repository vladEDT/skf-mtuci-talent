<script setup lang="ts">
import type { FloatInputProps } from './types';

import { FloatLabel } from '@/shared/ui/float-label';

defineOptions({ inheritAttrs: false });
defineProps<FloatInputProps>();
const model = defineModel<string>({ default: '' });
const id = useId();
</script>
<template>
  <div class="field-stack">
    <div class="field" :class="{ invalid: error }">
      <textarea
        v-if="rows"
        :id="id"
        v-model="model"
        :rows="rows"
        v-bind="$attrs"
        :aria-invalid="!!error"
        :aria-describedby="hint || error ? id + '-help' : undefined"
      />
      <input
        v-else
        :id="id"
        v-model="model"
        v-bind="$attrs"
        :aria-invalid="!!error"
        :aria-describedby="hint || error ? id + '-help' : undefined"
      />
      <FloatLabel :html-for="id" :raised="!!model">{{ label }}</FloatLabel>
    </div>
    <small v-if="error || hint" :id="id + '-help'" :role="error ? 'alert' : undefined">{{
      error || hint
    }}</small>
  </div>
</template>
