<script setup lang="ts">
import { jobOptions } from '@/entities/student';
import { FileInput } from '@/shared/ui/file-input';
import { FloatAutocomplete } from '@/shared/ui/float-autocomplete';
import { FloatInput } from '@/shared/ui/float-input';
import { FloatSelect } from '@/shared/ui/float-select';
import { MonthPicker } from '@/shared/ui/month-picker';

import { useStudentEditor } from '../composables/useStudentEditor';
import { occupied } from '../lib/portfolio';
import { courses, groups, hasSuggestions, hints } from '../model/fields';
import { eventTypes, sections } from '../model/portfolio';
import EditorSkeleton from './EditorSkeleton.vue';

const {
  id,
  hasHeader,
  portfolio,
  add,
  remove,
  removeDiploma,
  month,
  back,
  request,
  values,
  extras,
  state,
  warnings,
  errors,
  validate,
  submit,
  busy,
  error,
  suggestions,
} = useStudentEditor();
const { data: s, status } = request;
</script>
<template>
  <UButton class="mb-5" variant="link" icon="i-lucide-arrow-left" :to="back">Назад</UButton>
  <UForm
    v-if="!id || s"
    :state="state"
    :validate="validate"
    novalidate
    class="grid min-w-0 grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(315px,29%)]"
    @submit="submit"
  >
    <div class="col-span-full">
      <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
        {{ id ? 'Редактирование профиля' : 'Заполнение профиля' }}
      </h1>
      <p class="mt-2 text-subtle">
        <span class="text-error">*</span> Обязательные поля. Пустые записи можно пропустить.
      </p>
    </div>
    <aside
      class="grid min-w-0 gap-5 sm:grid-cols-2 lg:sticky lg:top-(--panel-top) lg:col-start-2 lg:row-start-2 lg:-m-1 lg:max-h-[calc(100dvh-var(--panel-top)-1rem)] lg:grid-cols-1 lg:overflow-y-auto lg:p-1"
      :class="hasHeader ? '[--panel-top:5.75rem]' : '[--panel-top:1rem]'"
    >
      <UCard>
        <h2 class="mb-4 text-xl font-bold tracking-tight">Фотография</h2>
        <UFormField name="avatar" :error="errors.avatar">
          <UFileUpload
            v-model="extras.avatar"
            accept="image/jpeg,image/png,image/webp"
            icon="i-lucide-camera"
            :label="s?.avatar ? 'Заменить фото' : 'Добавить фото'"
            description="JPG, PNG или WebP до 2 МБ"
          >
            <template v-if="s?.avatar && !extras.avatar" #leading
              ><UAvatar :src="s.avatar" class="size-20 rounded-full"
            /></template>
          </UFileUpload>
        </UFormField>
      </UCard>
      <UCard>
        <h2 class="mb-4 text-xl font-bold tracking-tight">Поиск работы и резюме</h2>
        <UFormField
          name="job_status"
          :error="errors.job_status"
          class="mb-5"
          help="Статус виден сотрудникам в каталоге и в вашем профиле."
        >
          <FloatSelect
            v-model="values.job_status"
            label="Статус поиска работы"
            :items="jobOptions"
          />
        </UFormField>
        <UFormField name="resume" label="Резюме" :required="!s?.resume_url" :error="errors.resume">
          <FileInput
            v-model="extras.resume"
            :required="!s?.resume_url"
            :current="s?.resume_url ? s.resume_name || 'Резюме.pdf' : undefined"
          />
        </UFormField>
        <UCheckbox
          v-model="extras.download_allowed"
          class="mt-4"
          label="Разрешаю сотрудникам скачивать моё резюме"
        />
      </UCard>
    </aside>
    <div class="grid min-w-0 gap-5 lg:col-start-1 lg:row-start-2">
      <UCard
        v-for="group in groups"
        :key="group.title"
        class="overflow-visible"
        :ui="{ body: 'grid grid-cols-1 gap-4 sm:grid-cols-2' }"
      >
        <h2 class="col-span-full flex items-center gap-3 text-xl font-bold tracking-tight">
          <UIcon :name="group.icon" class="size-6 shrink-0 text-primary" />{{ group.title }}
        </h2>
        <template v-for="[key, title, max] in group.fields" :key="key"
          ><UFormField
            :name="key"
            :error="(hasSuggestions(key) && warnings[key]) || errors[key]"
            :help="hints[key]"
            :class="{ 'col-span-full': key !== 'study_group' && key !== 'course' }"
          >
            <FloatSelect
              v-if="key === 'course'"
              v-model="values.course"
              label="Курс"
              required
              :items="courses"
            />
            <FloatAutocomplete
              v-else-if="hasSuggestions(key)"
              v-model="values[key]"
              :label="title"
              :required="['program', 'study_group', 'skills'].includes(key)"
              :multiple="['skills', 'tools', 'interests'].includes(key)"
              :maxlength="max"
              :load="suggestions(key)"
              @warning="warnings[key] = $event"
            />
            <FloatInput
              v-else
              v-model="values[key]"
              :label="title"
              :maxlength="max"
              :required="key === 'name'"
            /> </UFormField
        ></template>
      </UCard>
      <UCard v-for="section in sections" :key="section.key">
        <h2 class="mb-5 flex items-center gap-3 text-xl font-bold tracking-tight">
          <UIcon :name="section.icon" class="size-6 shrink-0 text-primary" />{{ section.title }}
        </h2>
        <UAlert
          v-if="errors[section.key]"
          class="mb-3"
          color="error"
          variant="soft"
          :title="errors[section.key]"
        />
        <fieldset
          v-for="(row, i) in portfolio[section.key]"
          :key="row.id"
          class="mb-4 grid min-w-0 grid-cols-1 gap-3 rounded-2xl bg-canvas/75 p-3 sm:grid-cols-2 sm:p-5"
        >
          <div class="col-span-full flex items-center justify-between">
            <UBadge variant="soft"
              >{{
                section.key === 'jobs'
                  ? 'Место работы'
                  : section.key === 'projects'
                    ? 'Проект'
                    : 'Мероприятие'
              }}
              {{ i + 1 }}</UBadge
            >
            <UButton
              variant="ghost"
              icon="i-lucide-trash-2"
              :aria-label="'Удалить запись ' + (i + 1)"
              class="text-subtle hover:bg-rose-50 hover:text-error"
              @click="remove(section, i)"
            />
          </div>
          <UFormField
            v-for="field in section.fields"
            :key="field.key"
            :name="section.key + '.' + i + '.' + field.key"
            :class="{ 'sm:col-span-2': field.rows }"
            :help="
              field.key === 'end' ? 'Оставьте пустым, если работаете здесь сейчас.' : undefined
            "
          >
            <FloatSelect
              v-if="field.key === 'type'"
              v-model="row.values[field.key]!"
              :label="field.label"
              :items="eventTypes"
              clearable
              :required="occupied(row)"
            />
            <MonthPicker
              v-else-if="field.month"
              v-model="row.values[field.key]"
              :label="field.label"
              :required="field.required && occupied(row)"
              :min="field.key === 'end' ? row.values.start : undefined"
              :max="month"
            />
            <FloatInput
              v-else
              v-model="row.values[field.key]"
              :label="field.label"
              :required="field.required && occupied(row)"
              :type="field.key === 'url' ? 'url' : undefined"
              :maxlength="field.max"
              :rows="field.rows"
            />
          </UFormField>
          <UFormField
            v-if="section.key === 'events'"
            :name="'events.' + i + '.diploma'"
            class="col-span-full"
          >
            <div
              v-if="row.values.diploma && !row.diploma"
              class="mb-2 flex items-center justify-between gap-2 text-sm font-semibold text-primary"
            >
              <span class="flex items-center gap-2"
                ><UIcon name="i-lucide-file-check-2" class="size-5 shrink-0" />Диплом
                прикреплён</span
              >
              <UButton
                variant="ghost"
                color="error"
                icon="i-lucide-trash-2"
                aria-label="Убрать диплом"
                @click="removeDiploma(row)"
              />
            </div>
            <UFileUpload
              v-model="row.diploma"
              accept=".pdf,.jpg,.jpeg,.png,.webp"
              icon="i-lucide-paperclip"
              :label="row.values.diploma ? 'Заменить диплом' : 'Прикрепить диплом'"
              description="PDF, JPG, PNG или WebP до 5 МБ"
              :ui="{ base: 'bg-white p-3 sm:p-4', icon: 'size-6 text-primary' }"
            />
          </UFormField>
        </fieldset>
        <UButton variant="soft" size="lg" icon="i-lucide-plus" @click="add(section)">{{
          section.add
        }}</UButton>
        <UFormField
          v-if="section.key === 'events'"
          name="achievements"
          class="mt-5"
          :error="errors.achievements"
          ><FloatInput
            v-model="values.achievements"
            label="Другие достижения"
            :rows="3"
            :maxlength="3000"
        /></UFormField>
      </UCard>
      <UAlert v-if="error" color="error" variant="soft" :title="error" />
      <div class="flex flex-wrap gap-3">
        <UButton type="submit" size="lg" :loading="busy">Сохранить</UButton
        ><UButton :to="back" size="lg" variant="outline">Отмена</UButton>
      </div>
    </div>
  </UForm>
  <EditorSkeleton v-else-if="status === 'pending'" />
  <UEmpty v-else title="Профиль недоступен" icon="i-lucide-user-x" />
</template>
