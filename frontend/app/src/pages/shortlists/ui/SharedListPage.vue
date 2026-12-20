<script setup lang="ts">
import { SkillList } from '@/entities/student';
import { PageHero } from '@/shared/ui/page-hero';

import { useSharedList } from '../composables/useSharedList';
import SharedListSkeleton from './SharedListSkeleton.vue';

const { id, request, copy, busy } = useSharedList();
const { data, status } = request;
</script>
<template>
  <UButton to="/shortlists" variant="link" icon="i-lucide-arrow-left" class="mb-4"
    >Мои подборки</UButton
  >
  <SharedListSkeleton v-if="status === 'pending'" />
  <UEmpty
    v-else-if="!data"
    title="Подборка недоступна"
    description="Возможно, автор удалил её или у вас нет доступа."
  />
  <template v-else>
    <PageHero
      ><div class="flex flex-wrap items-center justify-between gap-5">
        <div class="min-w-0">
          <p class="text-sm text-violet-100">Вам отправили подборку · {{ data.data.company }}</p>
          <h1 class="mt-2 text-3xl font-bold">{{ data.data.title }}</h1>
        </div>
        <UButton v-if="data.copy_id" variant="outline" :to="'/shortlists?list=' + data.copy_id"
          >Открыть мою копию</UButton
        >
        <UButton
          v-else
          icon="i-lucide-copy"
          variant="outline"
          :disabled="!data.data.students.length"
          :loading="busy"
          @click="copy"
          >Сохранить у себя</UButton
        >
      </div></PageHero
    >
    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      <NuxtLink
        v-for="student in data.data.students"
        :key="student.id"
        :to="'/students/' + student.id + '?shared=' + id"
        class="rounded-2xl bg-white p-5 wrap-anywhere ring-1 ring-stroke transition-shadow hover:ring-primary"
      >
        <h2 class="text-lg font-bold">{{ student.name }} ↗</h2>
        <p class="my-3 text-sm text-subtle">{{ student.study_group }} · {{ student.program }}</p>
        <SkillList :items="student.skills" :highlight="[]" />
      </NuxtLink>
    </div>
    <UEmpty v-if="!data.data.students.length" title="Нет доступных анкет" />
  </template>
</template>
