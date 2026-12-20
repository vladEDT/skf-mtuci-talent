<script setup lang="ts">
import { jobLabels, skillCoverage, SkillList } from '@/entities/student';
import { ExportStudents } from '@/features/export-students';
import { SaveShortlist } from '@/features/save-shortlist';
import { SearchPanel } from '@/features/search';
import { inverseButton } from '@/shared/config/components-configs';

import { useCatalogSearch } from '../composables/useCatalogSearch';
import { useCatalogSelection } from '../composables/useCatalogSelection';
import { initials } from '../lib/initials';
import CatalogSkeleton from './CatalogSkeleton.vue';

const { store, onlySelected, saving, pick, reset, saved, selectAll, preset } =
  useCatalogSelection();

const { facets, visible, visibleIds, loading, failed, search } = useCatalogSearch(onlySelected);
</script>
<template>
  <UButton
    v-if="preset"
    class="mb-5"
    variant="link"
    icon="i-lucide-arrow-left"
    :to="'/shortlists?list=' + preset"
    >Вернуться к подборке</UButton
  >
  <SearchPanel :loading="loading" :facets="facets" @submit="search" />
  <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h2 class="flex items-center gap-2 text-xl font-bold tracking-tight">
      Студенты <USkeleton v-if="loading" aria-hidden="true" class="h-5 w-8 rounded-full" /><UBadge
        v-else
        variant="soft"
        class="rounded-full"
        >{{ visible.length }}</UBadge
      >
    </h2>
    <div
      class="flex items-center gap-2 max-sm:w-full max-sm:gap-1.5 [&>button]:min-h-10 max-sm:[&>button]:grow max-sm:[&>button]:gap-1 max-sm:[&>button]:px-1 max-sm:[&>button]:text-[11px]"
    >
      <UButton
        variant="soft"
        icon="i-lucide-list-checks"
        :disabled="loading || failed || !visible.length"
        @click="selectAll(visibleIds)"
        >Выбрать всех</UButton
      >
      <ExportStudents :ids="visibleIds" :disabled="loading || failed" />
      <UButton
        :variant="onlySelected ? 'solid' : 'outline'"
        icon="i-lucide-bookmark"
        :disabled="!store.selected.length"
        aria-label="Показывать только отмеченных студентов"
        :aria-pressed="onlySelected"
        @click="onlySelected = !onlySelected"
        ><span class="hidden sm:inline">Выбрано</span> ({{ store.selected.length }})</UButton
      >
    </div>
  </div>
  <UEmpty v-if="failed" title="Не удалось загрузить каталог" icon="i-lucide-cloud-off"
    ><UButton @click="search">Повторить</UButton></UEmpty
  >
  <CatalogSkeleton v-else-if="loading" />
  <UEmpty
    v-else-if="!visible.length"
    icon="i-lucide-search-x"
    :title="onlySelected ? 'Среди отмеченных нет совпадений' : 'Никого не нашли'"
    :description="
      onlySelected
        ? 'Сбросьте фильтры или отключите показ выбранных.'
        : 'Попробуйте убрать один из навыков или изменить запрос.'
    "
  />
  <div v-else class="grid grid-cols-1 gap-4 min-[721px]:grid-cols-2 min-[1121px]:grid-cols-3">
    <UCard
      v-for="(s, i) in visible"
      :key="s.id"
      as="article"
      class="group relative transition-[box-shadow,translate] duration-200 hover:shadow-lg hover:shadow-primary/10 hover:ring-primary/35 motion-safe:hover:-translate-y-0.5 has-[[aria-pressed=true]]:ring-2 has-[[aria-pressed=true]]:ring-primary/50"
      :ui="{ body: 'flex h-full flex-col sm:px-5 sm:pt-5 sm:pb-4' }"
    >
      <div class="flex items-start gap-3">
        <UAvatar
          aria-hidden="true"
          size="2xl"
          class="hidden sm:inline-flex"
          :color="(['primary', 'success', 'warning', 'info'] as const)[i % 4]"
          :src="s.avatar || undefined"
          :text="initials(s.name)"
        />
        <div class="min-w-0">
          <h3 class="text-[15px] leading-snug font-bold tracking-tight sm:text-[17px]">
            <NuxtLink
              class="after:absolute after:inset-0 focus-visible:underline"
              :to="'/students/' + s.id"
              >{{ s.name }}</NuxtLink
            >
          </h3>
          <p class="mt-1 text-xs/5 text-subtle">
            {{ s.program }} · {{ s.course }} курс · {{ s.study_group }}
          </p>
          <UBadge
            v-if="s.job_status"
            class="mt-2 max-w-full whitespace-normal"
            variant="soft"
            :color="s.job_status === 'closed' ? 'neutral' : 'primary'"
            >{{ jobLabels[s.job_status] }}</UBadge
          >
        </div>
        <UButton
          variant="ghost"
          class="relative ml-auto size-10 shrink-0 text-subtle aria-pressed:bg-lilac aria-pressed:text-primary"
          icon="i-lucide-bookmark"
          :aria-pressed="store.selected.includes(s.id)"
          :aria-label="'В подборку — ' + s.name"
          @click="pick(s.id)"
        />
      </div>
      <p v-if="store.filters.tags.length" class="mt-3 text-xs font-bold text-primary">
        Совпадение навыков ·
        {{ skillCoverage(store.filters.tags, [...s.skills, ...s.tools]).percent }}%
      </p>
      <SkillList
        class="mt-4 mb-3"
        :items="[...s.skills, ...s.tools]"
        :highlight="store.filters.tags.length ? store.filters.tags : s.skills"
      />
      <div
        class="mb-4 flex flex-wrap gap-3 text-xs font-medium text-subtle empty:hidden [&>span]:inline-flex [&>span]:items-center [&>span]:gap-1"
      >
        <span v-if="s.experience_months != null"
          ><UIcon class="shrink-0 size-4 text-primary/70" name="i-lucide-briefcase-business" />{{
            s.experience_months
          }}
          мес.</span
        >
        <span v-if="s.hackathon"
          ><UIcon class="shrink-0 size-4 text-primary/70" name="i-lucide-code-xml" />Хакатон</span
        >
        <span v-if="s.contest"
          ><UIcon class="shrink-0 size-4 text-primary/70" name="i-lucide-trophy" />Конкурс</span
        >
      </div>
      <div
        class="mt-auto flex flex-wrap items-center justify-between gap-2 border-t border-stroke pt-3 text-[11px] text-subtle sm:text-xs"
      >
        <span class="flex items-center gap-1"
          ><UIcon class="shrink-0 size-4" name="i-lucide-file-text" />{{
            s.resume_url ? 'Резюме PDF' : 'Без резюме'
          }}</span
        >
        <span class="flex items-center gap-1 font-semibold text-primary"
          >Открыть профиль
          <UIcon
            class="shrink-0 size-4 motion-safe:transition-transform motion-safe:group-hover:translate-x-0.5"
            name="i-lucide-arrow-up-right"
        /></span>
      </div>
    </UCard>
  </div>
  <div
    v-if="store.selected.length"
    class="sticky bottom-2 z-10 mt-5 flex flex-wrap items-center justify-between gap-1 rounded-2xl bg-primary p-2 text-xs text-white shadow-xl sm:bottom-4 sm:p-4 sm:text-sm"
  >
    <strong aria-live="polite">Выбрано: {{ store.selected.length }}</strong>
    <div class="flex items-center gap-1 sm:gap-2">
      <UButton
        v-bind="inverseButton"
        icon="i-lucide-x"
        class="min-h-10"
        aria-label="Снять выбор"
        @click="reset"
        ><span class="max-sm:sr-only">Снять выбор</span></UButton
      >
      <UButton
        variant="outline"
        icon="i-lucide-folder-plus"
        class="min-h-10 max-sm:px-2 max-sm:text-xs"
        @click="saving = true"
        ><span>Сохранить<span class="hidden sm:inline"> в подборку</span></span></UButton
      >
    </div>
  </div>
  <SaveShortlist v-model:open="saving" :ids="store.selected" :preset="preset" @saved="saved" />
</template>
