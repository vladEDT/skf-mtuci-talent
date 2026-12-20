<script setup lang="ts">
import { FloatMultiSelect } from '@/shared/ui/float-select';
import { PageHero } from '@/shared/ui/page-hero';

import { useMyApplications } from '../composables/useMyApplications';
import { statusOptions } from '../model/status';
import ApplicationCard from './ApplicationCard.vue';
import ResponsesSkeleton from './ResponsesSkeleton.vue';

const { session, selected, filter, page, request } = useMyApplications();
const { data, status, refresh } = request;
</script>
<template>
  <PageHero>
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div>
        <p class="mb-2 text-xs font-bold tracking-widest text-violet-200 uppercase">
          Центр карьеры
        </p>
        <h1 class="text-2xl font-bold tracking-tight sm:text-4xl">Мои отклики</h1>
        <p class="mt-2 text-sm leading-6 text-violet-100">
          Здесь можно следить за статусом откликов и решениями центра карьеры.
        </p>
      </div>
      <UButton
        v-if="session.user?.show_vacancies"
        to="/vacancies"
        variant="outline"
        class="max-sm:w-full"
        trailing-icon="i-lucide-arrow-right"
        >Найти вакансии</UButton
      >
    </div>
  </PageHero>
  <div class="my-5 flex flex-wrap items-center justify-between gap-3">
    <UButton v-if="selected" to="/applications" variant="link" icon="i-lucide-arrow-left"
      >Все мои отклики</UButton
    >
    <div v-else class="w-full sm:w-64">
      <FloatMultiSelect v-model="filter" :items="statusOptions" label="Статус отклика" clearable />
    </div>
    <UButton
      icon="i-lucide-refresh-cw"
      variant="ghost"
      :loading="status === 'pending'"
      @click="refresh()"
      >Обновить</UButton
    >
  </div>
  <ResponsesSkeleton v-if="status === 'pending'" mode="mine" :single="!!selected" />
  <UAlert
    v-else-if="status === 'error'"
    color="error"
    title="Не удалось загрузить отклики. Попробуйте обновить список."
  />
  <template v-else-if="data?.data.length">
    <div class="grid items-stretch gap-5" :class="!selected && 'md:grid-cols-2 xl:grid-cols-3'">
      <ApplicationCard v-for="item in data.data" :key="item.id" :item="item" />
    </div>
    <UPagination
      v-if="data.total > 10"
      v-model:page="page"
      :items-per-page="10"
      :total="data.total"
      class="mt-6 flex justify-center"
    />
  </template>
  <UCard v-else class="py-10 text-center"
    ><div
      class="mx-auto mb-4 grid size-14 place-items-center rounded-2xl bg-violet-100 text-primary"
    >
      <UIcon name="i-lucide-send" class="size-6" />
    </div>
    <h2 class="text-lg font-bold">
      {{
        selected
          ? 'Отклик больше недоступен'
          : filter.length
            ? 'Нет откликов с таким статусом'
            : 'Вы ещё не откликались'
      }}
    </h2>
    <UButton v-if="filter.length" class="mt-4" variant="soft" @click="filter = []"
      >Сбросить фильтр</UButton
    >
    <p v-else-if="!selected" class="mt-2 text-sm text-subtle">
      После отправки анкеты на вакансию здесь появится ваш первый отклик.
    </p>
  </UCard>
</template>
