<script setup lang="ts">
import { SkeletonLines, SkeletonRegion, SkeletonTags } from '@/shared/ui/skeleton';
</script>
<template>
  <SkeletonRegion label="Загружаем вакансии…" class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
    <UCard v-for="i in 6" :key="i" :ui="{ body: 'space-y-5 p-5 sm:p-6' }">
      <div class="flex items-center gap-3">
        <SkeletonLines avatar="square" /><USkeleton class="h-6 w-20 rounded-lg bg-lilac" />
      </div>
      <div class="space-y-3">
        <USkeleton class="h-6 w-5/6" /><USkeleton class="h-4 w-1/2 bg-lilac" />
      </div>
      <SkeletonTags />
      <div class="space-y-2"><USkeleton class="h-3" /><USkeleton class="h-3 w-5/6" /></div>
      <div class="flex items-center justify-between gap-3 border-t border-stroke pt-4">
        <USkeleton class="h-3 w-20" /><USkeleton class="h-9 w-28 rounded-xl bg-lilac" />
      </div> </UCard
  ></SkeletonRegion>
</template>
