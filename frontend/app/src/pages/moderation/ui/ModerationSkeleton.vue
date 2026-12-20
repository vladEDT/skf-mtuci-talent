<script setup lang="ts">
import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';
</script>
<template>
  <SkeletonRegion label="Загружаем анкеты…">
    <UCard :ui="{ body: 'divide-y divide-stroke p-0 sm:p-0' }">
      <div v-for="i in 6" :key="i" class="flex items-center gap-3 p-4 sm:gap-5 sm:p-5">
        <SkeletonLines avatar="circle" /><USkeleton class="hidden h-4 w-24 sm:block" /><USkeleton
          class="size-5"
        />
      </div> </UCard
  ></SkeletonRegion>
</template>
