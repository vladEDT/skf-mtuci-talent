<script setup lang="ts">
import type { ApplicationCardProps } from '../model/status';

import { applicationDate } from '../lib/applicationDate';
import { stages } from '../model/status';
import ApplicationMessage from './ApplicationMessage.vue';

defineProps<ApplicationCardProps>();
</script>
<template>
  <UCard
    as="article"
    class="min-w-0 wrap-anywhere transition-shadow duration-200 hover:shadow-md hover:shadow-primary/5 hover:ring-primary/25"
    :ui="{ body: 'flex h-full flex-col gap-4 p-5 sm:p-6' }"
  >
    <div class="flex items-start gap-3">
      <img
        v-if="item.logo"
        :src="item.logo"
        alt=""
        width="48"
        height="48"
        class="size-12 shrink-0 rounded-2xl bg-white object-contain ring-1 ring-stroke"
      />
      <span
        v-else
        aria-hidden="true"
        class="grid size-12 shrink-0 place-items-center rounded-2xl bg-linear-to-br from-lilac to-violet-100 text-xl font-bold text-primary ring-1 ring-primary/10 ring-inset"
        >{{ item.company.slice(0, 1).toUpperCase() }}</span
      >
      <div class="min-w-0">
        <p class="text-sm font-medium text-subtle">{{ item.company }}</p>
        <h2 class="mt-1 text-lg leading-snug font-bold tracking-tight text-ink sm:text-xl">
          {{ item.job_title }}
        </h2>
      </div>
    </div>
    <UBadge
      class="self-start rounded-full px-3 py-1.5"
      variant="soft"
      :icon="stages[item.status].icon"
      :color="stages[item.status].color"
      >{{ stages[item.status].label }}</UBadge
    >
    <div
      v-if="item.rejection_reason"
      class="rounded-xl border-l-2 border-rose-300 bg-rose-50/70 p-4 text-sm leading-6 text-rose-950"
    >
      <h3 class="mb-1 font-bold">Причина отказа</h3>
      <p class="whitespace-pre-line">{{ item.rejection_reason }}</p>
    </div>
    <ApplicationMessage v-if="item.message" :message="item.message" own />
    <div
      class="mt-auto flex flex-wrap justify-between gap-x-3 gap-y-1.5 border-t border-stroke pt-4 text-xs font-medium text-subtle"
    >
      <time :datetime="item.created_at">Отправлен {{ applicationDate(item.created_at) }}</time>
      <time v-if="item.status !== 'submitted'" :datetime="item.updated_at"
        >Обновлён {{ applicationDate(item.updated_at) }}</time
      >
    </div>
  </UCard>
</template>
