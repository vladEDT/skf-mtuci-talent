<script setup lang="ts">
import type { MonthPickerProps } from './types';

import { useMonthPicker } from '@/shared/composables/useMonthPicker';
import { FloatLabel } from '@/shared/ui/float-label';

const props = defineProps<MonthPickerProps>();
const model = defineModel<string>({ default: '' });
const {
  ariaAttrs,
  color,
  disabled,
  highlight,
  id,
  open,
  year,
  years,
  date,
  choices,
  select,
  first,
  last,
} = useMonthPicker(props, model);
</script>
<template>
  <div class="relative min-w-0">
    <UInputDate
      :model-value="date"
      :color="color"
      :highlight="highlight"
      readonly
      inert
      aria-hidden="true"
      trailing-icon="i-lucide-calendar-days"
      :ui="{
        segment: date ? 'data-[segment=day]:hidden [&[data-segment=day]+*]:hidden' : 'opacity-0',
        trailingIcon: 'text-primary',
      }"
    >
      <FloatLabel :required="required" :raised="!!date || open">{{ label }}</FloatLabel>
    </UInputDate>
    <UPopover
      v-model:open="open"
      :content="{ align: 'start', sideOffset: 6 }"
      :ui="{ content: 'rounded-2xl bg-white shadow-xl ring-stroke' }"
    >
      <UButton
        :id="id"
        v-bind="ariaAttrs"
        :disabled="disabled"
        type="button"
        variant="ghost"
        class="absolute inset-0 w-full bg-transparent hover:bg-primary/5 focus-visible:ring-2 focus-visible:ring-primary aria-expanded:ring-2 aria-expanded:ring-primary"
        :aria-label="label + (model ? ' · ' + model : '')"
        :aria-required="required"
      />
      <template #content>
        <div class="w-72 max-w-[90vw] p-3">
          <div class="mb-3 flex items-center justify-between gap-2">
            <UButton
              variant="ghost"
              icon="i-lucide-chevron-left"
              aria-label="Предыдущий год"
              :disabled="year <= first"
              @click="year--"
            />
            <USelect
              v-model="year"
              :items="years"
              aria-label="Год"
              class="w-28 rounded-lg font-bold"
            />
            <UButton
              variant="ghost"
              icon="i-lucide-chevron-right"
              aria-label="Следующий год"
              :disabled="year >= last"
              @click="year++"
            />
          </div>
          <div class="grid grid-cols-3 gap-1">
            <UButton
              v-for="item in choices"
              :key="item.value"
              :variant="model === item.value ? 'solid' : 'ghost'"
              :aria-pressed="model === item.value"
              :disabled="item.disabled"
              class="min-h-10"
              @click="select(item.value)"
              >{{ item.label }}</UButton
            >
          </div>
          <div class="mt-2 flex justify-between border-t border-stroke pt-2">
            <UButton variant="ghost" :disabled="!model" @click="select('')">Очистить</UButton>
            <UButton variant="soft" @click="select(max)">Текущий месяц</UButton>
          </div>
        </div>
      </template>
    </UPopover>
  </div>
</template>
