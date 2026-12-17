<script setup lang="ts">
import type { FileInputProps } from './types';

import { useFileInput } from '@/shared/composables/useFileInput';

defineProps<FileInputProps>();

const { name, update } = useFileInput();
</script>
<template>
  <label class="upload line"
    ><UIcon name="i-lucide-file-up" /><span
      >{{ name || (required ? 'Загрузить резюме' : 'Заменить резюме')
      }}<small
        >PDF до 5 МБ {{ required ? '' : '· без загрузки останется текущий файл' }}</small
      ></span
    ><input
      type="file"
      name="resume"
      accept=".pdf,application/pdf"
      :required="required"
      @change="update"
  /></label>
</template>
