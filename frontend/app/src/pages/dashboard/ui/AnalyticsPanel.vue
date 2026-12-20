<script setup lang="ts">
import type { Metric } from '@/entities/student';
import type { AnalyticsEvents, AnalyticsProps } from '../model/dashboard';

import { dayLabel, difference } from '../lib/plot';
import { metrics, periods } from '../model/dashboard';
import ActivityPlot from './ActivityPlot.vue';

const props = defineProps<AnalyticsProps>();
const emit = defineEmits<AnalyticsEvents>();
const selected = ref<Metric>('profile');
const range = computed(
  () => dayLabel(props.report.series[0]!.date) + ' — ' + dayLabel(props.report.series.at(-1)!.date)
);
const percent = computed(() => props.report.completion.score);
</script>
<template>
  <section class="mt-7" :aria-busy="loading">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
      <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
        <h2 class="text-xl font-bold tracking-tight sm:text-2xl">Активность профиля</h2>
        <span class="text-xs font-medium text-subtle">{{ range }}</span>
      </div>
      <div
        role="group"
        aria-label="Период статистики"
        class="inline-flex rounded-xl bg-[#eae7f6] p-1"
      >
        <UButton
          v-for="days in periods"
          :key="days"
          size="sm"
          variant="ghost"
          :aria-pressed="days === report.days"
          :disabled="loading"
          class="min-h-8 rounded-lg px-3 text-xs text-subtle aria-pressed:bg-white aria-pressed:text-primary aria-pressed:shadow-sm sm:px-4"
          @click="emit('period', days)"
          >{{ days }} дней</UButton
        >
      </div>
    </div>
    <div
      role="group"
      aria-label="Показатель на графике"
      class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4"
    >
      <button
        v-for="(meta, key) in metrics"
        :key="key"
        type="button"
        class="group relative flex min-w-0 cursor-pointer flex-col justify-between rounded-2xl bg-white p-3.5 text-left shadow-xs ring-1 ring-stroke transition-shadow duration-200 hover:shadow-md focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary sm:p-5"
        :aria-pressed="selected === key"
        :style="{ '--accent': meta.color, '--tint': meta.tint }"
        :class="selected === key ? 'ring-2! ring-(--accent)!' : ''"
        @click="selected = key"
      >
        <div class="flex w-full flex-wrap items-center gap-2 sm:gap-3">
          <span
            class="grid size-8 shrink-0 place-items-center rounded-xl bg-(--tint) text-(--accent) sm:size-10"
            ><UIcon :name="meta.icon" class="size-5"
          /></span>
          <span class="min-w-0 flex-1 basis-26 text-xs font-semibold sm:text-sm">{{
            meta.label
          }}</span>
        </div>
        <div class="mt-4 flex w-full items-end justify-between gap-2">
          <div class="shrink-0">
            <span class="text-3xl font-bold tracking-tight tabular-nums sm:text-4xl">{{
              report.totals[key]
            }}</span>
            <span
              v-if="report.totals[key] !== report.previous[key]"
              class="ml-1 align-top text-xs font-bold"
              :class="
                report.totals[key] > report.previous[key] ? 'text-emerald-700' : 'text-rose-700'
              "
              >{{ difference(report.totals[key], report.previous[key]) }}</span
            >
          </div>
          <div class="min-w-0 max-w-28 flex-1">
            <ActivityPlot mini :series="report.series" :metric="key" />
          </div>
        </div>
      </button>
    </div>
    <p class="mt-2 text-xs leading-5 text-subtle">
      Изменения относительно предыдущих {{ report.days }} дней. Нажмите на показатель, чтобы увидеть
      динамику.
    </p>
    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[minmax(0,1.95fr)_minmax(320px,1fr)]">
      <UCard class="self-stretch" :ui="{ body: 'p-5 sm:p-7' }">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <h3 class="flex items-center gap-2 text-xl font-bold tracking-tight">
            <span
              class="size-2.5 shrink-0 rounded-full"
              :style="{ background: metrics[selected].color }"
            />{{ metrics[selected].label }}
          </h3>
          <UBadge
            v-if="selected === 'profile'"
            variant="soft"
            class="rounded-full px-3 py-1.5"
            icon="i-lucide-users"
            >Уникальные посетители · {{ report.visitors }}</UBadge
          >
        </div>
        <ActivityPlot :series="report.series" :metric="selected" />
        <p class="mt-12 text-xs leading-5 text-subtle">
          {{
            selected === 'shortlist'
              ? 'Учитываем добавления в разные подборки за день.'
              : 'Каждого сотрудника учитываем один раз в день для этого показателя. Ваши действия и модерация не учитываются.'
          }}
        </p>
      </UCard>
      <UCard class="self-stretch" :ui="{ body: 'p-5 sm:p-7' }">
        <h3 class="text-xl font-bold tracking-tight">Заполненность профиля</h3>
        <div class="my-5 flex flex-wrap items-center gap-4">
          <div class="relative size-32 shrink-0">
            <svg viewBox="0 0 120 120" class="size-full -rotate-90" aria-hidden="true">
              <defs>
                <linearGradient id="completion-gradient" x1="0" x2="1" y1="0" y2="1">
                  <stop stop-color="#39257e" />
                  <stop offset="1" stop-color="#9872ee" />
                </linearGradient>
              </defs>
              <circle cx="60" cy="60" r="51" fill="none" stroke="#efeafd" stroke-width="10" />
              <circle
                cx="60"
                cy="60"
                r="51"
                fill="none"
                stroke="url(#completion-gradient)"
                stroke-width="10"
                stroke-linecap="round"
                pathLength="100"
                :stroke-dasharray="percent + ' 100'"
              />
              <circle
                cx="60"
                cy="60"
                r="41"
                fill="none"
                stroke="#d7ccf2"
                stroke-width="2"
                stroke-dasharray="1 5.44"
              />
            </svg>
            <strong
              class="absolute inset-0 grid place-items-center text-2xl font-bold tracking-tight text-primary"
              >{{ percent }}%</strong
            >
          </div>
          <div class="min-w-0 flex-1 basis-28">
            <strong class="text-base">{{
              percent === 100
                ? 'Всё заполнено'
                : percent >= 80
                  ? 'Почти готово'
                  : 'Есть что добавить'
            }}</strong>
            <p class="mt-1 text-[13px] leading-5 text-subtle">
              {{
                percent === 100
                  ? 'Обновляйте профиль по мере появления новых проектов.'
                  : 'Начните с раздела «' +
                    report.completion.missing[0]?.title +
                    '». Ниже видно, сколько добавит каждый раздел.'
              }}
            </p>
          </div>
        </div>
        <div
          v-for="item in report.completion.missing"
          :key="item.title"
          class="flex items-center justify-between gap-2 border-t border-stroke py-2.5 text-sm"
        >
          <span>{{ item.title }}</span
          ><UBadge variant="soft" class="rounded-full">+{{ item.weight }}%</UBadge>
        </div>
        <UButton
          variant="soft"
          block
          size="lg"
          class="mt-4"
          :to="percent < 100 && editUrl ? editUrl : '/profile'"
          trailing-icon="i-lucide-arrow-up-right"
          >{{ percent < 100 && editUrl ? 'Дополнить профиль' : 'Открыть профиль' }}</UButton
        >
      </UCard>
    </div>
    <UCard class="mt-5">
      <h3 class="mb-3 text-xl font-bold tracking-tight">Последние события</h3>
      <p v-if="!report.recent.length" class="text-sm leading-6 text-subtle">
        Здесь появятся просмотры профиля, действия с резюме и добавления в подборки.
      </p>
      <ul v-else class="divide-y divide-stroke">
        <li
          v-for="(row, i) in report.recent"
          :key="i"
          class="flex items-center gap-3 py-3 last:pb-0"
        >
          <span
            class="grid size-9 shrink-0 place-items-center rounded-xl"
            :style="{ color: metrics[row.kind].color, background: metrics[row.kind].tint }"
            ><UIcon :name="metrics[row.kind].icon" class="size-5"
          /></span>
          <span class="flex-1 text-sm font-semibold">{{ metrics[row.kind].event }}</span>
          <time :datetime="row.day" class="text-xs text-subtle">{{ dayLabel(row.day) }}</time>
        </li>
      </ul></UCard
    >
  </section>
</template>
