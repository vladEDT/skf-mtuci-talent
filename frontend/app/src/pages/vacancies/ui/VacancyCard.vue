<script setup lang="ts">
import type { CardEvents, CardProps } from '../model/types';

import { formatLabels, kindLabels } from '@/entities/vacancy';

import { publishedLabel } from '../lib/vacancy';
import SkillMatch from './SkillMatch.vue';

defineProps<CardProps>();
const emit = defineEmits<CardEvents>();
</script>
<template>
  <article
    class="group relative flex min-w-0 flex-col gap-5 rounded-2xl bg-white p-5 text-ink ring-1 ring-stroke transition duration-300 hover:shadow-lg hover:shadow-violet-950/6 hover:ring-violet-300 sm:p-6"
  >
    <div class="flex items-center gap-3">
      <img
        v-if="job.logo"
        :src="job.logo"
        alt=""
        width="48"
        height="48"
        class="size-12 shrink-0 rounded-2xl bg-white object-contain ring-1 ring-stroke"
      />
      <span
        v-else
        class="grid size-12 shrink-0 place-items-center rounded-2xl text-xl font-bold"
        :class="
          job.kind === 'internship'
            ? 'bg-violet-100 text-violet-800'
            : job.kind === 'part'
              ? 'bg-teal-50 text-teal-800'
              : 'bg-blue-50 text-blue-800'
        "
        >{{ job.company.slice(0, 1).toUpperCase() }}</span
      >
      <div class="min-w-0 flex-1">
        <p class="truncate text-sm font-bold" :title="job.company">{{ job.company }}</p>
        <p class="mt-0.5 truncate text-xs text-subtle">
          {{ job.city || formatLabels[job.format] }}
        </p>
      </div>
      <span
        class="shrink-0 rounded-lg px-2 py-1 text-xs"
        :class="job.published_at ? 'text-subtle' : 'bg-amber-50 text-amber-800'"
        >{{ publishedLabel(job) }}</span
      >
    </div>
    <div>
      <h2 class="text-xl leading-tight font-bold tracking-tight wrap-anywhere">
        <button
          type="button"
          class="line-clamp-2 cursor-pointer text-left transition-colors duration-300 after:absolute after:inset-0 after:rounded-2xl group-hover:text-primary focus-visible:after:ring-2 focus-visible:after:ring-primary"
          @click="emit('open')"
        >
          {{ job.title }}
        </button>
      </h2>
      <p class="mt-2 text-sm font-semibold wrap-anywhere text-primary">
        {{ job.salary || 'Оплата по договорённости' }}
      </p>
    </div>
    <div class="flex flex-wrap gap-1.5">
      <UBadge
        v-if="manager && !job.visible_to_students"
        icon="i-lucide-eye-off"
        color="warning"
        variant="subtle"
        >Скрыта от студентов</UBadge
      >
      <UBadge variant="soft">{{ kindLabels[job.kind] }}</UBadge
      ><UBadge color="neutral" variant="subtle">{{ formatLabels[job.format] }}</UBadge>
    </div>
    <SkillMatch v-if="job.match" :match="job.match" compact />
    <p
      v-else-if="job.required_skills.length"
      class="line-clamp-2 text-sm font-medium wrap-anywhere text-primary"
    >
      {{ job.required_skills.join(' · ') }}
    </p>
    <p class="line-clamp-3 text-sm leading-6 wrap-anywhere text-subtle">{{ job.description }}</p>
    <div
      class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-stroke pt-3"
    >
      <UButton
        v-if="manager"
        class="relative"
        variant="soft"
        icon="i-lucide-users"
        :to="'/vacancies/' + job.id + '/applications'"
        >Отклики · {{ job.applications_count ?? 0 }}</UButton
      >
      <UBadge v-else-if="job.applied" color="success" variant="subtle" icon="i-lucide-check"
        >Отклик отправлен</UBadge
      >
      <span v-if="!manager" class="flex items-center gap-2 text-sm font-bold text-primary"
        >Подробнее
        <UIcon
          name="i-lucide-arrow-right"
          class="size-4 transition-transform duration-300 group-hover:translate-x-1"
      /></span>
      <UButton
        v-if="manager"
        class="relative"
        variant="soft"
        icon="i-lucide-sparkles"
        :to="'/vacancies/' + job.id + '/candidates'"
        >Подбор</UButton
      >
      <div v-if="manager" class="relative flex gap-1">
        <UButton
          variant="ghost"
          icon="i-lucide-pencil"
          :aria-label="'Изменить ' + job.title"
          @click="emit('edit')"
        />
        <UButton
          variant="ghost"
          color="error"
          icon="i-lucide-trash-2"
          :aria-label="'Удалить ' + job.title"
          @click="emit('remove')"
        />
      </div>
    </div>
  </article>
</template>
