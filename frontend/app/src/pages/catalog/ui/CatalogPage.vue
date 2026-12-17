<script setup lang="ts">
import { SkillList } from '@/entities/student';
import { ExportStudents } from '@/features/export-students';
import { SaveShortlist } from '@/features/save-shortlist';
import { SearchPanel } from '@/features/search';

import { useCatalogSearch } from '../composables/useCatalogSearch';
import { useCatalogSelection } from '../composables/useCatalogSelection';
import { initials } from '../lib/initials';

const { store, onlySelected, saving, pick, reset, saved, selectAll, preset } =
  useCatalogSelection();

const { facets, visible, visibleIds, loading, failed, search } = useCatalogSearch(onlySelected);
</script>
<template>
  <NuxtLink v-if="preset" class="back line" :to="'/shortlists?list=' + preset"
    ><UIcon name="i-lucide-arrow-left" />Вернуться к подборке</NuxtLink
  >
  <SearchPanel :facets="facets" @submit="search" />
  <div class="line between results">
    <h2>
      Студенты <small>{{ visible.length }}</small>
    </h2>
    <div class="line toolbar">
      <button
        class="btn muted"
        :disabled="loading || failed || !visible.length"
        @click="selectAll(visibleIds)"
      >
        <UIcon name="i-lucide-list-checks" />Выбрать всех
      </button>
      <ExportStudents :ids="visibleIds" :disabled="loading || failed" />
      <button
        :class="['btn', onlySelected ? 'primary' : 'white']"
        :disabled="!store.selected.length"
        aria-label="Показывать только отмеченных студентов"
        :aria-pressed="onlySelected"
        @click="onlySelected = !onlySelected"
      >
        <UIcon name="i-lucide-bookmark" /><span class="wide-action">Выбрано</span> ({{
          store.selected.length
        }})
      </button>
    </div>
  </div>
  <p v-if="failed" class="panel">
    Не удалось загрузить каталог. <button @click="search">Повторить</button>
  </p>
  <p v-else-if="loading" role="status">Ищем студентов…</p>
  <p v-else-if="!visible.length" class="panel">
    {{
      onlySelected
        ? 'Среди отмеченных нет совпадений. Сбросьте фильтры или отключите показ выбранных.'
        : 'Никого не нашли. Попробуйте убрать один из навыков или изменить запрос.'
    }}
  </p>
  <div v-else class="cards">
    <article v-for="s in visible" :key="s.id" class="panel card">
      <div class="line">
        <div class="avatar">
          {{ initials(s.name) }}
        </div>
        <div>
          <h3>
            <NuxtLink :to="'/students/' + s.id">{{ s.name }}</NuxtLink>
          </h3>
          <p>{{ s.program }} · {{ s.course }} курс · {{ s.study_group }}</p>
        </div>
        <button
          class="mark"
          :class="{ active: store.selected.includes(s.id) }"
          :aria-pressed="store.selected.includes(s.id)"
          :aria-label="'В подборку — ' + s.name"
          @click="pick(s.id)"
        >
          <UIcon name="i-lucide-bookmark" />
        </button>
      </div>
      <SkillList
        :items="[...s.skills, ...s.tools]"
        :highlight="store.filters.tags.length ? store.filters.tags : s.skills"
      />
      <div class="traits line">
        <span v-if="s.experience_months != null"
          ><UIcon name="i-lucide-briefcase-business" />{{ s.experience_months }} мес.</span
        ><span v-if="s.hackathon"><UIcon name="i-lucide-code-xml" />Хакатон</span
        ><span v-if="s.contest"><UIcon name="i-lucide-trophy" />Конкурс</span>
      </div>
      <div class="line between foot">
        <span class="line"
          ><UIcon name="i-lucide-file-text" />{{ s.resume_url ? 'Резюме PDF' : 'Без резюме' }}</span
        ><span class="line">Открыть профиль <UIcon name="i-lucide-arrow-up-right" /></span>
      </div>
    </article>
  </div>
  <div v-if="store.selected.length" class="line between selection-bar">
    <strong aria-live="polite">Выбрано: {{ store.selected.length }}</strong>
    <div class="line">
      <button class="btn" aria-label="Снять выбор" @click="reset">
        <UIcon name="i-lucide-x" /><span class="wide-action">Снять выбор</span>
      </button>
      <button class="btn white" @click="saving = true">
        <UIcon name="i-lucide-folder-plus" />Сохранить<span class="wide-action"> в подборку</span>
      </button>
    </div>
  </div>
  <SaveShortlist v-model:open="saving" :ids="store.selected" :preset="preset" @saved="saved" />
</template>
