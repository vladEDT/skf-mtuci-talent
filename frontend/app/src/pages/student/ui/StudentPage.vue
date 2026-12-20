<script setup lang="ts">
import type { StudentPageProps } from '../model/review';

import { jobLabels } from '@/entities/student';
import { AccountSettings } from '@/features/account-settings';
import { StudentDocument } from '@/features/student-document';
import { PageHero } from '@/shared/ui/page-hero';

import { useGeneratedResume } from '../composables/useGeneratedResume';
import { useReviewDecision } from '../composables/useReviewDecision';
import { useStudentPage } from '../composables/useStudentPage';
import PortfolioItem from './PortfolioItem.vue';
import PortfolioSection from './PortfolioSection.vue';
import ProfileSkeleton from './ProfileSkeleton.vue';
import WorkItem from './WorkItem.vue';

const { generating, contact, generate } = useGeneratedResume();
const props = defineProps<StudentPageProps>();
const { rejecting, form, busy, failure, stale, validate, decide } = useReviewDecision();
const {
  backToQueue,
  labels,
  badges,
  explanation,
  session,
  shared,
  fromList,
  id,
  request,
  matched,
  coverage,
  competencies,
  achievements,
  experience,
  period,
} = useStudentPage(props.review);
const { data: s, status } = request;
</script>
<template>
  <UButton
    v-if="session.staff"
    class="mb-5"
    variant="link"
    icon="i-lucide-arrow-left"
    :to="
      review
        ? backToQueue
        : shared
          ? '/shared/' + shared
          : fromList
            ? '/shortlists?list=' + fromList
            : '/'
    "
    >{{
      review ? 'К модерации' : shared || fromList ? 'К подборке' : 'К результатам поиска'
    }}</UButton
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
            <div class="flex min-w-0 items-center gap-1.5">
              <h1 class="min-w-0 text-2xl leading-tight font-bold tracking-tight sm:text-4xl">
                {{ s.name }}
              </h1>
              <UPopover
                :content="{ collisionPadding: 16 }"
                :ui="{ content: 'max-w-[min(21rem,85vw)] rounded-xl p-4' }"
              >
                <UTooltip
                  :text="labels[s.moderation_status] + ' · ' + explanation"
                  :ui="{
                    content: 'h-auto max-w-[min(21rem,85vw)] p-3',
                    text: 'whitespace-normal wrap-anywhere leading-5',
                  }"
                >
                  <button
                    type="button"
                    class="grid size-10 shrink-0 place-items-center rounded-full transition-colors hover:bg-white/15 focus-visible:outline-2 focus-visible:outline-white"
                    :aria-label="'Статус профиля — ' + labels[s.moderation_status]"
                  >
                    <UIcon
                      :name="badges[s.moderation_status].icon"
                      class="size-7"
                      :class="badges[s.moderation_status].style"
                    />
                  </button>
                </UTooltip>
                <template #content
                  ><strong>{{ labels[s.moderation_status] }}</strong>
                  <p class="mt-1 text-sm leading-5 whitespace-pre-line wrap-anywhere text-subtle">
                    {{ explanation }}
                  </p></template
                >
              </UPopover>
            </div>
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
          <UBadge
            v-if="s.job_status"
            icon="i-lucide-briefcase-business"
            class="mt-3 gap-1.5 rounded-full bg-white/15 px-3 py-1.5 text-white"
            variant="soft"
            >{{ jobLabels[s.job_status] }}</UBadge
          >
          <div
            v-if="!review && matched.length"
            class="mt-4 flex flex-wrap items-center gap-2 text-xs"
          >
            <UIcon class="size-4 shrink-0" name="i-lucide-check" />Совпадение навыков ·
            {{ coverage.percent }}%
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
    <div v-if="review" class="mt-5">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <p
          class="min-w-0 flex-1 basis-64 text-sm leading-6 whitespace-pre-line wrap-anywhere text-subtle"
        >
          {{ explanation }}
        </p>
        <div v-if="!rejecting && !stale" class="flex flex-wrap gap-2">
          <UButton
            v-if="s.moderation_status === 'pending'"
            color="error"
            variant="soft"
            :disabled="busy"
            @click="rejecting = true"
            >Отклонить</UButton
          >
          <UButton icon="i-lucide-check" :loading="busy" @click="decide(s, 'approved')"
            >Подтвердить</UButton
          >
        </div>
      </div>
      <UForm
        v-if="rejecting && !stale"
        :state="form"
        :validate="validate"
        class="mt-4 grid gap-3"
        @submit="decide(s, 'rejected')"
      >
        <UFormField
          name="reason"
          label="Причина отклонения"
          required
          help="Студент увидит этот комментарий в своём профиле."
        >
          <UTextarea
            v-model="form.reason"
            class="w-full"
            :maxlength="500"
            placeholder="Например, уточните даты стажировки в разделе опыта работы."
          />
        </UFormField>
        <div class="flex flex-wrap gap-2">
          <UButton type="submit" color="error" :loading="busy">Отклонить анкету</UButton>
          <UButton variant="ghost" :disabled="busy" @click="rejecting = false">Отмена</UButton>
        </div>
      </UForm>
      <UAlert v-if="failure" color="error" class="mt-3" :title="failure" />
    </div>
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
            :url="project.url"
          />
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
            <StudentDocument
              v-if="event.diploma"
              :id="s.id"
              :review="review"
              :diploma="event.diploma"
            />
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
            <StudentDocument :id="s.id" :review="review" :allowed="!review && s.download_allowed" />
            <p class="mt-3 flex items-center gap-2 text-xs text-subtle">
              <UIcon
                class="size-4 shrink-0"
                :name="!review && s.download_allowed ? 'i-lucide-check' : 'i-lucide-lock'"
              />{{
                !review && s.download_allowed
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
          <div v-if="!session.staff" class="mt-5 space-y-3 border-t border-stroke pt-5">
            <h3 class="text-sm font-bold">Резюме из анкеты</h3>
            <p class="text-xs leading-5 text-subtle">
              Соберите PDF из данных профиля. Загруженный файл останется без изменений.
            </p>
            <UCheckbox v-model="contact" label="Добавить мою почту для связи" />
            <UButton
              block
              variant="soft"
              icon="i-lucide-file-down"
              :loading="generating"
              @click="generate"
              >Сформировать PDF</UButton
            >
          </div>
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
        <UCard v-if="!session.staff" as="section"><AccountSettings /></UCard>
      </aside>
    </div>
  </template>
  <ProfileSkeleton v-else-if="status === 'pending'" :editable="!session.staff" />
  <UEmpty v-else title="Профиль недоступен" icon="i-lucide-user-x" />
</template>
