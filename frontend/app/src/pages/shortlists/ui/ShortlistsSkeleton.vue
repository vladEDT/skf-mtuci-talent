<script setup lang="ts">
import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';
</script>
<template>
  <SkeletonRegion
    label="Загружаем подборки…"
    class="mt-6 grid grid-cols-1 items-start gap-5 lg:grid-cols-[minmax(265px,32%)_minmax(0,1fr)]"
  >
    <div class="grid max-h-56 gap-2 overflow-hidden p-1 lg:max-h-[70vh]">
      <div
        v-for="i in 4"
        :key="i"
        class="flex items-center gap-3 rounded-xl bg-white p-4 ring-1 ring-stroke first:bg-violet-50"
      >
        <USkeleton class="size-6" /><SkeletonLines /><USkeleton class="size-6 rounded-full" />
      </div>
    </div>
    <UCard
      ><div class="flex items-center gap-2">
        <SkeletonLines /><USkeleton v-for="i in 2" :key="i" class="size-9 rounded-xl" />
      </div>
      <div class="my-4 flex flex-wrap gap-2">
        <USkeleton v-for="i in 3" :key="i" class="h-10 w-28 rounded-xl first:w-44 first:bg-lilac" />
      </div>
      <div v-for="i in 4" :key="i" class="flex items-center gap-4 border-t border-stroke py-4">
        <SkeletonLines /><USkeleton class="size-9 rounded-xl" />
      </div> </UCard
  ></SkeletonRegion>
</template>
