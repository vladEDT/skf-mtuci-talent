<script setup lang="ts">
import type { FloatSelectProps } from './types';

import { FloatLabel } from '@/shared/ui/float-label';

defineProps<FloatSelectProps>();
const model = defineModel<string>({ required: true });
</script>
<template>
  <div class="field field-select">
    <USelectMenu
      :model-value="model || undefined"
      :items="items"
      :disabled="disabled"
      value-key="value"
      :search-input="items.length > 8 ? { placeholder: 'Поиск…' } : false"
      :aria-label="label"
      :ui="{
        base: 'field-trigger',
        content: 'field-menu',
        item: 'field-option',
        itemLabel: 'whitespace-normal break-words',
      }"
      @update:model-value="model = $event ?? ''"
    >
      <template #empty>Ничего не найдено</template>
    </USelectMenu>
    <button
      v-if="clearable && model"
      type="button"
      class="clear-option"
      :aria-label="'Очистить ' + label"
      @click="model = ''"
    >
      <UIcon name="i-lucide-x" />
    </button>
    <FloatLabel :raised="!!model">{{ label }}</FloatLabel>
  </div>
</template>
