<script setup lang="ts">
import type { MessageProps } from '../model/status';

defineProps<MessageProps>();
</script>
<template>
  <UAccordion
    :items="[
      {
        label: own ? 'Моё сообщение' : 'Сообщение кандидата',
        icon: 'i-lucide-message-square-text',
        content: message,
      },
    ]"
  />
</template>
