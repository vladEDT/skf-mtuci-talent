<script setup lang="ts">
import type { ConfirmDialogEmits, ConfirmDialogProps } from './types';

defineProps<ConfirmDialogProps>();
const emit = defineEmits<ConfirmDialogEmits>();
const open = defineModel<boolean>('open', { required: true });
</script>
<template>
  <UModal v-model:open="open" :title="title" :description="description" close-label="Закрыть"
    ><template #footer
      ><div class="flex w-full flex-wrap items-center justify-end gap-2 max-sm:[&>button]:flex-1">
        <UButton variant="outline" @click="open = false">Отмена</UButton
        ><UButton
          color="primary"
          @click="
            open = false;
            emit('confirm');
          "
        >
          {{ confirm }}
        </UButton>
      </div></template
    ></UModal
  >
</template>
