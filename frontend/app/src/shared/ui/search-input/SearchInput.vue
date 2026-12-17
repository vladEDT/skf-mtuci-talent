<script setup lang="ts">
import type { SearchInputProps } from './types';

import { useSearchInput } from '@/shared/composables/useSearchInput';

defineProps<SearchInputProps>();
const model = defineModel<string>({ required: true });

const { input, clear, compact } = useSearchInput(model);
</script>
<template>
  <div class="search line">
    <UIcon name="i-lucide-search" /><input
      ref="input"
      v-model="model"
      maxlength="250"
      type="search"
      :aria-label="label"
      :placeholder="compact && submit ? 'Имя, навык или опыт' : label"
    />
    <button v-if="model" type="button" class="erase" aria-label="Очистить поиск" @click="clear">
      <UIcon name="i-lucide-x" />
    </button>
    <button v-if="submit" class="btn primary" type="submit">Найти</button>
  </div>
</template>
