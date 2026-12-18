<script setup lang="ts">
import { StudentDocument } from '@/features/student-document';
import { PageHero } from '@/shared/ui/page-hero';

import { useStudentPage } from '../composables/useStudentPage';
import PortfolioItem from './PortfolioItem.vue';
import PortfolioSection from './PortfolioSection.vue';
import WorkItem from './WorkItem.vue';

const { session, fromList, id, request, matched, competencies, achievements, experience, period } =
  useStudentPage();
const { data: s, status } = await request;
</script>
<template>
  <UButton
    v-if="session.staff"
    class="mb-5"
    variant="link"
    icon="i-lucide-arrow-left"
    :to="fromList ? '/shortlists?list=' + fromList : '/'"
    >{{ fromList ? 'К подборке' : 'К результатам поиска' }}</UButton
  >
  <template v-if="s">
    <PageHero>
      <div class="flex flex-wrap items-center gap-5">
        <UAvatar
          v-if="s.avatar"
          :src="s.avatar"
          class="size-24 rounded-full ring-4 ring-white/25"
        />
        <div class="min-w-0 flex-1 basis-60">
          <small class="text-[10px] font-bold tracking-widest text-violet-200">{{
            session.staff ? 'ПРОФИЛЬ СТУДЕНТА' : 'МОЙ ПРОФИЛЬ'
          }}</small>
          <div class="my-2 flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl leading-tight font-bold tracking-tight sm:text-4xl">
              {{ s.name }}
            </h1>
            <UButton
              v-if="!session.staff"
              variant="outline"
              size="lg"
              :to="'/students/' + id + '/edit'"
              icon="i-lucide-pencil"
              >Редактировать</UButton
            >
          </div>
          <p class="text-violet-50">{{ s.program }} · {{ s.course }} курс · {{ s.study_group }}</p>
          <div v-if="matched.length" class="mt-4 flex flex-wrap items-center gap-2 text-xs">
            <UIcon class="size-4 shrink-0" name="i-lucide-check" />Совпали навыки
            <UBadge
              v-for="tag in matched"
              :key="tag"
              variant="soft"
              class="bg-white/10 text-white ring-1 ring-white/25"
              >{{ tag }}</UBadge
            >
          </div>
        </div>
      </div></PageHero
    >
    <div
      class="mt-5 grid grid-cols-1 items-start gap-5 min-[901px]:grid-cols-[minmax(0,1fr)_350px]"
    >
      <UCard :ui="{ body: 'divide-y divide-stroke p-5 sm:p-8 lg:px-9' }">
        <PortfolioSection
          always-visible
          title="Компетенции"
          icon="i-lucide-layers"
          :count="competencies.length"
        >
          <div class="flex flex-wrap gap-2">
            <UBadge
              v-for="tag in competencies"
              :key="tag"
              variant="soft"
              :color="s.skills.includes(tag) ? 'primary' : 'neutral'"
              :leading-icon="matched.includes(tag) ? 'i-lucide-check' : undefined"
              class="rounded-lg px-3 py-1.5 text-[13px]"
              >{{ tag }}</UBadge
            >
          </div>
          <p v-if="s.interests" class="mt-4 text-sm leading-relaxed text-subtle">
            <span class="mr-2 font-semibold text-ink">Интересы</span>{{ s.interests }}
          </p>
        </PortfolioSection>
        <PortfolioSection
          v-slot="{ limit }"
          title="Проекты"
          layout="projects"
          icon="i-lucide-folder-code"
          :count="experience.length"
        >
          <PortfolioItem
            v-for="(project, i) in experience.slice(0, limit)"
            :key="i"
            :title="project.title"
            :description="project.description"
          >
            <UButton
              v-if="project.url"
              :to="project.url"
              external
              target="_blank"
              rel="noopener noreferrer"
              variant="link"
              trailing-icon="i-lucide-arrow-up-right"
              class="max-w-full px-0 whitespace-normal"
              >Открыть проект</UButton
            >
          </PortfolioItem>
          <p v-if="!experience.length" class="text-subtle">Проекты пока не добавлены</p>
        </PortfolioSection>
        <PortfolioSection
          v-slot="{ limit }"
          title="Опыт работы"
          icon="i-lucide-briefcase-business"
          :count="s.jobs?.length ?? 0"
          :detail="
            s.experience_months != null ? 'Стаж · ' + s.experience_months + ' мес.' : undefined
          "
        >
          <WorkItem
            v-for="(job, i) in s.jobs?.slice(0, limit)"
            :key="i"
            :position="job.position"
            :company="job.company"
            :dates="period(job.start) + ' — ' + (job.end ? period(job.end) : 'по настоящее время')"
          />
          <p v-if="!s.jobs?.length" class="text-subtle">Места работы пока не добавлены</p>
        </PortfolioSection>
        <PortfolioSection
          v-slot="{ limit }"
          title="Достижения"
          layout="achievements"
          icon="i-lucide-trophy"
          :count="achievements.length"
        >
          <PortfolioItem
            v-for="(event, i) in achievements.slice(0, limit)"
            :key="i"
            :title="event.title"
            :description="event.kind"
            achievement
            :result="event.result"
          >
            <StudentDocument v-if="event.diploma" :id="s.id" :diploma="event.diploma" />
          </PortfolioItem>
          <p v-if="!achievements.length" class="text-subtle">Достижения пока не добавлены</p>
        </PortfolioSection>
      </UCard>
      <aside class="grid min-w-0 gap-5 max-[901px]:row-start-1">
        <UCard as="section">
          <h2 class="mb-4 text-xl font-bold tracking-tight">Резюме</h2>
          <template v-if="s.resume_url">
            <div
              class="mb-4 flex items-center gap-2 rounded-xl bg-linear-to-r from-violet-50 to-canvas p-4 text-[13px] font-semibold"
            >
              <UIcon class="size-5 shrink-0 text-primary" name="i-lucide-file-text" />{{
                s.resume_name || 'Резюме.pdf'
              }}
            </div>
            <StudentDocument :id="s.id" :allowed="s.download_allowed" />
            <p class="mt-3 flex items-center gap-2 text-xs text-subtle">
              <UIcon
                class="size-4 shrink-0"
                :name="s.download_allowed ? 'i-lucide-check' : 'i-lucide-lock'"
              />{{
                s.download_allowed
                  ? session.staff
                    ? 'Студент разрешил скачивание'
                    : 'Скачивание разрешено'
                  : 'Только просмотр'
              }}
            </p>
          </template>
          <p v-else class="mt-2 text-[13px] leading-relaxed whitespace-pre-line text-subtle">
            Файл не загружен
          </p>
        </UCard>
        <UCard as="section">
          <h2 class="mb-4 text-xl font-bold tracking-tight">Обучение</h2>
          <dl
            class="grid grid-cols-[auto_1fr] gap-3 text-[13px] text-subtle [&>dd]:text-right [&>dd]:font-semibold [&>dd]:text-ink"
          >
            <dt>Направление</dt>
            <dd>{{ s.program }}</dd>
            <dt>Курс</dt>
            <dd>{{ s.course }} курс</dd>
            <dt>Группа</dt>
            <dd>{{ s.study_group }}</dd>
          </dl>
        </UCard>
      </aside>
    </div>
  </template>
  <USkeleton v-else-if="status === 'pending'" class="h-48" />
  <UEmpty v-else title="Профиль недоступен" icon="i-lucide-user-x" />
</template>
