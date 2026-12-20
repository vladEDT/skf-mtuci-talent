<script setup lang="ts">
import type { FloatSelectProps } from './types';

import { FloatLabel } from '@/shared/ui/float-label';

import { useMultiSelect } from './useMultiSelect';

const props = defineProps<FloatSelectProps>();
const model = defineModel<string[]>({ required: true });
const { open, content, selected } = useMultiSelect(props, model);
</script>
<template>
  <div class="relative min-w-0">
    <USelectMenu
      v-model:open="open"
      :content="content"
      v-model="model"
      multiple
      :items="items"
      :disabled="disabled"
      value-key="value"
      :search-input="items.length > 8 ? { placeholder: 'Поиск…' } : false"
      :aria-label="label"
      :title="selected.join(', ')"
      :ui="{ base: model.length ? 'pe-16' : 'pe-9' }"
    >
      <template #default
        ><span v-if="model.length" class="flex w-full min-w-0 items-center gap-1"
          ><span class="truncate">{{ selected[0] }}</span
          ><span
            v-if="model.length > 1"
            class="shrink-0 rounded-md bg-lilac px-1 text-xs font-bold text-primary"
            >+{{ model.length - 1 }}</span
          ></span
        ></template
      >
      <template #empty>Ничего не найдено</template>
    </USelectMenu>
    <FloatLabel :raised="open || !!model.length">{{ label }}</FloatLabel>
    <UButton
      v-if="clearable && model.length"
      type="button"
      class="absolute end-7 top-1/2 -translate-y-1/2"
      :disabled="disabled"
      size="xs"
      color="neutral"
      variant="ghost"
      icon="i-lucide-x"
      :aria-label="'Очистить ' + label"
      @click="model = []"
    />
  </div>
</template>
