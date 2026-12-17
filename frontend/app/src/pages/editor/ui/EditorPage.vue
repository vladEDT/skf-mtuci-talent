<script setup lang="ts">
import { FileInput } from '@/shared/ui/file-input';
import { FloatAutocomplete } from '@/shared/ui/float-autocomplete';
import { FloatInput } from '@/shared/ui/float-input';
import { FloatSelect } from '@/shared/ui/float-select';

import { useStudentEditor } from '../composables/useStudentEditor';
import { courses, fields, hasSuggestions } from '../model/fields';

const { id, back, request, values, submit, busy, error, suggestions } = useStudentEditor();
const { data: s } = await request;
</script>
<template>
  <NuxtLink class="line back" :to="back"><UIcon name="i-lucide-arrow-left" />Назад</NuxtLink>
  <form v-if="!id || s" class="panel editor" @submit.prevent="submit">
    <h1>
      {{ id ? 'Редактирование профиля' : 'Заполнение профиля' }}
    </h1>
    <h2 class="full">Студент и обучение</h2>
    <template v-for="[key, title, max] in fields" :key="key">
      <h2 v-if="key === 'skills'" class="full">Компетенции и опыт</h2>
      <FloatSelect v-if="key === 'course'" v-model="values.course" label="Курс" :items="courses" />
      <FloatAutocomplete
        v-else-if="hasSuggestions(key)"
        v-model="values[key]"
        :class="{ full: key !== 'study_group' }"
        :label="title"
        :required="['program', 'study_group', 'skills'].includes(key)"
        :multiple="['skills', 'tools', 'interests'].includes(key)"
        :maxlength="max"
        :load="suggestions(key)"
      />
      <small v-if="key === 'skills'" class="full field-note"
        >Запятая, Tab или Enter добавляют значение. Можно ввести своё.</small
      >
      <FloatInput
        v-if="['name', 'experience_months', 'experience', 'achievements'].includes(key)"
        v-model="values[key]"
        class="full"
        :name="key"
        :label="title"
        :maxlength="max"
        :rows="key === 'experience' ? 5 : key === 'achievements' ? 3 : undefined"
        :required="key === 'name'"
        :type="key === 'experience_months' ? 'number' : 'text'"
        min="0"
        max="600"
        :hint="
          key === 'experience'
            ? 'Начните с названия проекта. Между проектами оставьте пустую строку.'
            : undefined
        "
      />
    </template>
    <h2 class="full">Резюме и доступ</h2>
    <FileInput class="full" :required="!id" />
    <label class="line"
      ><input type="checkbox" name="hackathon" :checked="s?.hackathon" />Участие в хакатонах</label
    >
    <label class="line"
      ><input type="checkbox" name="contest" :checked="s?.contest" />Участие в конкурсах</label
    >
    <label class="full line"
      ><input type="checkbox" name="download_allowed" :checked="s?.download_allowed" />Разрешаю
      сотрудникам скачивать моё резюме</label
    >
    <p v-if="error" class="full danger" role="alert">{{ error }}</p>
    <div class="line full actions">
      <button class="btn primary" :disabled="busy">Сохранить</button
      ><NuxtLink class="btn white" :to="back">Отмена</NuxtLink>
    </div>
  </form>
  <p v-else>Профиль недоступен</p>
</template>
