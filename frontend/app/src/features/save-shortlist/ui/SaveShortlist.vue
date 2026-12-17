<script setup lang="ts">
import type { SaveShortlistEmits, SaveShortlistProps } from '../model/SaveShortlist';

import { FloatInput } from '@/shared/ui/float-input';
import { FloatSelect } from '@/shared/ui/float-select';

import { useSaveShortlist } from '../composables/useSaveShortlist';

const open = defineModel<boolean>('open', { required: true });
const props = defineProps<SaveShortlistProps>();
const emit = defineEmits<SaveShortlistEmits>();

const { company, title, target, existing, choices, busy, error, submit, options } =
  useSaveShortlist(props, open, list => emit('saved', list));
</script>
<template>
  <UModal
    v-model:open="open"
    :title="editing ? 'Изменить подборку' : 'Сохранить в подборку'"
    :description="editing ? 'Название видите только вы.' : 'Выбрано студентов: ' + ids.length"
    close-label="Закрыть"
  >
    <template #body
      ><form class="modal-form" @submit.prevent="submit">
        <div v-if="!editing && choices.length" class="tabs">
          <button type="button" class="btn" :aria-pressed="!existing" @click="existing = false">
            Новая</button
          ><button type="button" class="btn" :aria-pressed="existing" @click="existing = true">
            В существующую
          </button>
        </div>
        <template v-if="existing">
          <FloatSelect v-model="target" label="Выберите подборку" :items="options" />
          <p>Студенты, которые уже есть в подборке, не продублируются.</p></template
        >
        <template v-else>
          <FloatInput
            v-model="company"
            label="Компания"
            required
            maxlength="120"
            autocomplete="organization"
          />
          <FloatInput
            v-model="title"
            label="Название подборки"
            required
            maxlength="120"
            hint="Например, «Стажировка в команде разработки»"
          />
        </template>
        <p v-if="error" role="alert">{{ error }}</p>
        <button
          class="btn primary"
          :disabled="busy || (existing ? !target : !company.trim() || !title.trim())"
        >
          {{ busy ? 'Сохраняем…' : existing ? 'Добавить студентов' : 'Сохранить' }}
        </button>
      </form></template
    ></UModal
  >
</template>
