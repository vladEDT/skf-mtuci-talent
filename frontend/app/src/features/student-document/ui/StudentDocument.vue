<script setup lang="ts">
import type { StudentDocumentProps } from '../model/StudentDocument';

import { useStudentDocument } from '../composables/useStudentDocument';

const props = defineProps<StudentDocumentProps>();

const { preview, image, busy, open, close } = useStudentDocument(props);
</script>
<template>
  <div class="flex flex-wrap gap-2">
    <UButton
      v-if="diploma"
      icon="i-lucide-file-badge"
      variant="soft"
      :loading="busy"
      class="min-h-10 max-w-full whitespace-normal"
      @click="open()"
      >Открыть диплом</UButton
    >
    <UButton
      v-else
      icon="i-lucide-file"
      class="min-h-10 grow text-xs"
      :disabled="busy"
      @click="open()"
      >Открыть PDF</UButton
    >
    <UButton
      v-if="allowed && !diploma"
      icon="i-lucide-download"
      class="min-h-10 grow text-xs"
      variant="outline"
      :disabled="busy"
      @click="open(true)"
      >Скачать</UButton
    >
    <UModal
      :open="!!preview"
      :title="diploma ? 'Диплом' : 'Резюме'"
      fullscreen
      close-label="Закрыть"
      :close="{ icon: 'i-lucide-x', size: 'lg' }"
      :ui="{ content: 'rounded-none', body: 'flex min-h-0 flex-1 p-0 sm:p-0' }"
      @update:open="close"
      ><template #body
        ><img
          v-if="preview && image"
          class="size-full bg-slate-950 object-contain"
          :src="preview"
          alt="Диплом" />
        <iframe
          v-else-if="preview"
          :title="diploma ? 'Диплом PDF' : 'Резюме PDF'"
          :src="preview + '#toolbar=0'"
          class="size-full" /></template
    ></UModal>
  </div>
</template>
