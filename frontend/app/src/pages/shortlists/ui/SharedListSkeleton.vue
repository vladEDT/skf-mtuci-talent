<script setup lang="ts">
import { PageHero } from '@/shared/ui/page-hero';
import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';
</script>
<template>
  <SkeletonRegion label="Загружаем полученную подборку…">
    <PageHero
      ><div class="flex flex-wrap items-center justify-between gap-4">
        <div class="min-w-0 flex-1 basis-60 space-y-3">
          <USkeleton class="h-3 w-32 bg-white/20" /><USkeleton
            class="h-8 w-3/4 max-w-md bg-white/30"
          /><USkeleton class="h-4 w-1/2 bg-white/20" />
        </div>
        <USkeleton class="h-11 w-44 rounded-xl bg-white/25" /></div
    ></PageHero>
    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      <UCard v-for="i in 6" :key="i"><SkeletonLines /></UCard>
    </div>
  </SkeletonRegion>
</template>
