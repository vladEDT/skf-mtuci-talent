<script setup lang="ts">
import type { FileInputProps } from './types';

defineProps<FileInputProps>();
const resume = defineModel<File | null>({ default: null });
</script>
<template>
  <UFileUpload
    v-model="resume"
    accept=".pdf,application/pdf"
    :icon="current ? 'i-lucide-file-check' : 'i-lucide-file-up'"
    :ui="{ label: 'wrap-anywhere' }"
    :label="current || 'Загрузить резюме'"
    :description="required ? 'PDF до 5 МБ' : 'Заменить файл · PDF до 5 МБ'"
    :file-image="false"
  />
</template>
