<script setup lang="ts">
import { ExportStudents } from '@/features/export-students';
import { SaveShortlist } from '@/features/save-shortlist';
import { ConfirmDialog } from '@/shared/ui/confirm-dialog';
import { SearchInput } from '@/shared/ui/search-input';

import { useShortlistRemoval } from '../composables/useShortlistRemoval';
import { useShortlists } from '../composables/useShortlists';

const { q, editing, filtered, active, choose, saved, request, activeIds } = useShortlists();

const { modal, busy, pending, confirmRemove, remove } = useShortlistRemoval(request.refresh);
const { data, status, refresh } = await request;
</script>
<template>
  <section class="hero library-hero">
    <h1>Мои подборки</h1>
    <SearchInput v-model="q" label="Компания или название подборки" />
  </section>
  <section v-if="status === 'error'" class="panel welcome">
    <h2>Не удалось загрузить подборки</h2>
    <button class="btn muted" @click="refresh()">Повторить</button>
  </section>
  <section v-else-if="!data?.length && !q" class="panel welcome">
    <UIcon name="i-lucide-folder-plus" />
    <h2>Соберите первую подборку</h2>
    <p>
      Отметьте студентов закладкой в каталоге и нажмите «Сохранить». Укажите компанию и название
      вакансии.
    </p>
    <NuxtLink class="btn primary" to="/">К каталогу <UIcon name="i-lucide-arrow-right" /></NuxtLink>
  </section>
  <section v-else-if="!active" class="panel welcome">
    <h2>Ничего не найдено</h2>
    <button class="btn muted" @click="q = ''">Сбросить поиск</button>
  </section>
  <div v-else class="library">
    <div class="groups" aria-label="Подборки">
      <button
        v-for="list in filtered"
        :key="list.id"
        :aria-pressed="active.id === list.id"
        @click="choose(list.id)"
      >
        <UIcon name="i-lucide-building-2" /><span
          ><strong>{{ list.company }}</strong
          ><small>{{ list.title }}</small></span
        ><span>{{ list.students.length }}</span>
      </button>
    </div>
    <section class="panel">
      <div class="line between">
        <div>
          <small>{{ active.company }}</small>
          <h2>{{ active.title }}</h2>
        </div>
        <div class="line">
          <button
            class="btn muted"
            aria-label="Переименовать подборку"
            title="Переименовать"
            @click="editing = true"
          >
            <UIcon name="i-lucide-pencil" />
          </button>
          <button
            class="btn white"
            aria-label="Удалить подборку"
            title="Удалить"
            :disabled="busy"
            @click="confirmRemove(active)"
          >
            <UIcon name="i-lucide-trash-2" />
          </button>
        </div>
      </div>
      <div class="line toolbar">
        <NuxtLink :to="'/?list=' + active.id" class="btn primary"
          ><UIcon name="i-lucide-user-plus" />Добавить студентов</NuxtLink
        >
        <ExportStudents :ids="activeIds" :title="active.company + ' — ' + active.title" />
      </div>
      <p v-if="!active.students.length">Нет активных анкет. Добавьте студентов из каталога.</p>
      <article v-for="s in active.students" :key="s.id" class="line list-row between">
        <div>
          <NuxtLink :to="'/students/' + s.id + '?list=' + active.id"
            ><strong>{{ s.name }}</strong> ↗</NuxtLink
          >
          <p>{{ s.study_group }} · {{ s.program }}</p>
          <div class="tags">
            <span v-for="skill in s.skills" :key="skill">{{ skill }}</span>
          </div>
        </div>
        <button
          class="btn white"
          :aria-label="'Убрать из подборки — ' + s.name"
          :disabled="busy"
          title="Убрать из подборки"
          @click="confirmRemove(active, s)"
        >
          <UIcon name="i-lucide-user-minus" />
        </button>
      </article>
    </section>
    <SaveShortlist v-model:open="editing" :editing="active" :ids="[]" @saved="saved" />
    <ConfirmDialog
      v-model:open="modal"
      :title="pending?.student ? 'Убрать студента из подборки?' : 'Удалить подборку?'"
      :description="
        (pending?.student?.name || pending?.list.title) + ' · Анкеты в каталоге сохранятся.'
      "
      :confirm="pending?.student ? 'Убрать' : 'Удалить'"
      @confirm="remove"
    />
  </div>
</template>
