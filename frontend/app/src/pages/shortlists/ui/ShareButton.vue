<script setup lang="ts">
import type { Shortlist } from '@/entities/shortlist';

import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';

import { useShare } from '../composables/useShare';

defineProps<Pick<Shortlist, 'id'>>();
const { start, share, open, query, recipient, data, status, busy, failed } = useShare();
</script>
<template>
  <UButton variant="soft" icon="i-lucide-share-2" class="min-h-10" @click="start(id)"
    >Поделиться</UButton
  >
  <UModal
    v-model:open="open"
    title="Поделиться подборкой"
    description="Сотрудник увидит подборку в уведомлениях и сможет сохранить копию. Изменять оригинал можете только вы."
  >
    <template #body>
      <UFormField label="Сотрудник" required>
        <USelectMenu
          v-model="recipient"
          v-model:search-term="query"
          :items="status === 'pending' ? [] : data || []"
          value-key="id"
          class="w-full"
          placeholder="Имя или почта сотрудника"
          :search-input="{ placeholder: 'Найти сотрудника' }"
          ignore-filter
          :loading="status === 'pending'"
          :disabled="busy"
        >
          <template #empty
            ><SkeletonRegion
              v-if="status === 'pending'"
              label="Ищем сотрудников…"
              class="grid gap-3 p-2"
              ><SkeletonLines v-for="i in 3" :key="i" /></SkeletonRegion
            ><span v-else>Сотрудники не найдены</span></template
          >
        </USelectMenu></UFormField
      >
      <UAlert
        v-if="failed || status === 'error'"
        color="error"
        class="mt-4"
        title="Не удалось выполнить действие. Повторите попытку."
      />
      <UButton
        size="lg"
        block
        class="mt-5"
        icon="i-lucide-send"
        :disabled="!recipient"
        :loading="busy"
        @click="share"
        >Отправить</UButton
      >
    </template></UModal
  >
</template>
