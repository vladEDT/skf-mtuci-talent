<script setup lang="ts">
import { ru } from '@nuxt/ui/locale';

import { useSessionControls } from '@/entities/session';

const adminUrl = useRuntimeConfig().public.adminUrl;
const { session, logout, failed } = useSessionControls();
</script>
<template>
  <UApp :locale="ru">
    <div class="top">
      <div class="wrap line">
        <span>Внутренний сервис</span
        ><span class="line"
          ><UIcon name="i-lucide-user-round" />{{
            session.user ? (session.staff ? 'Сотрудник университета' : 'Студент') : 'СКФ МТУСИ'
          }}</span
        >
      </div>
    </div>
    <header>
      <div class="wrap line">
        <NuxtLink :to="session.user ? session.home : '/login'" class="brand line"
          ><b><UIcon name="i-lucide-folders" /></b
          ><span>Кадровый контур<small>СКФ МТУСИ</small></span></NuxtLink
        >
        <nav v-if="session.user" class="line">
          <template v-if="session.staff">
            <NuxtLink to="/" aria-label="Каталог" class="btn" exact-active-class="muted"
              ><UIcon name="i-lucide-layout-grid" />Каталог</NuxtLink
            >
            <NuxtLink to="/shortlists" aria-label="Подборки" class="btn" exact-active-class="muted"
              ><UIcon name="i-lucide-folders" />Подборки</NuxtLink
            >
            <a :href="adminUrl" class="btn primary" target="_blank" rel="noopener"
              ><UIcon name="i-lucide-panels-top-left" />Админка<UIcon
                name="i-lucide-arrow-up-right"
            /></a>
          </template>
          <NuxtLink v-else to="/profile" aria-label="Мой профиль" class="btn muted"
            ><UIcon name="i-lucide-user-round" />Мой профиль</NuxtLink
          >
          <button class="btn" :title="session.user.email" aria-label="Выйти" @click="logout">
            <UIcon name="i-lucide-log-out" />Выйти
          </button>
        </nav>
      </div>
    </header>
    <main class="wrap">
      <p v-if="failed" role="alert">Не удалось выйти. Попробуйте ещё раз.</p>
      <NuxtPage :page-key="route => route.path" />
    </main>
  </UApp>
</template>
