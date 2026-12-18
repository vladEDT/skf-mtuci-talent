<script setup lang="ts">
import { useSession } from '@/entities/session';

const session = useSession();
const account = session.user;
</script>
<template>
  <UCard
    v-if="account && (!account.profile_id || account.archived)"
    as="section"
    class="mx-auto my-10 max-w-2xl"
    :ui="{ body: 'p-6 sm:p-10' }"
  >
    <UIcon
      class="mb-6 size-11 shrink-0 text-primary"
      :name="account.archived ? 'i-lucide-archive' : 'i-lucide-contact-round'"
    />
    <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
      {{ account.archived ? 'Анкета в архиве' : 'Мой профиль' }}
    </h1>
    <p class="mt-3 text-sm leading-relaxed text-subtle">{{ account.email }}</p>
    <p class="mt-3 text-sm leading-relaxed text-subtle">
      {{
        account.archived
          ? 'Для восстановления анкеты обратитесь к сотруднику университета.'
          : 'Расскажите о навыках, проектах и достижениях. Подготовьте резюме в PDF до 5 МБ. После сохранения анкету увидят сотрудники университета.'
      }}
    </p>
    <UButton v-if="!account.archived" size="lg" to="/new" class="mt-6"
      ><UIcon class="size-4 shrink-0" name="i-lucide-plus" />Заполнить профиль</UButton
    >
  </UCard>
</template>
