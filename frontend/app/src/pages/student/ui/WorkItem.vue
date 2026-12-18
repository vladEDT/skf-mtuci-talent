<script setup lang="ts">
import type { WorkItemProps } from '../model/item';

defineProps<WorkItemProps>();
</script>
<template>
  <article
    class="relative min-w-0 pl-8 pb-6 last:pb-0 not-last:before:absolute not-last:before:bottom-0 not-last:before:top-3 not-last:before:left-2.5 not-last:before:w-px not-last:before:-translate-x-1/2 not-last:before:bg-stroke"
  >
    <svg
      aria-hidden="true"
      viewBox="0 0 20 20"
      width="20"
      height="20"
      class="absolute top-0.5 left-0 size-5 shrink-0"
    >
      <circle cx="10" cy="10" r="10" class="fill-lilac" />
      <circle cx="10" cy="10" r="6" class="fill-primary" />
    </svg>
    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
      <h3 class="text-base font-bold tracking-tight">{{ position }}</h3>
      <span class="text-xs font-medium text-subtle">{{ dates }}</span>
    </div>
    <p class="mt-1 text-subtle">{{ company }}</p>
  </article>
</template>
