<script setup lang="ts">
import type { ConfirmDialogEmits, ConfirmDialogProps } from './types';

defineProps<ConfirmDialogProps>();
const emit = defineEmits<ConfirmDialogEmits>();
const open = defineModel<boolean>('open', { required: true });
</script>
<template>
  <UModal v-model:open="open" :title="title" :description="description" close-label="Закрыть"
    ><template #footer
      ><div class="line">
        <button class="btn white" @click="open = false">Отмена</button
        ><button
          class="btn primary"
          @click="
            open = false;
            emit('confirm');
          "
        >
          {{ confirm }}
        </button>
      </div></template
    ></UModal
  >
</template>
