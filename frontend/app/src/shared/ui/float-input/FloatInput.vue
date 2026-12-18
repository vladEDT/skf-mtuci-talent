<script setup lang="ts">
import type { FloatInputProps } from './types';

import { floatingBase } from '@/shared/config/components-configs';
import { FloatLabel } from '@/shared/ui/float-label';

defineOptions({ inheritAttrs: false });
defineProps<FloatInputProps>();
const model = defineModel<string>({ default: '' });
const id = useId();
</script>

<template>
  <UTextarea
    v-if="rows"
    :id="id"
    v-model="model"
    :rows="rows"
    v-bind="$attrs"
    :required="required"
    placeholder=" "
    :ui="{ base: floatingBase }"
  >
    <FloatLabel :required="required" :html-for="id" :raised="!!model">{{ label }}</FloatLabel>
  </UTextarea>
  <UInput
    v-else
    :id="id"
    v-model="model"
    v-bind="$attrs"
    :required="required"
    placeholder=" "
    :ui="{ base: [floatingBase, $slots.trailing && 'pe-13'] }"
  >
    <FloatLabel :required="required" :html-for="id" :raised="!!model">{{ label }}</FloatLabel>
    <template v-if="$slots.trailing" #trailing><slot name="trailing" /></template>
  </UInput>
</template>
