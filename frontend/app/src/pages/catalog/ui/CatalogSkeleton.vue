<script setup lang="ts">
import { SkeletonLines, SkeletonRegion, SkeletonTags } from '@/shared/ui/skeleton';
</script>
<template>
  <SkeletonRegion
    label="Ищем студентов…"
    class="grid grid-cols-1 gap-4 min-[721px]:grid-cols-2 min-[1121px]:grid-cols-3"
  >
    <UCard v-for="i in 6" :key="i" :ui="{ body: 'space-y-5 sm:px-5 sm:pt-5 sm:pb-4' }">
      <div class="flex gap-3">
        <SkeletonLines avatar="responsive" badge /><USkeleton class="size-9 shrink-0 rounded-xl" />
      </div>
      <SkeletonTags />
      <div class="flex items-center justify-between border-t border-stroke pt-4">
        <USkeleton class="h-3 w-24" /><USkeleton class="h-4 w-16 bg-lilac" />
      </div> </UCard
  ></SkeletonRegion>
</template>
