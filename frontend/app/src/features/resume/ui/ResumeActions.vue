<script setup lang="ts">
import type { ResumeActionsProps } from '../model/ResumeActions';

import { useResumeActions } from '../composables/useResumeActions';

const props = defineProps<ResumeActionsProps>();

const { preview, busy, open, close } = useResumeActions(props);
</script>
<template>
  <div class="line actions">
    <button class="btn primary" :disabled="busy" @click="open()">
      <UIcon name="i-lucide-file" />Открыть PDF</button
    ><button v-if="allowed" class="btn white" :disabled="busy" @click="open(true)">
      <UIcon name="i-lucide-download" />Скачать
    </button>
    <UModal :open="!!preview" title="Резюме" :ui="{ content: 'max-w-4xl' }" @update:open="close"
      ><template #body
        ><iframe
          v-if="preview"
          title="Резюме PDF"
          :src="preview + '#toolbar=0'"
          class="w-full h-[72vh]" /></template
    ></UModal>
  </div>
</template>
