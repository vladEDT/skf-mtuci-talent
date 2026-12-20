<script setup lang="ts">
import type { PlotProps } from '../model/dashboard';

import { useActivityPlot } from '../composables/useActivityPlot';

const props = defineProps<PlotProps>();
const { chart, meta, labels, gradient, focus, index, active, move } = useActivityPlot(props);
</script>
<template>
  <div
    :class="mini ? 'relative h-12 w-full' : 'relative mt-8 mr-1 mb-8 ml-9 h-48 sm:h-60'"
    :style="{ color: meta.color }"
  >
    <div v-if="!mini" class="absolute inset-0 flex flex-col justify-between" aria-hidden="true">
      <div
        v-for="tick in chart.ticks"
        :key="tick"
        class="relative border-t border-dashed border-stroke"
      >
        <span
          class="absolute -left-10 w-8 -translate-y-1/2 text-right text-xs text-subtle tabular-nums"
          >{{ tick }}</span
        >
      </div>
    </div>
    <svg
      viewBox="0 0 1000 200"
      preserveAspectRatio="none"
      class="absolute inset-0 h-full w-full overflow-visible"
      aria-hidden="true"
    >
      <defs>
        <linearGradient :id="gradient" x1="0" x2="0" y1="0" y2="1">
          <stop offset="0%" stop-color="currentColor" stop-opacity=".26" />
          <stop offset="100%" stop-color="currentColor" stop-opacity=".015" />
        </linearGradient>
      </defs>
      <path :d="chart.area" :fill="'url(#' + gradient + ')'" />
      <path
        :d="chart.line"
        fill="none"
        stroke="currentColor"
        :stroke-width="mini ? 2 : 3"
        :opacity="chart.empty ? 0.35 : 1"
        vector-effect="non-scaling-stroke"
        stroke-linecap="round"
      />
    </svg>
    <template v-if="!mini">
      <div
        class="absolute top-full right-0 left-0 mt-3 flex justify-between text-[10px] whitespace-nowrap text-subtle sm:text-xs"
      >
        <span
          v-for="(label, i) in labels"
          :key="label"
          :class="labels.length === 7 && i % 2 === 1 ? 'max-sm:hidden' : ''"
          >{{ label }}</span
        >
      </div>
      <div v-if="chart.empty" class="absolute inset-0 grid place-items-center text-center">
        <div class="rounded-xl bg-white/95 p-4 text-sm text-subtle">
          <UIcon :name="meta.icon" class="mx-auto mb-2 block size-6 text-primary" /><strong
            class="block text-ink"
            >За этот период событий нет</strong
          >Попробуйте выбрать другой период или показатель.
        </div>
      </div>
      <template v-else>
        <div v-if="series.length === 7" aria-hidden="true">
          <span
            v-for="p in chart.points"
            :key="p.x"
            class="absolute size-2.5 -translate-1/2 rounded-full border-2 border-current bg-white"
            :style="{ left: p.x / 10 + '%', top: p.y / 2 + '%' }"
          />
        </div>
        <div
          v-if="active && focus"
          class="pointer-events-none absolute inset-y-0 w-px bg-current/30"
          :style="{ left: focus.left }"
        >
          <span
            class="absolute size-3.5 -translate-1/2 rounded-full border-[3px] border-white bg-current shadow-md ring-4 ring-current/15"
            :style="{ top: focus.top }"
          />
          <div
            class="absolute z-10 rounded-xl bg-ink px-3 py-2 text-sm whitespace-nowrap text-white shadow-lg"
            :class="[focus.align, parseFloat(focus.top) < 35 ? 'bottom-2' : 'top-1']"
          >
            <span class="text-violet-200">{{ focus.date }}</span> ·
            <strong>{{ focus.value }}</strong>
          </div>
        </div>
        <input
          v-model.number="index"
          type="range"
          min="0"
          :max="series.length - 1"
          :aria-label="meta.label"
          :aria-valuetext="focus?.date + ' · ' + focus?.value"
          class="absolute inset-0 h-full w-full cursor-crosshair opacity-0"
          @pointermove="move"
          @pointerdown="move"
          @pointerleave="active = false"
          @focus="active = true"
          @blur="active = false"
          @input="active = true"
        />
      </template>
    </template>
  </div>
</template>
