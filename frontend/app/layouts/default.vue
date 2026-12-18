<script setup lang="ts">
import { useSessionControls } from '@/entities/session';
import { inverseButton } from '@/shared/config/components-configs';

const adminUrl = useRuntimeConfig().public.adminUrl;
const { session, logout, failed } = useSessionControls();
</script>
<template>
  <div>
    <header class="sticky top-0 z-30 bg-linear-[112deg,#30206d,#442c91] text-white shadow-md">
      <UContainer class="flex min-h-16 items-center justify-between gap-1 md:gap-3 lg:min-h-19">
        <NuxtLink
          :to="session.user ? session.home : '/login'"
          class="shrink-0 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4"
          aria-label="Талант СКФ МТУСИ — главная"
          ><img
            class="w-27 min-[411px]:w-30 md:w-36"
            src="/brand/talent-light.svg"
            alt="Талант СКФ МТУСИ"
            width="146"
            height="42"
        /></NuxtLink>
        <nav
          v-if="session.user"
          aria-label="Основная навигация"
          class="flex gap-0.5 max-md:ml-auto md:gap-1 [&>a]:min-h-10 max-md:[&>a]:w-9 max-md:[&>a]:gap-0 max-md:[&>a]:p-0 md:[&>a]:px-3"
        >
          <template v-if="session.staff">
            <UButton
              to="/"
              exact
              v-bind="inverseButton"
              aria-label="Каталог"
              active-class="bg-white/15 ring-1 ring-white/10"
              icon="i-lucide-layout-grid"
              ><span class="max-md:sr-only">Каталог</span></UButton
            >
            <UButton
              to="/shortlists"
              v-bind="inverseButton"
              aria-label="Подборки"
              active-class="bg-white/15 ring-1 ring-white/10"
              icon="i-lucide-folders"
              ><span class="max-md:sr-only">Подборки</span></UButton
            >
            <UButton
              :to="adminUrl"
              external
              target="_blank"
              rel="noopener"
              v-bind="inverseButton"
              aria-label="Админка"
              icon="i-lucide-panels-top-left"
              ><span class="max-md:sr-only">Админка</span
              ><UIcon class="hidden size-4 shrink-0 md:block" name="i-lucide-arrow-up-right"
            /></UButton>
          </template>
          <UButton
            v-else
            to="/profile"
            v-bind="inverseButton"
            class="bg-white/15"
            aria-label="Мой профиль"
            icon="i-lucide-user-round"
            ><span class="max-md:sr-only">Мой профиль</span></UButton
          >
        </nav>
        <div v-if="session.user" class="flex items-center gap-4">
          <div class="hidden text-right text-xs lg:block">
            <strong>{{ session.staff ? 'Сотрудник' : 'Студент' }}</strong
            ><span
              class="block max-w-[18ch] truncate text-[11px] text-violet-100"
              :title="session.user.email"
              >{{ session.user.email }}</span
            >
          </div>
          <UButton
            v-bind="inverseButton"
            class="h-10 w-9 bg-white/10 sm:w-10"
            icon="i-lucide-log-out"
            title="Выйти"
            aria-label="Выйти"
            @click="logout"
          />
        </div>
      </UContainer>
    </header>
    <UContainer as="main" class="pt-5 pb-16 sm:pt-8">
      <UAlert
        v-if="failed"
        class="mb-4"
        variant="soft"
        color="error"
        title="Не удалось выйти. Попробуйте ещё раз."
      />
      <slot />
    </UContainer>
  </div>
</template>
