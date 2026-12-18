<script setup lang="ts">
import type { SearchInputProps } from './types';

import { useSearchInput } from '@/shared/composables/useSearchInput';

defineProps<SearchInputProps>();
const model = defineModel<string>({ required: true });
const { input, clear, compact } = useSearchInput(model);
</script>
<template>
  <div
    class="mt-5 flex w-full max-w-3xl items-center gap-1 rounded-xl bg-white p-1.5 text-ink shadow-md transition-shadow focus-within:ring-3 focus-within:ring-violet-300"
  >
    <UInput
      ref="input"
      v-model="model"
      variant="none"
      icon="i-lucide-search"
      :maxlength="250"
      type="search"
      :aria-label="label"
      :placeholder="compact && compactLabel ? compactLabel : label"
      :ui="{ base: 'min-h-11 text-sm sm:text-base [&::-webkit-search-cancel-button]:hidden' }"
    >
      <template v-if="model" #trailing
        ><UButton
          type="button"
          icon="i-lucide-x"
          variant="ghost"
          aria-label="Очистить поиск"
          @click="clear"
      /></template>
    </UInput>
    <UButton v-if="submit" size="lg" type="submit" class="shrink-0 whitespace-nowrap max-sm:px-3"
      >Найти</UButton
    >
  </div>
</template>
