<script setup lang="ts">
import { jobLabels } from '@/entities/student';
import { PageHero } from '@/shared/ui/page-hero';

import { useDashboard } from '../composables/useDashboard';
import AnalyticsPanel from './AnalyticsPanel.vue';
import DashboardSkeleton from './DashboardSkeleton.vue';

const { request, days, report, student, greeting, statusLabels } = useDashboard();
const { status, refresh } = request;
</script>
<template>
  <PageHero>
    <div class="relative flex flex-wrap items-center justify-between gap-6">
      <div class="min-w-0 flex-1 basis-72">
        <div class="mb-3 flex flex-wrap items-center gap-3">
          <span class="text-[11px] font-bold tracking-[0.15em] text-violet-200 uppercase"
            >Карьерный обзор</span
          >
          <UBadge v-if="report" class="gap-1.5 rounded-full bg-white/15 px-3 py-1 text-white"
            ><span
              class="size-2 rounded-full"
              :class="
                report.moderation_status === 'approved'
                  ? 'bg-emerald-300'
                  : report.moderation_status === 'pending'
                    ? 'bg-amber-300'
                    : 'bg-rose-300'
              "
            />{{ statusLabels[report.moderation_status] }}</UBadge
          >
        </div>
        <h1 class="text-2xl font-bold tracking-tight sm:text-4xl">{{ greeting }}</h1>
        <p class="mt-2 text-sm leading-6 text-violet-100">
          {{
            student?.archived
              ? 'Анкета в архиве. Для восстановления обратитесь к сотруднику университета.'
              : !student?.profile_id
                ? 'Расскажите о своих навыках и проектах, чтобы сотрудники могли найти вас.'
                : report?.moderation_status === 'pending'
                  ? 'После проверки ваш профиль появится в каталоге.'
                  : report?.moderation_status === 'rejected'
                    ? 'Исправьте профиль, чтобы вернуться в каталог.'
                    : 'Следите за интересом к вашему профилю и обновляйте карьерные планы.'
          }}
        </p>
      </div>
      <UButton
        v-if="report && student?.profile_id"
        :to="'/students/' + student.profile_id + '/edit'"
        variant="outline"
        size="lg"
        icon="i-lucide-briefcase-business"
        trailing-icon="i-lucide-pencil"
        aria-label="Изменить статус поиска работы в профиле"
        >{{ report.job_status ? jobLabels[report.job_status] : 'Указать статус поиска' }}</UButton
      >
      <UButton
        v-else-if="student && !student.archived && !student.profile_id"
        to="/new"
        icon="i-lucide-plus"
        variant="outline"
        size="lg"
        >Заполнить профиль</UButton
      >
    </div></PageHero
  >
  <UAlert
    v-if="status === 'error'"
    class="mt-5"
    color="error"
    title="Не удалось загрузить статистику"
    ><template #actions
      ><UButton variant="soft" @click="refresh()">Повторить</UButton></template
    ></UAlert
  >
  <DashboardSkeleton v-else-if="!report && status === 'pending'" />
  <template v-else-if="report">
    <UAlert
      v-if="report.moderation_status === 'rejected'"
      color="error"
      class="mt-5"
      title="Причина отклонения"
      :description="report.moderation_reason || undefined"
      ><template #actions
        ><UButton to="/profile" variant="outline">К профилю</UButton></template
      ></UAlert
    >
    <UButton
      v-if="student?.show_vacancies"
      class="mt-5"
      variant="soft"
      icon="i-lucide-sparkles"
      to="/vacancies?recommended=1"
      trailing-icon="i-lucide-arrow-right"
      >Вакансии по моим навыкам</UButton
    >
    <AnalyticsPanel
      :edit-url="student?.profile_id ? '/students/' + student.profile_id + '/edit' : undefined"
      :report="report"
      :loading="status === 'pending'"
      @period="days = $event"
    />
  </template>
  <UCard v-else class="mt-5"
    ><h2 class="text-xl font-bold">Статистика профиля</h2>
    <p class="mt-2 text-sm text-subtle">
      Когда профиль появится в каталоге, здесь можно будет отслеживать просмотры, открытия резюме и
      добавления в подборки.
    </p>
    <UButton to="/profile" class="mt-5" variant="soft">Мой профиль</UButton></UCard
  >
</template>
