<script setup lang="ts">
import type { SaveShortlistEmits, SaveShortlistProps } from '../model/SaveShortlist';

import { FloatInput } from '@/shared/ui/float-input';
import { FloatSelect } from '@/shared/ui/float-select';
import { SkeletonRegion } from '@/shared/ui/skeleton';

import { useSaveShortlist } from '../composables/useSaveShortlist';

const open = defineModel<boolean>('open', { required: true });
const props = defineProps<SaveShortlistProps>();
const emit = defineEmits<SaveShortlistEmits>();

const {
  state,
  schema,
  errors,
  company,
  title,
  target,
  existing,
  loadingChoices,
  choices,
  busy,
  error,
  submit,
  options,
} = useSaveShortlist(props, open, list => emit('saved', list));
</script>
<template>
  <UModal
    v-model:open="open"
    :title="editing ? 'Изменить подборку' : 'Сохранить в подборку'"
    :description="editing ? 'Название видите только вы.' : 'Выбрано студентов: ' + ids.length"
    close-label="Закрыть"
  >
    <template #body>
      <SkeletonRegion v-if="loadingChoices" label="Загружаем подборки…" class="grid gap-4">
        <div class="flex gap-2">
          <USkeleton v-for="i in 2" :key="i" class="h-10 flex-1 rounded-xl" />
        </div>
        <USkeleton class="h-14 rounded-xl" /><USkeleton class="h-14 rounded-xl" /><USkeleton
          class="h-11 rounded-xl bg-lilac"
      /></SkeletonRegion>
      <UForm
        v-else
        :key="String(existing)"
        :state="state"
        :schema="schema"
        novalidate
        class="grid gap-4"
        @submit="submit"
      >
        <div
          v-if="!editing && choices.length"
          class="grid grid-cols-2 gap-1 rounded-xl bg-violet-50 p-1"
        >
          <UButton
            type="button"
            variant="ghost"
            class="aria-pressed:bg-white"
            :aria-pressed="!existing"
            @click="existing = false"
            >Новая</UButton
          >
          <UButton
            type="button"
            variant="ghost"
            class="aria-pressed:bg-white"
            :aria-pressed="existing"
            @click="existing = true"
            >В существующую</UButton
          >
        </div>
        <UFormField
          v-if="existing"
          name="target"
          :error="errors.target"
          help="Студенты, которые уже есть в подборке, не продублируются."
        >
          <FloatSelect v-model="target" label="Выберите подборку" :items="options" />
        </UFormField>
        <template v-else>
          <UFormField name="company" :error="errors.company">
            <FloatInput
              v-model="company"
              label="Компания"
              required
              maxlength="120"
              autocomplete="organization"
            />
          </UFormField>
          <UFormField
            name="title"
            :error="errors.title"
            help="Например, «Стажировка в команде разработки»"
          >
            <FloatInput v-model="title" label="Название подборки" required maxlength="120" />
          </UFormField>
        </template>
        <UAlert v-if="error" color="error" variant="soft" :title="error" />
        <UButton type="submit" size="lg" :loading="busy">{{
          existing ? 'Добавить студентов' : 'Сохранить'
        }}</UButton>
      </UForm>
    </template>
  </UModal>
</template>
