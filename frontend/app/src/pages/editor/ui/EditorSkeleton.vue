<script setup lang="ts">
import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';
</script>
<template>
  <SkeletonRegion
    label="Загружаем данные анкеты…"
    class="grid items-start gap-5 lg:grid-cols-[minmax(0,1fr)_minmax(315px,29%)]"
  >
    <div class="col-span-full space-y-3">
      <USkeleton class="h-8 w-3/4 max-w-md" /><USkeleton class="h-4 w-5/6 max-w-lg" />
    </div>
    <div class="grid gap-5 lg:col-start-2 lg:row-start-2">
      <UCard :ui="{ body: 'space-y-4' }"
        ><USkeleton class="h-5 w-24" />
        <div
          class="grid place-items-center gap-3 rounded-xl border border-dashed border-stroke py-6"
        >
          <USkeleton class="size-20 rounded-full bg-lilac" /><USkeleton class="h-4 w-28" /></div
      ></UCard>
      <UCard :ui="{ body: 'space-y-4' }"
        ><USkeleton class="h-5 w-2/3" /><USkeleton class="h-14 rounded-xl" /><SkeletonLines
          avatar="square" /><USkeleton class="h-4 w-4/5"
      /></UCard>
    </div>
    <div class="grid gap-5 lg:col-start-1 lg:row-start-2">
      <UCard v-for="i in 3" :key="i" :ui="{ body: 'grid grid-cols-2 gap-4' }">
        <div class="col-span-full flex items-center gap-3">
          <USkeleton class="size-6" /><USkeleton class="h-5 w-1/2 max-w-56" />
        </div>
        <USkeleton
          v-for="n in i === 1 ? 4 : 3"
          :key="n"
          class="col-span-full h-14 rounded-xl"
          :class="i === 1 && (n === 2 || n === 3) && 'sm:col-span-1'"
        />
      </UCard></div
  ></SkeletonRegion>
</template>
