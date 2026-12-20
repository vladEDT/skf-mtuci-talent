<script setup lang="ts">
import type { ResponsesSkeletonProps } from '../model/types';

import { PageHero } from '@/shared/ui/page-hero';
import { SkeletonLines, SkeletonRegion, SkeletonTags } from '@/shared/ui/skeleton';

defineProps<ResponsesSkeletonProps>();
</script>
<template>
  <SkeletonRegion :label="mode === 'candidates' ? 'Подбираем кандидатов…' : 'Загружаем отклики…'">
    <template v-if="mode !== 'mine'"
      ><PageHero>
        <USkeleton class="h-3 w-44 bg-white/20" /><USkeleton
          class="mt-3 h-8 w-4/5 max-w-lg bg-white/30"
        />
        <div v-if="mode === 'candidates'" class="mt-4 flex gap-2">
          <USkeleton v-for="i in 3" :key="i" class="h-6 w-20 rounded-lg bg-white/20" />
        </div>
      </PageHero>
      <div class="my-5 flex items-center justify-between gap-3">
        <USkeleton class="h-6 w-40" /><USkeleton class="h-9 w-24 rounded-xl" />
      </div>
      <USkeleton v-if="mode === 'candidates'" class="mb-5 h-4 w-3/4 max-w-xl"
    /></template>
    <div class="grid gap-5" :class="!single && 'md:grid-cols-2 xl:grid-cols-3'">
      <UCard v-for="i in single ? 1 : 6" :key="i" :ui="{ body: 'space-y-4' }">
        <SkeletonLines :avatar="mode === 'mine' ? 'square' : 'circle'" />
        <div class="flex items-center justify-between gap-3">
          <USkeleton class="h-6 w-28 rounded-full bg-lilac" /><USkeleton
            v-if="mode === 'applicants'"
            class="h-4 w-24"
          />
        </div>
        <template v-if="mode === 'candidates'"
          ><USkeleton class="h-2 w-full rounded-full bg-lilac" /><SkeletonTags
        /></template>
        <template v-else>
          <SkeletonTags v-if="mode === 'applicants'" />
          <div class="flex items-center gap-3 rounded-xl bg-canvas p-4">
            <USkeleton class="size-4" /><USkeleton class="h-3 w-1/2" /><USkeleton
              class="ml-auto size-4"
            />
          </div>
        </template>
        <div class="flex items-center justify-between gap-3 border-t border-stroke pt-4">
          <USkeleton class="h-3 w-2/5" /><USkeleton
            class="w-2/5"
            :class="mode === 'mine' ? 'h-3' : 'h-9 rounded-xl bg-lilac'"
          />
        </div>
      </UCard>
    </div>
  </SkeletonRegion>
</template>
