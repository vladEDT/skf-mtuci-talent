<script setup lang="ts">
import type { SearchPanelEmits, SearchPanelProps } from '../model/SearchPanel';

import { jobOptions } from '@/entities/student';
import { inverseButton } from '@/shared/config/components-configs';
import { FloatMultiSelect, FloatSelect } from '@/shared/ui/float-select';
import { PageHero } from '@/shared/ui/page-hero';
import { SearchInput } from '@/shared/ui/search-input';

import { useSearchPanel } from '../composables/useSearchPanel';

defineEmits<SearchPanelEmits>();
const props = defineProps<SearchPanelProps>();

const { f, tags, fields, toggle, expanded, shown, hasFilters, reset } = useSearchPanel(props);
</script>
<template>
  <PageHero class="min-[51.3125rem]:pr-[26%] min-[68.8125rem]:pr-[29%]">
    <template #art
      ><img
        src="/campus.svg"
        class="absolute right-[-4%] bottom-0 -z-10 hidden h-full max-h-75 w-[38%] object-contain object-right-bottom [mask-image:linear-gradient(90deg,transparent,black_25%)] sm:block sm:max-[51.3125rem]:w-52 sm:max-[51.3125rem]:opacity-35"
        alt=""
    /></template>
    <h1 class="text-2xl font-bold tracking-tight sm:text-[32px]/tight">Каталог студентов</h1>
    <UForm :state="f" @submit="$emit('submit')">
      <SearchInput
        v-model="f.q"
        label="Имя, навыки, технологии или опыт работы"
        compact-label="Имя, навык или опыт"
        submit
      />
    </UForm>
    <div class="mt-4 flex flex-wrap items-center gap-1.5 text-xs sm:gap-2">
      <strong class="mr-1">Навыки</strong>
      <template v-if="loading && !tags.length">
        <USkeleton
          v-for="i in 6"
          :key="i"
          aria-hidden="true"
          class="h-8 rounded-lg bg-white/20 motion-reduce:animate-none max-sm:h-10"
          :class="i % 3 === 0 ? 'w-24' : i % 2 ? 'w-14' : 'w-16'"
        />
      </template>
      <UButton
        v-for="t in shown"
        :key="t"
        v-bind="inverseButton"
        size="sm"
        class="min-h-8 max-w-full rounded-lg bg-white/10 px-2.5 text-xs whitespace-normal wrap-anywhere ring-1 ring-white/25 aria-pressed:bg-white aria-pressed:text-primary aria-pressed:hover:bg-lilac aria-pressed:hover:text-primary"
        :aria-pressed="f.tags.includes(t)"
        :trailing-icon="f.tags.includes(t) ? 'i-lucide-x' : undefined"
        @click="toggle(t)"
        >{{ t }}</UButton
      >
      <UButton
        v-if="tags.length > 6"
        v-bind="inverseButton"
        size="sm"
        class="min-h-8 rounded-lg bg-white/10 px-2.5 text-xs ring-1 ring-white/25"
        :aria-expanded="expanded"
        :trailing-icon="expanded ? 'i-lucide-chevron-up' : 'i-lucide-chevron-down'"
        @click="expanded = !expanded"
        >{{ expanded ? 'Свернуть' : 'Все навыки' }}</UButton
      >
    </div>
  </PageHero>
  <div
    class="mt-4 mb-6 grid grid-cols-2 gap-2 sm:grid-cols-3 min-[78rem]:grid-cols-[0.8fr_1fr_1.5fr_1.55fr_1fr_1fr_auto]"
  >
    <FloatMultiSelect
      v-for="{ key, title, items } in fields"
      :key="key"
      v-model="f[key]"
      :class="{ 'max-sm:col-span-full': key === 'program' }"
      :label="title"
      clearable
      :items="items"
    />
    <FloatMultiSelect
      v-model="f.job_status"
      class="max-sm:col-span-full"
      label="Поиск работы"
      clearable
      :items="jobOptions"
    />
    <FloatMultiSelect
      v-model="f.activity"
      label="Участие"
      clearable
      :items="[
        { label: 'Хакатоны', value: 'hackathon' },
        { label: 'Конкурсы', value: 'contest' },
      ]"
    />
    <FloatSelect
      v-model="f.sort"
      label="Опыт"
      clearable
      :items="[
        { label: 'Сначала больше', value: 'experience_desc' },
        { label: 'Сначала меньше', value: 'experience_asc' },
      ]"
    />
    <UButton v-if="hasFilters" variant="ghost" class="max-sm:col-span-full" @click="reset">
      <UIcon class="size-4 shrink-0" name="i-lucide-rotate-ccw" />Сбросить
    </UButton>
  </div>
</template>
