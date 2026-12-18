<script setup lang="ts">
import type { PortfolioItemProps } from '../model/item';

defineProps<PortfolioItemProps>();
</script>
<template>
  <UCard
    as="article"
    class="rounded-xl shadow-none ring-inset only:col-span-full"
    :class="achievement ? 'bg-lilac/30 ring-primary/10' : 'border-l-[3px] border-l-primary/40'"
    :ui="{ body: 'flex h-full min-w-0 flex-col p-4 sm:p-5' }"
  >
    <UBadge
      v-if="result"
      variant="soft"
      class="mb-3 max-w-full self-start whitespace-normal wrap-anywhere"
      >{{ result }}</UBadge
    >
    <h3 class="text-base leading-snug font-bold tracking-tight">{{ title }}</h3>
    <p v-if="description" class="mt-1.5 text-sm leading-6 whitespace-pre-line text-subtle">
      {{ description }}
    </p>
    <div v-if="$slots.default" class="mt-auto pt-3 empty:hidden"><slot /></div>
  </UCard>
</template>
