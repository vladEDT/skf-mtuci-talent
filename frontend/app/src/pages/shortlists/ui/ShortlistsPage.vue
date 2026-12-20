<script setup lang="ts">
import { SkillList } from '@/entities/student';
import { ExportStudents } from '@/features/export-students';
import { SaveShortlist } from '@/features/save-shortlist';
import { ConfirmDialog } from '@/shared/ui/confirm-dialog';
import { PageHero } from '@/shared/ui/page-hero';
import { SearchInput } from '@/shared/ui/search-input';

import { useShortlistRemoval } from '../composables/useShortlistRemoval';
import { useShortlists } from '../composables/useShortlists';
import ShareButton from './ShareButton.vue';
import ShortlistsSkeleton from './ShortlistsSkeleton.vue';

const { q, editing, filtered, active, choose, saved, request, activeIds } = useShortlists();

const { modal, busy, pending, confirmRemove, remove } = useShortlistRemoval(request.refresh);
const { data, status, refresh } = request;
</script>
<template>
  <PageHero>
    <h1 class="text-2xl font-bold tracking-tight sm:text-[32px]/tight">Мои подборки</h1>
    <SearchInput
      v-model="q"
      label="Компания или название подборки"
      compact-label="Компания или подборка"
    />
  </PageHero>
  <UEmpty v-if="status === 'error'" title="Не удалось загрузить подборки" icon="i-lucide-cloud-off"
    ><UButton variant="soft" @click="refresh()">Повторить</UButton></UEmpty
  >
  <ShortlistsSkeleton v-else-if="status === 'pending'" />
  <UEmpty
    v-else-if="!data?.length && !q"
    icon="i-lucide-folder-plus"
    title="Соберите первую подборку"
    description="Отметьте студентов закладкой в каталоге и нажмите «Сохранить». Укажите компанию и название вакансии."
    ><UButton to="/" trailing-icon="i-lucide-arrow-right">К каталогу</UButton></UEmpty
  >
  <UEmpty v-else-if="!active" title="Ничего не найдено" icon="i-lucide-search-x"
    ><UButton variant="soft" @click="q = ''">Сбросить поиск</UButton></UEmpty
  >
  <div
    v-else
    class="mt-6 grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(265px,32%)_minmax(0,1fr)]"
  >
    <div
      role="group"
      class="grid max-h-56 gap-2 overflow-auto p-1 lg:max-h-[70vh]"
      aria-label="Подборки"
    >
      <UButton
        v-for="list in filtered"
        :key="list.id"
        variant="outline"
        class="justify-start gap-3 p-4 text-left whitespace-normal wrap-anywhere aria-pressed:bg-lilac aria-pressed:ring-primary/50"
        icon="i-lucide-building-2"
        :aria-pressed="active.id === list.id"
        @click="choose(list.id)"
      >
        <span class="min-w-0"
          >{{ list.company
          }}<small class="mt-1 block text-xs font-medium text-subtle">{{ list.title }}</small></span
        ><UBadge variant="soft" class="ml-auto shrink-0 bg-white">{{
          list.students.length
        }}</UBadge>
      </UButton>
    </div>
    <UCard as="section">
      <div class="flex items-start justify-between gap-2">
        <div class="min-w-0">
          <small class="text-xs text-subtle">{{ active.company }}</small>
          <h2 class="mt-1 text-xl font-bold tracking-tight sm:text-2xl">{{ active.title }}</h2>
        </div>
        <div class="flex gap-2">
          <UButton
            variant="soft"
            aria-label="Переименовать подборку"
            title="Переименовать"
            icon="i-lucide-pencil"
            @click="editing = true"
          />
          <UButton
            variant="outline"
            aria-label="Удалить подборку"
            title="Удалить"
            icon="i-lucide-trash-2"
            :disabled="busy"
            @click="confirmRemove(active)"
          />
        </div>
      </div>
      <div class="my-4 flex flex-wrap gap-2">
        <UButton :to="'/?list=' + active.id" icon="i-lucide-user-plus" class="min-h-10"
          >Добавить студентов</UButton
        >
        <ShareButton :id="active.id" />
        <ExportStudents :ids="activeIds" :title="active.company + ' — ' + active.title" />
      </div>
      <p v-if="!active.students.length" class="text-subtle">
        Нет активных анкет. Добавьте студентов из каталога.
      </p>
      <article
        v-for="s in active.students"
        :key="s.id"
        class="flex items-center justify-between gap-3 border-t border-stroke py-4 last:pb-0"
      >
        <div class="min-w-0">
          <ULink
            :to="'/students/' + s.id + '?list=' + active.id"
            class="font-bold text-ink hover:text-primary"
            >{{ s.name }} ↗</ULink
          >
          <p class="my-2 text-[13px] text-subtle">{{ s.study_group }} · {{ s.program }}</p>
          <SkillList :items="s.skills" :highlight="[]" />
        </div>
        <UButton
          variant="outline"
          icon="i-lucide-user-minus"
          :aria-label="'Убрать из подборки — ' + s.name"
          :disabled="busy"
          title="Убрать из подборки"
          @click="confirmRemove(active, s)"
        />
      </article>
    </UCard>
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
