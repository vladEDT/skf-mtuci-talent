<script setup lang="ts">
import type { LinesProps } from './types';

defineProps<LinesProps>();
</script>
<template>
  <div class="flex min-w-0 flex-1 items-start gap-3">
    <USkeleton
      v-if="avatar"
      class="size-12 shrink-0"
      :class="[
        avatar === 'square' ? 'rounded-2xl' : 'rounded-full',
        avatar === 'responsive' && 'hidden sm:block',
      ]"
    />
    <div class="min-w-0 flex-1 space-y-2.5 py-1">
      <USkeleton class="h-4 w-3/4 max-w-72 bg-lilac" />
      <USkeleton class="h-3 w-11/12 max-w-96" />
      <USkeleton v-if="badge" class="h-5 w-28 max-w-full rounded-full bg-lilac" />
    </div>
  </div>
</template>
