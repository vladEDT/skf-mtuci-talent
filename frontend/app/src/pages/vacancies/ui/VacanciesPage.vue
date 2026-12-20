<script setup lang="ts">
import { formatLabels, formats, kindLabels, kinds } from '@/entities/vacancy';
import { ConfirmDialog } from '@/shared/ui/confirm-dialog';
import { FloatAutocomplete } from '@/shared/ui/float-autocomplete';
import { FloatInput } from '@/shared/ui/float-input';
import { FloatMultiSelect, FloatSelect } from '@/shared/ui/float-select';
import { PageHero } from '@/shared/ui/page-hero';
import { SearchInput } from '@/shared/ui/search-input';

import { useApplication } from '../composables/useApplication';
import { useVacancies } from '../composables/useVacancies';
import { studentTabs, tabs } from '../model/types';
import SkillMatch from './SkillMatch.vue';
import VacancyCard from './VacancyCard.vue';
import VacancySkeleton from './VacancySkeleton.vue';

const {
  manager,
  logo,
  removeLogo,
  toggleLogoRemoval,
  warning,
  suggestSkills,
  query,
  format,
  kind,
  tab,
  page,
  filtered,
  request,
  selected,
  editing,
  detail,
  confirming,
  saving,
  errors,
  form,
  reset,
  show,
  edit,
  confirmRemoval,
  remove,
  save,
} = useVacancies();
const { data, status, refresh } = request;
const { applying, message, failure, apply } = useApplication(selected, detail, refresh);
</script>
<template>
  <PageHero>
    <div class="flex flex-wrap items-center justify-between gap-5">
      <div class="min-w-0 flex-1 basis-96">
        <p class="mb-2 text-xs font-bold tracking-widest text-violet-200 uppercase">
          Центр карьеры
        </p>
        <h1 class="text-2xl font-bold tracking-tight sm:text-4xl">Вакансии и стажировки</h1>
        <p class="mt-2 text-sm leading-6 text-violet-100">
          {{
            manager
              ? 'Публикуйте предложения компаний и управляйте черновиками.'
              : 'Найдите работу или стажировку и отправьте анкету в центр карьеры.'
          }}
        </p>
      </div>
      <UButton
        v-if="manager"
        size="lg"
        icon="i-lucide-plus"
        variant="outline"
        class="max-sm:w-full"
        @click="edit()"
        >Добавить вакансию</UButton
      >
    </div>
    <SearchInput
      v-model="query"
      label="Должность, компания, город или навык"
      compact-label="Поиск вакансий"
    />
  </PageHero>
  <UAlert
    v-if="manager && data?.show_vacancies === false"
    class="mt-5"
    icon="i-lucide-eye-off"
    color="warning"
    variant="subtle"
    title="Раздел вакансий скрыт от студентов"
    description="Администратор отключил раздел в настройках. Можно работать с вакансиями и ранее полученными откликами."
  />
  <div class="my-6 flex flex-wrap items-center gap-3">
    <UTabs
      v-model="tab"
      :items="manager ? tabs : studentTabs"
      aria-label="Раздел вакансий"
      :content="false"
      class="max-w-full"
    />
    <div class="grid w-full gap-3 sm:grid-cols-2 md:ml-auto md:w-auto md:grid-cols-[230px_200px]">
      <FloatMultiSelect v-model="kind" label="Занятость" :items="kinds" clearable />
      <FloatMultiSelect v-model="format" label="Формат работы" :items="formats" clearable />
    </div>
    <UButton v-if="filtered" icon="i-lucide-x" variant="ghost" @click="reset">Сбросить</UButton>
  </div>
  <VacancySkeleton v-if="status === 'pending'" />
  <UAlert v-else-if="status === 'error'" color="error" title="Не удалось загрузить вакансии"
    ><template #actions
      ><UButton variant="soft" @click="refresh()">Повторить</UButton></template
    ></UAlert
  >
  <template v-else-if="data?.data.length">
    <div class="mb-4 text-sm font-semibold text-subtle" aria-live="polite">
      Найдено · {{ data.total }}
    </div>
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
      <VacancyCard
        v-for="job in data.data"
        :key="job.id"
        :job="job"
        :manager="manager"
        @open="show(job)"
        @edit="edit(job)"
        @remove="confirmRemoval(job)"
      />
    </div>
    <UPagination
      v-if="data.total > 9"
      v-model:page="page"
      :items-per-page="9"
      :total="data.total"
      class="mt-7 flex justify-center"
    />
  </template>
  <UCard v-else class="text-center"
    ><div class="mx-auto max-w-md py-10">
      <div
        class="mx-auto mb-4 grid size-16 place-items-center rounded-2xl bg-violet-100 text-primary"
      >
        <UIcon class="size-8" name="i-lucide-briefcase-business" />
      </div>
      <h2 class="text-xl font-bold">
        {{
          filtered
            ? 'Ничего не найдено'
            : tab === 'recommended'
              ? 'Пока нет совпадений'
              : tab === 'draft'
                ? 'Черновиков пока нет'
                : 'Пока нет открытых вакансий'
        }}
      </h2>
      <p class="mt-2 text-sm leading-6 text-subtle">
        {{
          filtered
            ? 'Попробуйте изменить запрос или сбросить фильтры.'
            : tab === 'recommended'
              ? 'Добавьте в профиль навыки и инструменты. Здесь появятся вакансии, для которых подходит хотя бы один из них.'
              : manager
                ? 'Создайте объявление и сохраните его как черновик или сразу опубликуйте.'
                : 'Здесь появятся предложения от компаний, как только центр карьеры их опубликует.'
        }}
      </p>
      <UButton v-if="!filtered && tab === 'recommended'" to="/profile" class="mt-4" variant="soft"
        >Мой профиль</UButton
      >
      <UButton v-if="filtered" class="mt-4" variant="soft" @click="reset">Сбросить фильтры</UButton>
    </div></UCard
  >
  <UModal
    v-model:open="detail"
    :dismissible="!applying"
    :close="!applying"
    :title="selected?.title"
    :description="selected?.company"
    :ui="{ content: 'sm:max-w-2xl wrap-anywhere' }"
    close-label="Закрыть"
  >
    <template #body
      ><div v-if="selected" class="space-y-5 wrap-anywhere">
        <img
          v-if="selected.logo"
          :src="selected.logo"
          alt=""
          class="size-16 rounded-2xl object-contain ring-1 ring-stroke"
        />
        <div class="flex flex-wrap gap-2">
          <UBadge variant="soft">{{ kindLabels[selected.kind] }}</UBadge
          ><UBadge variant="soft">{{ formatLabels[selected.format] }}</UBadge
          ><UBadge v-if="selected.city" variant="subtle" color="neutral">{{
            selected.city
          }}</UBadge>
        </div>
        <p class="text-lg font-bold text-primary">
          {{ selected.salary || 'Оплата по договорённости' }}
        </p>
        <SkillMatch v-if="selected.match" :match="selected.match" />
        <div v-else-if="selected.required_skills.length">
          <h3 class="mb-2 text-sm font-bold">Требуемые навыки</h3>
          <div class="flex flex-wrap gap-1">
            <UBadge
              v-for="skill in selected.required_skills"
              :key="skill"
              variant="soft"
              class="max-w-full wrap-anywhere whitespace-normal"
              >{{ skill }}</UBadge
            >
          </div>
        </div>
        <p class="text-sm leading-7 whitespace-pre-line">{{ selected.description }}</p>
      </div></template
    >
    <template #footer>
      <div v-if="selected" class="w-full space-y-4">
        <div v-if="!manager">
          <UAlert
            v-if="selected.applied"
            title="Отклик отправлен"
            description="Ваша анкета передана в центр карьеры."
            color="success"
            variant="subtle"
            icon="i-lucide-circle-check"
          />
          <UAlert
            v-else-if="!data?.can_apply"
            title="Нужна подтверждённая анкета"
            description="Заполните профиль и дождитесь одобрения, чтобы откликнуться."
            icon="i-lucide-user-round"
          />
          <template v-else>
            <UFormField name="message" :hint="message.length + ' / 1000'">
              <FloatInput
                v-model="message"
                label="Сообщение (необязательно)"
                :rows="3"
                maxlength="1000"
                :disabled="applying"
              />
            </UFormField>
            <p class="mt-2 text-xs leading-5 text-subtle">
              Сотрудники центра карьеры увидят вашу анкету и сообщение. Можно оставить контакт для
              связи.
            </p>
          </template>
          <p v-if="failure" role="alert" class="mt-2 text-sm text-error">{{ failure }}</p>
        </div>
        <div class="flex flex-wrap items-center justify-between gap-3">
          <UButton
            v-if="selected.url"
            :to="selected.url"
            target="_blank"
            rel="noopener noreferrer"
            external
            variant="link"
            trailing-icon="i-lucide-arrow-up-right"
            >Сайт работодателя</UButton
          >
          <UButton
            v-if="manager"
            :to="'/vacancies/' + selected.id + '/applications'"
            icon="i-lucide-users"
            >Отклики · {{ selected.applications_count }}</UButton
          >
          <UButton
            v-else-if="selected.applied"
            to="/applications"
            trailing-icon="i-lucide-arrow-right"
            >Мои отклики</UButton
          >
          <UButton
            v-else-if="data?.can_apply"
            class="ml-auto"
            size="lg"
            :loading="applying"
            icon="i-lucide-send"
            @click="apply"
            >Откликнуться</UButton
          >
          <UButton v-else-if="!selected.applied" to="/profile">Мой профиль</UButton>
        </div>
      </div></template
    >
  </UModal>
  <template v-if="manager">
    <UModal
      v-model:open="editing"
      :title="selected ? 'Редактирование вакансии' : 'Новая вакансия'"
      :dismissible="!saving"
      :ui="{ content: 'sm:max-w-2xl' }"
      close-label="Закрыть"
    >
      <template #body>
        <UForm id="vacancy" :state="form" class="grid gap-4 sm:grid-cols-2" @submit="save">
          <UFormField
            name="logo"
            label="Логотип компании"
            :error="errors.logo?.[0]"
            class="sm:col-span-2"
          >
            <div class="flex flex-wrap items-center gap-3">
              <img
                v-if="selected?.logo && !removeLogo && !logo"
                :src="selected.logo"
                alt="Текущий логотип"
                class="size-16 rounded-2xl bg-white object-contain ring-1 ring-stroke"
              />
              <UFileUpload
                v-model="logo"
                accept="image/png,image/jpeg,image/webp"
                class="min-w-0 flex-1 basis-52"
                icon="i-lucide-image-plus"
                :label="selected?.logo && !removeLogo ? 'Заменить логотип' : 'Загрузить логотип'"
                description="JPG, PNG или WebP до 2 МБ"
                :disabled="saving"
              />
            </div>
            <UButton
              v-if="selected?.logo && !logo"
              type="button"
              class="mt-1"
              variant="link"
              :disabled="saving"
              :color="removeLogo ? 'primary' : 'error'"
              @click="toggleLogoRemoval"
              >{{ removeLogo ? 'Вернуть логотип' : 'Убрать логотип' }}</UButton
            >
          </UFormField>
          <UFormField name="title" class="sm:col-span-2" :error="errors.title?.[0]"
            ><FloatInput v-model="form.title" required label="Название вакансии" maxlength="140"
          /></UFormField>
          <UFormField name="company" :error="errors.company?.[0]"
            ><FloatInput v-model="form.company" required label="Компания" maxlength="120"
          /></UFormField>
          <UFormField name="city" :error="errors.city?.[0]"
            ><FloatInput v-model="form.city" label="Город" maxlength="100"
          /></UFormField>
          <UFormField name="kind" :error="errors.kind?.[0]"
            ><FloatSelect v-model="form.kind" required label="Занятость" :items="kinds"
          /></UFormField>
          <UFormField name="format" :error="errors.format?.[0]"
            ><FloatSelect v-model="form.format" required label="Формат работы" :items="formats"
          /></UFormField>
          <UFormField name="salary" class="sm:col-span-2" :error="errors.salary?.[0]"
            ><FloatInput
              v-model="form.salary"
              label="Оплата, например от 60 000 ₽ в месяц"
              maxlength="80"
          /></UFormField>
          <UFormField
            name="skill_names"
            class="sm:col-span-2"
            :error="errors.skill_names?.[0] || warning"
            help="Enter, Tab или запятая добавляют навык. По этому списку работает автоподбор."
          >
            <FloatAutocomplete
              v-model="form.skill_names"
              multiple
              label="Требуемые навыки"
              :maxlength="3000"
              :load="suggestSkills"
              @warning="warning = $event"
            />
          </UFormField>
          <UFormField name="description" class="sm:col-span-2" :error="errors.description?.[0]"
            ><FloatInput
              v-model="form.description"
              required
              label="Задачи, требования и условия"
              :rows="5"
              maxlength="5000"
          /></UFormField>
          <UFormField name="url" class="sm:col-span-2" :error="errors.url?.[0]"
            ><FloatInput
              v-model="form.url"
              label="Сайт работодателя (необязательно)"
              maxlength="1000"
              type="url"
          /></UFormField>
          <USwitch
            v-model="form.published"
            label="Опубликовать"
            class="sm:col-span-2"
            :description="
              form.published
                ? 'Вакансия будет в списке опубликованных.'
                : 'Черновик доступен только сотрудникам с правом управления.'
            "
          />
          <UCheckbox
            v-model="form.visible_to_students"
            class="sm:col-span-2"
            label="Показывать студентам"
            :description="
              data?.show_vacancies === false
                ? 'Сейчас администратор скрыл весь раздел. Выбор сохранится до его включения.'
                : !form.published
                  ? 'Настройка вступит в силу после публикации.'
                  : form.visible_to_students
                    ? 'Студенты смогут найти вакансию и отправить отклик.'
                    : 'Вакансия будет доступна только сотрудникам с правом управления.'
            "
          />
        </UForm>
      </template>
      <template #footer
        ><div class="flex w-full flex-wrap justify-end gap-2">
          <UButton variant="outline" :disabled="saving" @click="editing = false">Отмена</UButton
          ><UButton form="vacancy" type="submit" :loading="saving">{{
            form.published
              ? selected?.published_at
                ? 'Сохранить изменения'
                : 'Опубликовать'
              : selected?.published_at
                ? 'Снять с публикации'
                : 'Сохранить черновик'
          }}</UButton>
        </div></template
      >
    </UModal>
    <ConfirmDialog
      v-model:open="confirming"
      title="Удалить вакансию?"
      :description="
        '«' + selected?.title + '» будет удалена вместе со всеми откликами. Восстановить их нельзя.'
      "
      confirm="Удалить"
      @confirm="remove"
    />
  </template>
</template>
