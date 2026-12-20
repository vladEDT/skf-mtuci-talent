<script setup lang="ts">
import { inverseButton } from '@/shared/config/components-configs';

import { useHeader } from '../composables/useHeader';
import { useInbox } from '../composables/useInbox';
import InboxBell from './InboxBell.vue';

const { session, links, expanded, desktop, close } = useHeader();
const inbox = useInbox();
const { unread } = inbox;
</script>
<template>
  <header
    v-if="session.user && session.unlocked"
    class="sticky top-0 z-30 bg-linear-[112deg,#30206d,#442c91] text-white shadow-[0_3px_15px_#2718581a]"
  >
    <UContainer class="flex min-h-16 items-center justify-between gap-3 lg:min-h-19">
      <NuxtLink
        :to="session.home"
        class="shrink-0 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4"
        aria-label="Талант СКФ МТУСИ — главная"
        ><img
          class="w-32 lg:w-36"
          src="/brand/talent-light.svg"
          alt="Талант СКФ МТУСИ"
          width="146"
          height="42"
      /></NuxtLink>
      <template v-if="desktop">
        <nav class="flex items-center gap-1" aria-label="Основная навигация">
          <UButton
            v-for="link in links"
            :key="link.to"
            :to="link.to"
            :external="link.external"
            :target="link.external ? '_blank' : undefined"
            rel="noopener"
            :exact="link.to === '/'"
            v-bind="inverseButton"
            class="min-h-11 px-3 max-xl:px-2"
            active-class="bg-white/15 ring-1 ring-white/15"
            :icon="link.icon"
            >{{ link.label }}</UButton
          >
        </nav>
        <div class="flex items-center gap-2">
          <InboxBell :inbox="inbox" />
          <NuxtLink
            to="/profile"
            aria-label="Мой профиль"
            class="flex min-h-11 items-center gap-2 rounded-full p-1 transition-colors hover:bg-white/15 focus-visible:outline-2 xl:pr-3"
          >
            <UAvatar
              :src="session.user.avatar || undefined"
              :alt="session.displayName"
              class="size-9 ring-1 ring-white/25"
            />
            <span class="hidden max-w-36 truncate text-sm font-bold xl:block">{{
              session.displayName
            }}</span>
          </NuxtLink>
        </div></template
      >
      <USlideover
        v-else
        v-model:open="expanded"
        title="Меню"
        close-label="Закрыть меню"
        :ui="{
          content: 'w-[min(92vw,24rem)] bg-white',
          header: 'min-h-16 border-b border-stroke px-5',
          body: 'flex flex-col gap-5 p-5 pb-[max(1.25rem,env(safe-area-inset-bottom))]',
          title: 'text-xl font-bold text-ink',
        }"
      >
        <UButton
          v-bind="inverseButton"
          icon="i-lucide-menu"
          aria-label="Открыть меню"
          class="relative size-11 bg-white/10 [&>span]:size-6"
        >
          <i
            v-if="unread"
            class="absolute top-2 right-2 size-2 rounded-full bg-rose-400 ring-2 ring-primary"
        /></UButton>
        <template #body>
          <div class="flex items-center gap-3 rounded-2xl bg-canvas p-3">
            <NuxtLink to="/profile" class="flex min-w-0 flex-1 items-center gap-3" @click="close">
              <UAvatar
                :src="session.user.avatar || undefined"
                :alt="session.displayName"
                class="size-11"
              />
              <div class="min-w-0">
                <p class="truncate text-sm font-bold text-ink">{{ session.displayName }}</p>
                <p class="mt-1 flex items-center gap-1 text-xs text-primary">
                  Мой профиль <UIcon name="i-lucide-arrow-right" class="size-3.5" />
                </p>
              </div> </NuxtLink
            ><InboxBell :inbox="inbox" mobile />
          </div>
          <nav class="grid gap-1" aria-label="Мобильная навигация">
            <UButton
              v-for="link in links"
              :key="link.to"
              :to="link.to"
              :external="link.external"
              :target="link.external ? '_blank' : undefined"
              rel="noopener"
              :exact="link.to === '/'"
              variant="ghost"
              class="min-h-13 justify-start gap-3 rounded-xl px-4 text-base font-semibold text-ink"
              active-class="bg-lilac text-primary"
              :icon="link.icon"
              :trailing-icon="link.external ? 'i-lucide-arrow-up-right' : undefined"
              @click="close"
              >{{ link.label }}</UButton
            >
          </nav>
          <p class="mt-auto border-t border-stroke pt-5 text-xs font-medium text-subtle">
            Талант СКФ МТУСИ · {{ session.staff ? 'Сотрудник' : 'Студент' }}
          </p>
        </template>
      </USlideover>
    </UContainer>
  </header>
</template>
