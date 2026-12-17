<script setup lang="ts">
import { useSession } from '@/entities/session';

const session = useSession();
const account = session.user;
</script>
<template>
  <section v-if="account && (!account.profile_id || account.archived)" class="panel welcome">
    <UIcon :name="account.archived ? 'i-lucide-archive' : 'i-lucide-contact-round'" />
    <h1>{{ account.archived ? 'Анкета в архиве' : 'Мой профиль' }}</h1>
    <p>{{ account.email }}</p>
    <p>
      {{
        account.archived
          ? 'Для восстановления анкеты обратитесь к сотруднику университета.'
          : 'Расскажите о навыках, проектах и достижениях. Подготовьте резюме в PDF до 5 МБ. После сохранения анкету увидят сотрудники университета.'
      }}
    </p>
    <NuxtLink v-if="!account.archived" to="/new" class="btn primary"
      ><UIcon name="i-lucide-plus" />Заполнить профиль</NuxtLink
    >
  </section>
</template>
