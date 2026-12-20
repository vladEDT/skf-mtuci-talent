<script setup lang="ts">
import { FloatInput } from '@/shared/ui/float-input';
import { PageHero } from '@/shared/ui/page-hero';

import { useApplicants } from '../composables/useApplicants';
import { useDecision } from '../composables/useDecision';
import { decisions, stages } from '../model/status';
import ApplicationMessage from './ApplicationMessage.vue';
import ResponsesSkeleton from './ResponsesSkeleton.vue';

const { request, page, submitted } = useApplicants();
const { data, status, error, refresh } = request;
const { applicant, decision, reason, changing, saving, problem, unchanged, change, submit } =
  useDecision(refresh);
</script>
<template>
  <UButton class="mb-4" to="/vacancies" variant="link" icon="i-lucide-arrow-left"
    >Все вакансии</UButton
  >
  <ResponsesSkeleton v-if="status === 'pending'" mode="applicants" />
  <UAlert
    v-else-if="error"
    color="error"
    :title="
      error.statusCode === 404 ? 'Вакансия удалена или недоступна' : 'Не удалось загрузить отклики'
    "
    ><template #actions
      ><UButton variant="soft" @click="refresh()">Обновить</UButton></template
    ></UAlert
  >
  <template v-else-if="data">
    <PageHero>
      <p class="mb-2 text-xs font-bold tracking-widest text-violet-200 uppercase">
        Отклики · {{ data.vacancy.company }}
      </p>
      <h1 class="text-2xl font-bold tracking-tight sm:text-4xl">{{ data.vacancy.title }}</h1>
      <p v-if="!data.vacancy.published_at" class="mt-3 text-sm text-violet-100">
        Вакансия снята с публикации. Новые отклики не принимаются.
      </p>
    </PageHero>
    <div class="my-5 flex items-center justify-between gap-3">
      <h2 class="flex items-center gap-3 text-xl font-bold">
        Кандидаты <UBadge variant="soft" class="rounded-full px-3">{{ data.total }}</UBadge>
      </h2>
      <UButton variant="ghost" icon="i-lucide-refresh-cw" @click="refresh()">Обновить</UButton>
    </div>
    <UCard v-if="!data.data.length" class="py-8 text-center"
      ><UIcon class="size-9 text-primary" name="i-lucide-inbox" />
      <h3 class="mt-3 text-lg font-bold">Пока нет доступных откликов</h3>
      <p class="mt-2 text-sm text-subtle">
        Здесь появятся отклики студентов с подтверждёнными анкетами.
      </p></UCard
    >
    <div v-else class="grid items-stretch gap-5 md:grid-cols-2 xl:grid-cols-3">
      <UCard
        v-for="item in data.data"
        :key="item.id"
        class="min-w-0"
        :ui="{ body: 'flex h-full flex-col gap-4' }"
      >
        <div class="flex items-center gap-3">
          <UAvatar
            class="size-12 shrink-0 ring-2 ring-lilac"
            :src="item.student.avatar || undefined"
            :alt="item.student.name"
          />
          <div class="min-w-0 wrap-anywhere">
            <h3 class="text-lg font-bold tracking-tight">{{ item.student.name }}</h3>
            <p class="mt-1 text-sm text-subtle">
              {{ item.student.program }} · {{ item.student.course }} курс ·
              {{ item.student.study_group }}
            </p>
          </div>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2">
          <UBadge
            variant="soft"
            class="rounded-full px-3 py-1.5"
            :icon="stages[item.status].icon"
            :color="stages[item.status].color"
            >{{ stages[item.status].label }}</UBadge
          >
          <UButton variant="ghost" size="sm" icon="i-lucide-pencil" @click="change(item)"
            >Изменить статус</UButton
          >
        </div>
        <p
          v-if="item.rejection_reason"
          class="rounded-xl bg-rose-50 p-4 text-sm leading-6 wrap-anywhere whitespace-pre-line text-rose-900"
        >
          <strong class="block">Причина отказа</strong>{{ item.rejection_reason }}
        </p>
        <div v-if="item.student.skills?.length" class="flex flex-wrap gap-1.5">
          <UBadge
            v-for="skill in item.student.skills.slice(0, 6)"
            :key="skill"
            variant="soft"
            class="max-w-full wrap-anywhere whitespace-normal"
            >{{ skill }}</UBadge
          >
        </div>
        <ApplicationMessage v-if="item.message" :message="item.message" />
        <div
          class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t border-stroke pt-3"
        >
          <time class="text-xs text-subtle" :datetime="item.created_at">{{
            submitted(item.created_at)
          }}</time>
          <UButton
            :to="'/students/' + item.student.id"
            target="_blank"
            rel="noopener"
            variant="soft"
            trailing-icon="i-lucide-arrow-up-right"
            >Открыть анкету</UButton
          >
        </div>
      </UCard>
    </div>
    <UPagination
      v-if="data.total > 10"
      v-model:page="page"
      :items-per-page="10"
      :total="data.total"
      class="mt-6 flex justify-center"
    />
  </template>
  <UModal
    v-model:open="changing"
    :dismissible="!saving"
    :close="!saving"
    title="Статус отклика"
    :description="applicant?.student.name"
    close-label="Закрыть"
  >
    <template #body
      ><div class="space-y-4">
        <div class="grid gap-2 sm:grid-cols-2" role="group" aria-label="Новый статус">
          <UButton
            v-for="value in decisions"
            :key="value"
            class="justify-start px-4 py-4 transition-colors"
            :aria-pressed="decision === value"
            :variant="decision === value ? 'solid' : 'outline'"
            :color="value === 'rejected' ? 'error' : 'primary'"
            :icon="stages[value].icon"
            :disabled="saving"
            @click="
              decision = value;
              problem = '';
            "
            >{{ stages[value].label }}</UButton
          >
        </div>
        <UFormField v-if="decision === 'rejected'" name="reason" :hint="reason.length + ' / 1000'">
          <FloatInput
            v-model="reason"
            label="Причина отказа"
            required
            :rows="4"
            maxlength="1000"
            :disabled="saving"
          />
        </UFormField>
        <p class="text-sm leading-6 text-subtle">
          {{
            decision === 'rejected'
              ? 'Студент увидит причину отказа в уведомлении и в разделе «Мои отклики».'
              : 'Студент получит уведомление о новом статусе на сайте.'
          }}
        </p>
        <p v-if="problem" role="alert" class="text-sm text-error">{{ problem }}</p>
      </div></template
    >
    <template #footer
      ><div class="flex w-full flex-wrap justify-end gap-2">
        <UButton variant="outline" :disabled="saving" @click="changing = false">Отмена</UButton
        ><UButton
          :color="decision === 'rejected' ? 'error' : 'primary'"
          :loading="saving"
          :disabled="unchanged"
          @click="submit"
          >Сохранить и уведомить</UButton
        >
      </div></template
    >
  </UModal>
</template>
