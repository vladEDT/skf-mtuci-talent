<script setup lang="ts">
import type { SectionProps } from '../model/section';

import { usePortfolioSection } from '../composables/usePortfolioSection';

const props = defineProps<SectionProps>();
const { expanded, visible, collapsible, toggle } = usePortfolioSection(props);
const id = useId();
</script>
<template>
  <section class="@container/portfolio min-w-0 py-6 first:pt-0 last:pb-0 sm:py-8">
    <header class="mb-5 flex flex-wrap items-center gap-3">
      <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-lilac text-primary"
        ><UIcon :name="icon" class="size-5 shrink-0"
      /></span>
      <h2 class="text-lg font-bold tracking-tight sm:text-[22px]">{{ title }}</h2>
      <UBadge
        v-if="count"
        variant="soft"
        color="neutral"
        class="min-h-6 min-w-6 shrink-0 justify-center rounded-full font-bold tabular-nums text-subtle"
        >{{ count }}</UBadge
      >
      <span v-if="detail" class="ml-auto text-xs font-semibold text-primary">{{ detail }}</span>
    </header>
    <div
      :id="id"
      :class="
        layout === 'projects'
          ? 'grid grid-cols-1 gap-4 @min-[33rem]/portfolio:grid-cols-2'
          : layout === 'achievements'
            ? 'grid grid-cols-1 gap-4 @min-[27rem]/portfolio:grid-cols-2 @min-[42rem]/portfolio:grid-cols-3'
            : 'sm:pl-13'
      "
    >
      <slot :limit="visible" />
    </div>
    <UButton
      v-if="collapsible"
      variant="ghost"
      class="mt-4 min-h-10"
      :class="layout ? 'mx-auto flex' : 'sm:ml-11'"
      :aria-controls="id"
      :aria-expanded="expanded"
      :trailing-icon="expanded ? 'i-lucide-chevron-up' : 'i-lucide-chevron-down'"
      @click="toggle"
      >{{
        expanded ? 'Свернуть' : layout === 'projects' ? 'Показать ещё' : 'Показать все'
      }}</UButton
    >
  </section>
</template>
