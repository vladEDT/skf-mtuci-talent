<script setup lang="ts">
import { PageHero } from '@/shared/ui/page-hero';

import { useModerationQueue } from '../composables/useModerationQueue';
import ModerationSkeleton from './ModerationSkeleton.vue';

const { filter, page, tabs, changeFilter, changePage, request } = useModerationQueue();
const { data, status, refresh } = request;
</script>
<template>
  <PageHero>
    <h1 class="text-2xl font-bold tracking-tight sm:text-4xl">Модерация студентов</h1>
    <p class="mt-2 text-sm text-violet-100">
      Проверьте анкету и документы. После подтверждения профиль появится в каталоге.
    </p>
  </PageHero>
  <div class="my-6 flex flex-wrap items-center justify-between gap-3">
    <UTabs
      aria-label="Статус проверки"
      :items="tabs"
      :content="false"
      :model-value="filter"
      @update:model-value="changeFilter"
    />
    <UButton
      variant="ghost"
      icon="i-lucide-refresh-cw"
      :loading="status === 'pending'"
      @click="refresh()"
      >Обновить</UButton
    >
  </div>
  <ModerationSkeleton v-if="status === 'pending'" />
  <UAlert
    v-else-if="status === 'error'"
    color="error"
    title="Не удалось загрузить анкеты. Обновите список."
  />
  <template v-else-if="data">
    <UCard v-if="data.data.length" :ui="{ body: 'divide-y divide-stroke p-0 sm:p-0' }">
      <NuxtLink
        v-for="item in data.data"
        :key="item.id"
        :to="{ path: '/moderation/' + item.id, query: { status: filter, page } }"
        class="group flex items-center gap-3 rounded-xl p-4 transition-colors hover:bg-lilac/40 focus-visible:outline-primary sm:gap-5 sm:p-5"
      >
        <UAvatar :src="item.avatar || undefined" :alt="item.name" class="size-12 shrink-0" />
        <div class="min-w-0 flex-1 wrap-anywhere">
          <h2 class="font-bold group-hover:text-primary">{{ item.name }}</h2>
          <p class="mt-1 text-sm text-subtle">
            {{ item.program }} · {{ item.course }} курс · {{ item.study_group }}
          </p>
        </div>
        <span class="hidden text-sm font-semibold text-primary sm:inline">{{
          filter === 'pending' ? 'Проверить' : 'Открыть'
        }}</span>
        <UIcon name="i-lucide-chevron-right" class="size-5 shrink-0 text-primary" />
      </NuxtLink>
    </UCard>
    <UEmpty
      v-else
      :title="
        page > 1
          ? 'На этой странице анкет нет'
          : filter === 'pending'
            ? 'Все анкеты проверены'
            : 'Нет отклонённых анкет'
      "
      icon="i-lucide-clipboard-check"
    >
      <template v-if="page > 1" #actions
        ><UButton @click="changePage(1)">На первую страницу</UButton></template
      >
    </UEmpty>
    <UPagination
      v-if="data.total > data.per_page"
      class="mt-6 flex justify-center"
      :total="data.total"
      :page="page"
      :items-per-page="data.per_page"
      @update:page="changePage"
    />
  </template>
</template>
