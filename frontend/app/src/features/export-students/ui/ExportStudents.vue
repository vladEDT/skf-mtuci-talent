<script setup lang="ts">
import type { ExportStudentsProps } from '../model/ExportStudents';

import { useExportStudents } from '../composables/useExportStudents';

const props = defineProps<ExportStudentsProps>();

const { busy, download } = useExportStudents(props);
</script>
<template>
  <UButton
    variant="outline"
    icon="i-lucide-file-spreadsheet"
    class="min-h-10"
    :loading="busy"
    :disabled="disabled || !ids.length"
    :title="'Выгрузить в Excel · ' + ids.length"
    @click="download"
  >
    {{ busy ? 'Готовим…' : 'В Excel' }}
    <span v-if="ids.length" class="hidden sm:inline">· {{ ids.length }}</span>
  </UButton>
</template>
