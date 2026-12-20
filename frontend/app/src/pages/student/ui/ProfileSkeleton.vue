<script setup lang="ts">
import type { ProfileSkeletonProps } from '../model/review';

import { PageHero } from '@/shared/ui/page-hero';
import { SkeletonLines, SkeletonRegion, SkeletonTags } from '@/shared/ui/skeleton';

defineProps<ProfileSkeletonProps>();
</script>
<template>
  <SkeletonRegion label="Загружаем профиль студента…">
    <PageHero
      ><div class="flex flex-wrap items-center gap-5">
        <USkeleton class="size-24 rounded-full bg-white/20" />
        <div class="min-w-0 flex-1 basis-60 space-y-3">
          <USkeleton class="h-3 w-28 bg-white/20" />
          <div class="flex items-center gap-3">
            <USkeleton class="h-8 w-3/4 max-w-lg bg-white/30" /><USkeleton
              class="size-7 rounded-full bg-white/25"
            />
          </div>
          <USkeleton class="h-4 w-2/3 max-w-sm bg-white/20" /><USkeleton
            class="h-6 w-32 rounded-full bg-white/20"
          />
        </div>
        <USkeleton v-if="editable" class="h-11 w-44 rounded-xl bg-white/25" /></div
    ></PageHero>
    <div
      class="mt-5 grid grid-cols-1 items-start gap-5 min-[901px]:grid-cols-[minmax(0,1fr)_350px]"
    >
      <UCard :ui="{ body: 'divide-y divide-stroke p-5 sm:p-8 lg:px-9' }">
        <section
          v-for="section in ['skills', 'projects', 'work', 'achievements']"
          :key="section"
          class="space-y-5 py-6 first:pt-0 last:pb-0"
        >
          <div class="flex items-center gap-3">
            <USkeleton class="size-10 rounded-xl bg-lilac" /><USkeleton
              class="h-5 w-2/5 max-w-44"
            /><USkeleton class="h-6 w-8 rounded-full" />
          </div>
          <template v-if="section === 'skills'"
            ><SkeletonTags /><USkeleton class="h-3 w-2/3"
          /></template>
          <div v-else-if="section === 'work'" class="space-y-5 pl-5 sm:pl-14">
            <div v-for="i in 2" :key="i" class="flex items-start gap-3">
              <USkeleton class="mt-1 size-4 rounded-full bg-lilac" /><SkeletonLines />
            </div>
          </div>
          <div
            v-else
            class="grid gap-4"
            :class="section === 'projects' ? 'lg:grid-cols-2' : 'xl:grid-cols-3'"
          >
            <div
              v-for="i in section === 'projects' ? 4 : 3"
              :key="i"
              class="space-y-3 rounded-xl p-5 ring-1 ring-stroke"
            >
              <SkeletonLines /><USkeleton class="h-3 w-2/3" /><USkeleton
                class="mt-5 h-4 w-2/5 bg-lilac"
              />
            </div>
          </div></section
      ></UCard>
      <div class="grid gap-5">
        <UCard :ui="{ body: 'space-y-4' }"
          ><USkeleton class="h-5 w-28" /><SkeletonLines avatar="square" />
          <div class="flex gap-2">
            <USkeleton v-for="i in 2" :key="i" class="h-10 flex-1 rounded-xl bg-lilac" />
          </div>
          <USkeleton class="h-3 w-3/4"
        /></UCard>
        <UCard v-if="editable" :ui="{ body: 'space-y-4' }"
          ><SkeletonLines /><USkeleton v-for="i in 2" :key="i" class="h-11 rounded-xl"
        /></UCard>
      </div></div
  ></SkeletonRegion>
</template>
