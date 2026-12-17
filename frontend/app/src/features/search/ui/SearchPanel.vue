<script setup lang="ts">
import type { SearchPanelEmits, SearchPanelProps } from '../model/SearchPanel';

import { FloatSelect } from '@/shared/ui/float-select';
import { SearchInput } from '@/shared/ui/search-input';

import { useSearchPanel } from '../composables/useSearchPanel';

defineEmits<SearchPanelEmits>();
const props = defineProps<SearchPanelProps>();

const { f, tags, fields, toggle, expanded, shown, hasFilters, reset } = useSearchPanel(props);
</script>
<template>
  <section class="hero catalog-hero">
    <img src="/campus.svg" class="campus" alt="" />
    <h1>Каталог студентов</h1>
    <form @submit.prevent="$emit('submit')">
      <SearchInput v-model="f.q" label="Имя, навыки, технологии или опыт работы" submit />
    </form>
    <div class="quick line">
      <strong>Навыки</strong
      ><button v-for="t in shown" :key="t" :aria-pressed="f.tags.includes(t)" @click="toggle(t)">
        {{ t }}<UIcon v-if="f.tags.includes(t)" name="i-lucide-x" />
      </button>
      <button v-if="tags.length > 6" @click="expanded = !expanded">
        {{ expanded ? 'Свернуть' : 'Все навыки' }}<UIcon name="i-lucide-chevron-down" />
      </button>
    </div>
  </section>
  <div class="filters line catalog-filters">
    <FloatSelect
      v-for="{ key, title, items } in fields"
      :key="key"
      v-model="f[key]"
      :label="title"
      clearable
      :items="items"
    />
    <FloatSelect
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
    <button v-if="hasFilters" class="btn" @click="reset">
      <UIcon name="i-lucide-rotate-ccw" />Сбросить
    </button>
  </div>
</template>
