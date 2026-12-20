<script setup lang="ts">
import type { MatchProps } from '../model/types';

defineProps<MatchProps>();
</script>
<template>
  <div class="space-y-2 rounded-xl bg-linear-to-br from-violet-50 to-canvas p-4">
    <div class="flex flex-wrap items-center justify-between gap-1">
      <span class="text-xs font-semibold text-subtle"
        >Совпало {{ match.matched.length }} из
        {{ match.matched.length + match.missing.length }} навыков</span
      >
      <strong class="text-lg tracking-tight text-primary tabular-nums">{{ match.percent }}%</strong>
    </div>
    <UProgress :model-value="match.percent" size="sm" aria-label="Совпадение навыков" />
    <template v-if="!compact">
      <div v-if="match.matched.length" class="flex flex-wrap gap-1.5 pt-2">
        <UBadge
          v-for="name in match.matched"
          :key="name"
          variant="subtle"
          color="success"
          icon="i-lucide-check"
          class="max-w-full wrap-anywhere whitespace-normal"
          >{{ name }}</UBadge
        >
      </div>
      <p v-if="match.missing.length" class="text-xs leading-5 wrap-anywhere text-subtle">
        Нет в анкете · {{ match.missing.join(', ') }}
      </p>
    </template>
  </div>
</template>
