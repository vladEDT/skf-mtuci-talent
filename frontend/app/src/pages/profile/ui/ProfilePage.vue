<script setup lang="ts">
import { useSession } from '@/entities/session';
import { AccountSettings } from '@/features/account-settings';

import StaffProfile from './StaffProfile.vue';

const session = useSession();
const account = computed(() => session.user);
</script>
<template>
  <StaffProfile v-if="session.staff" />
  <UCard
    v-else-if="account && !session.unlocked"
    as="section"
    class="mx-auto my-1 max-w-[42rem] sm:my-8"
    :ui="{ body: 'p-5 sm:p-10' }"
  >
    <UIcon
      class="mb-5 size-11 shrink-0 text-primary"
      :name="account.archived ? 'i-lucide-archive' : 'i-lucide-contact-round'"
    />
    <div class="flex items-center gap-2">
      <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
        {{ account.archived ? 'Анкета в архиве' : 'Мой профиль' }}
      </h1>
      <UPopover
        v-if="!account.archived"
        :content="{ collisionPadding: 16 }"
        :ui="{ content: 'max-w-[min(19rem,85vw)] rounded-xl p-4 text-sm leading-6' }"
      >
        <UTooltip text="Когда откроются разделы?"
          ><UButton
            icon="i-lucide-circle-help"
            variant="ghost"
            aria-label="Когда откроются разделы?"
        /></UTooltip>
        <template #content
          >После одобрения анкеты появятся обзор, аналитика и отклики. Если проверка отключена,
          доступ откроется сразу после сохранения.</template
        >
      </UPopover>
    </div>
    <UAlert
      v-if="!account.archived && account.profile_status === 'pending'"
      class="mt-4"
      variant="soft"
      icon="i-lucide-clock-3"
      title="Анкета на модерации"
      description="После одобрения откроются остальные разделы. Результат проверки придёт на почту."
    />
    <UAlert
      v-else-if="!account.archived && account.profile_status === 'rejected'"
      color="error"
      class="mt-4"
      variant="soft"
      icon="i-lucide-message-square-warning"
      title="Нужно исправить анкету"
      :description="account.profile_reason || 'Внесите исправления и отправьте анкету повторно.'"
    />

    <p
      v-if="!account.profile_id || account.archived"
      class="mt-3 text-sm leading-relaxed text-subtle"
    >
      {{
        account.archived
          ? 'Для восстановления анкеты обратитесь к сотруднику университета.'
          : 'Расскажите о навыках, проектах и достижениях. Подготовьте резюме в PDF до 5 МБ. После одобрения откроются остальные разделы.'
      }}
    </p>
    <UButton
      v-if="!account.archived"
      size="lg"
      :to="account.profile_id ? '/students/' + account.profile_id + '/edit' : '/new'"
      class="mt-6 max-sm:w-full"
      ><UIcon
        class="size-4 shrink-0"
        :name="account.profile_id ? 'i-lucide-pencil' : 'i-lucide-plus'"
      />{{
        account.profile_status === 'rejected'
          ? 'Исправить анкету'
          : account.profile_id
            ? 'Редактировать анкету'
            : 'Заполнить профиль'
      }}</UButton
    >
    <AccountSettings class="mt-6 border-t border-stroke pt-6" />
  </UCard>
</template>
