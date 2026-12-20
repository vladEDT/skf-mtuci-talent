<script setup lang="ts">
import type { PortfolioItemProps } from '../model/item';

defineProps<PortfolioItemProps>();
</script>
<template>
  <UCard
    as="article"
    class="relative rounded-xl shadow-none ring-inset only:col-span-full"
    :class="
      achievement
        ? 'bg-lilac/30 ring-primary/10'
        : [
            'border-l-[3px] border-l-primary/40',
            url &&
              'transition duration-200 hover:bg-lilac/35 hover:ring-primary/30 focus-within:ring-2 focus-within:ring-primary',
          ]
    "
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
    <a
      v-if="url"
      :href="url"
      target="_blank"
      rel="noopener noreferrer"
      :aria-label="'Открыть проект «' + title + '» в новой вкладке'"
      class="mt-auto flex items-center gap-1.5 pt-4 text-sm font-bold text-primary after:absolute after:inset-0 after:rounded-xl focus-visible:outline-none"
      >Открыть проект <UIcon name="i-lucide-arrow-up-right" class="size-4"
    /></a>
    <div v-if="$slots.default" class="mt-auto pt-3 empty:hidden"><slot /></div>
  </UCard>
</template>
