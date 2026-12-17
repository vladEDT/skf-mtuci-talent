<script setup lang="ts">
import type { ExportStudentsProps } from '../model/ExportStudents';

import { useExportStudents } from '../composables/useExportStudents';

const props = defineProps<ExportStudentsProps>();

const { busy, download } = useExportStudents(props);
</script>
<template>
  <button
    type="button"
    class="btn white"
    :disabled="disabled || busy || !ids.length"
    :title="'Выгрузить в Excel · ' + ids.length"
    @click="download"
  >
    <UIcon
      :name="busy ? 'i-lucide-loader-circle' : 'i-lucide-file-spreadsheet'"
      :class="{ 'animate-spin': busy }"
    />
    {{ busy ? 'Готовим файл…' : 'В Excel' }} <span v-if="ids.length">· {{ ids.length }}</span>
  </button>
</template>
