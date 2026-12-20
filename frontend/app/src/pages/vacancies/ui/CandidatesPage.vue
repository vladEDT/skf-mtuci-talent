<script setup lang="ts">
import { SaveShortlist } from '@/features/save-shortlist';
import { PageHero } from '@/shared/ui/page-hero';

import { useCandidates } from '../composables/useCandidates';
import ResponsesSkeleton from './ResponsesSkeleton.vue';
import SkillMatch from './SkillMatch.vue';

const { request, selected, page, saving, toggle, saved } = useCandidates();
const { data, status, refresh } = request;
</script>
<template>
  <UButton to="/vacancies" icon="i-lucide-arrow-left" class="mb-4" variant="link"
    >Все вакансии</UButton
  >
  <ResponsesSkeleton v-if="status === 'pending'" mode="candidates" />
  <UAlert v-else-if="status === 'error'" color="error" title="Не удалось загрузить кандидатов"
    ><template #actions
      ><UButton variant="soft" @click="refresh()">Повторить</UButton></template
    ></UAlert
  >
  <template v-else-if="data">
    <PageHero>
      <p class="text-xs font-bold tracking-widest text-violet-200 uppercase">
        Подбор кандидатов · {{ data.vacancy.company }}
      </p>
      <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-4xl">{{ data.vacancy.title }}</h1>
      <div v-if="data.vacancy.required_skills?.length" class="mt-4 flex flex-wrap gap-2">
        <UBadge
          v-for="name in data.vacancy.required_skills"
          :key="name"
          class="max-w-full bg-white/15 wrap-anywhere whitespace-normal text-white"
          >{{ name }}</UBadge
        >
      </div>
    </PageHero>
    <div class="my-6 flex flex-wrap items-center justify-between gap-3">
      <h2 class="flex items-center gap-2 text-xl font-bold">
        По совпадению навыков <UBadge variant="soft">{{ data.total }}</UBadge>
      </h2>
      <UButton
        :to="'/vacancies/' + data.vacancy.id + '/applications'"
        variant="soft"
        trailing-icon="i-lucide-arrow-right"
        >Смотреть отклики</UButton
      >
    </div>
    <p class="mb-4 text-sm leading-6 text-subtle">
      Процент показывает долю требований, найденных в навыках и инструментах. Студенты со статусом
      «Пока не ищу работу» исключены.
    </p>
    <UCard v-if="!data.data.length" class="py-9 text-center"
      ><h2 class="text-lg font-bold">
        {{
          data.vacancy.required_skills?.length
            ? 'Пока нет совпадений'
            : 'Укажите навыки в форме вакансии'
        }}
      </h2>
      <p class="mt-2 text-sm text-subtle">
        Для подбора нужен хотя бы один общий навык с подтверждённой анкетой.
      </p></UCard
    >
    <div v-else class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
      <UCard
        v-for="item in data.data"
        :key="item.id"
        class="min-w-0"
        :ui="{ body: 'flex h-full flex-col gap-5' }"
      >
        <div class="flex items-center gap-3">
          <UAvatar class="size-12 shrink-0" :alt="item.name" :src="item.avatar || undefined" />
          <div class="min-w-0 wrap-anywhere">
            <h3 class="font-bold">{{ item.name }}</h3>
            <p class="mt-1 text-xs leading-5 text-subtle">
              {{ item.program }} · {{ item.course }} курс · {{ item.study_group }}
            </p>
          </div>
        </div>
        <SkillMatch :match="item.match" />
        <div class="mt-auto flex flex-wrap items-center justify-between gap-2">
          <UButton
            :to="'/students/' + item.id"
            target="_blank"
            rel="noopener"
            variant="link"
            trailing-icon="i-lucide-arrow-up-right"
            >Открыть анкету</UButton
          >
          <UButton
            :aria-pressed="selected.includes(item.id)"
            :variant="selected.includes(item.id) ? 'solid' : 'soft'"
            :icon="selected.includes(item.id) ? 'i-lucide-check' : 'i-lucide-bookmark'"
            @click="toggle(item.id)"
            >{{ selected.includes(item.id) ? 'Выбран' : 'Выбрать' }}</UButton
          >
        </div></UCard
      >
    </div>
    <UPagination
      v-if="data.total > 12"
      v-model:page="page"
      :items-per-page="12"
      :total="data.total"
      class="mt-6 flex justify-center"
    />
    <div
      v-if="selected.length"
      class="sticky bottom-4 mt-5 flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-primary p-4 text-white shadow-xl"
    >
      <strong>Выбрано · {{ selected.length }}</strong>
      <UButton
        variant="outline"
        class="max-sm:w-full"
        icon="i-lucide-folder-plus"
        @click="saving = true"
        >Сохранить в подборку</UButton
      >
    </div>
    <SaveShortlist v-model:open="saving" :ids="selected" :initial="data.vacancy" @saved="saved" />
  </template>
</template>
