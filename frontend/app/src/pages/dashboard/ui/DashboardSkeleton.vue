<script setup lang="ts">
import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';

const bars = [
  32, 49, 38, 53, 72, 48, 29, 44, 55, 78, 52, 34, 61, 73, 56, 84, 63, 42, 51, 70, 62, 81, 91, 67,
];
</script>
<template>
  <SkeletonRegion label="Загружаем статистику профиля…" class="mt-6 space-y-5">
    <USkeleton class="h-10 w-60 max-w-full rounded-xl bg-lilac" />
    <div class="flex flex-wrap items-center justify-between gap-3">
      <USkeleton class="h-6 w-56" /><USkeleton class="h-10 w-48 rounded-xl" />
    </div>
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
      <UCard v-for="i in 4" :key="i" :ui="{ body: 'space-y-3 p-3 sm:p-5' }">
        <div class="flex items-center justify-between gap-2">
          <USkeleton class="size-8 rounded-xl bg-lilac sm:size-10" /><USkeleton
            class="h-4 w-1/3 rounded-full"
          />
        </div>
        <USkeleton class="h-7 w-12" /><USkeleton class="h-3 w-3/4" />
        <div class="flex h-9 items-end gap-1">
          <USkeleton
            v-for="(bar, n) in bars.slice(i, i + 10)"
            :key="n"
            class="flex-1 rounded-sm bg-lilac"
            :style="{ height: bar + '%' }"
          />
        </div>
      </UCard>
    </div>
    <div class="grid gap-5 lg:grid-cols-[minmax(0,1.95fr)_minmax(320px,1fr)]">
      <UCard :ui="{ body: 'space-y-5 p-5 sm:p-7' }"
        ><SkeletonLines />
        <div class="flex h-56 items-end gap-1 border-b border-stroke sm:gap-2">
          <USkeleton
            v-for="(bar, n) in bars"
            :key="n"
            class="flex-1 rounded-b-none bg-lilac"
            :style="{ height: bar + '%' }"
          />
        </div>
        <div class="flex justify-between">
          <USkeleton v-for="i in 5" :key="i" class="h-3 w-[13%]" /></div
      ></UCard>
      <UCard :ui="{ body: 'space-y-5 p-5 sm:p-7' }"
        ><USkeleton class="h-5 w-3/4" />
        <div class="relative mx-auto grid size-32 place-items-center">
          <USkeleton class="absolute inset-0 rounded-full bg-lilac" />
          <div class="relative grid size-24 place-items-center rounded-full bg-white">
            <USkeleton class="h-6 w-14" />
          </div>
        </div>
        <div v-for="i in 4" :key="i" class="flex gap-3">
          <USkeleton class="size-4 rounded-full" /><USkeleton class="h-4 w-3/4" />
        </div>
      </UCard>
    </div>
    <UCard :ui="{ body: 'space-y-4' }"
      ><USkeleton class="h-5 w-44" /><SkeletonLines v-for="i in 3" :key="i" avatar="square"
    /></UCard>
  </SkeletonRegion>
</template>
