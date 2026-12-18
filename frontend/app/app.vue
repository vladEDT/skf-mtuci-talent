<script setup lang="ts">
import { ru } from '@nuxt/ui/locale';
</script>
<template>
  <UApp :locale="ru">
    <NuxtLayout>
      <NuxtPage :page-key="route => route.path" />
    </NuxtLayout>
  </UApp>
</template>
