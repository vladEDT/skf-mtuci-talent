<script setup lang="ts">
import { useSessionControls } from '@/entities/session';

const adminUrl = useRuntimeConfig().public.adminUrl;
const { session, logout, failed } = useSessionControls();
</script>
<template>
  <div>
    <header class="site-header">
      <div class="wrap line navigation">
        <NuxtLink
          :to="session.user ? session.home : '/login'"
          class="brand line"
          aria-label="Талант СКФ МТУСИ — главная"
        >
          <img src="/brand/talent-light.svg" alt="Талант СКФ МТУСИ" width="146" height="42" />
        </NuxtLink>
        <nav v-if="session.user" aria-label="Основная навигация" class="line">
          <template v-if="session.staff">
            <NuxtLink to="/" aria-label="Каталог" class="btn" exact-active-class="muted"
              ><UIcon name="i-lucide-layout-grid" />Каталог</NuxtLink
            >
            <NuxtLink to="/shortlists" aria-label="Подборки" class="btn" exact-active-class="muted"
              ><UIcon name="i-lucide-folders" />Подборки</NuxtLink
            >
            <a :href="adminUrl" class="btn" aria-label="Админка" target="_blank" rel="noopener"
              ><UIcon name="i-lucide-panels-top-left" />Админка<UIcon
                class="external"
                name="i-lucide-arrow-up-right"
            /></a>
          </template>
          <NuxtLink v-else to="/profile" aria-label="Мой профиль" class="btn muted"
            ><UIcon name="i-lucide-user-round" />Мой профиль</NuxtLink
          >
        </nav>
        <div v-if="session.user" class="account line">
          <div class="identity">
            <strong>{{ session.staff ? 'Сотрудник' : 'Студент' }}</strong
            ><span :title="session.user.email">{{ session.user.email }}</span>
          </div>
          <button class="btn" title="Выйти" aria-label="Выйти" @click="logout">
            <UIcon name="i-lucide-log-out" />Выйти
          </button>
        </div>
      </div>
    </header>
    <main class="wrap">
      <p v-if="failed" role="alert">Не удалось выйти. Попробуйте ещё раз.</p>
      <slot />
    </main>
  </div>
</template>

<style scoped>
.site-header {
  position: sticky;
  top: 0;
  z-index: 25;
  background: linear-gradient(112deg, #30206d, #442c91);
  box-shadow: 0 3px 14px #21125214;
  color: white;
}
.navigation {
  min-height: 76px;
  gap: 16px;
}
.brand {
  flex-shrink: 0;
}
.brand img {
  width: 146px;
  height: auto;
}
nav {
  gap: 5px;
}
.site-header .btn {
  color: #f4f1ff;
  min-height: 42px;
  padding-inline: 14px;
}
.site-header .btn.muted {
  background-color: #ffffff21;
  color: white;
  box-shadow: inset 0 0 0 1px #ffffff18;
}
.site-header .btn:focus-visible {
  outline-color: white;
}
@media (hover: hover) and (pointer: fine) {
  .site-header .btn:not(.primary):not(:disabled):hover {
    color: white;
    background-color: #ffffff30;
  }
}
.external {
  font-size: 14px;
}
.account {
  gap: 18px;
}
.identity {
  text-align: right;
  font-size: 12px;
}
.identity span {
  display: block;
  color: #ded6ff;
  font-size: 11px;
  max-width: 18ch;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}
.account .btn {
  font-size: 0;
  gap: 0;
  padding: 0;
  width: 42px;
  background: #ffffff10;
}
.account .iconify {
  font-size: 20px;
}
@media (max-width: 970px) {
  .identity {
    display: none;
  }
  .navigation {
    min-height: 68px;
    gap: 8px;
  }
  .site-header nav .btn {
    padding-inline: 10px;
  }
}
@media (max-width: 760px) {
  .navigation {
    min-height: 62px;
    gap: 4px;
  }
  nav {
    margin-left: auto;
    gap: 2px;
  }
  .site-header nav .btn {
    font-size: 0;
    padding: 0;
    width: 40px;
    gap: 0;
  }
  nav .iconify {
    font-size: 20px;
  }
  .external {
    display: none;
  }
  .brand img {
    width: 119px;
  }
}
@media (max-width: 410px) {
  .brand img {
    width: 108px;
  }
  .site-header nav .btn,
  .account .btn {
    width: 36px;
    min-height: 38px;
  }
}
</style>
