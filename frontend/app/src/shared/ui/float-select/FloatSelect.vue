<script setup lang="ts">
import type { FloatSelectProps } from './types';

import { FloatLabel } from '@/shared/ui/float-label';

import { useSelectMenu } from './useSelectMenu';

defineProps<FloatSelectProps>();
const { open, content } = useSelectMenu();
const model = defineModel<string>({ required: true });
</script>
<template>
  <div class="relative min-w-0">
    <USelectMenu
      v-model:open="open"
      :content="content"
      :model-value="model || undefined"
      :items="items"
      :disabled="disabled"
      value-key="value"
      :search-input="items.length > 8 ? { placeholder: 'Поиск…' } : false"
      :aria-label="label"
      :aria-required="required"
      @update:model-value="model = $event ?? ''"
    >
      <template #empty>Ничего не найдено</template>
    </USelectMenu>
    <FloatLabel :required="required" :raised="open || !!model">{{ label }}</FloatLabel>
    <UButton
      v-if="clearable && model"
      type="button"
      class="absolute end-7 top-1/2 -translate-y-1/2"
      :disabled="disabled"
      size="xs"
      color="neutral"
      variant="ghost"
      icon="i-lucide-x"
      :aria-label="'Очистить ' + label"
      @click="model = ''"
    />
  </div>
</template>
