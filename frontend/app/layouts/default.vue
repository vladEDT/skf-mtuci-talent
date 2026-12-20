<script setup lang="ts">
import { SiteHeader } from '@/widgets/inbox';
</script>
<template>
  <div class="min-h-dvh">
    <SiteHeader />
    <UContainer
      as="main"
      class="min-w-0 pt-5 pb-[max(3rem,env(safe-area-inset-bottom))] sm:pt-8 sm:pb-16"
      ><slot
    /></UContainer>
  </div>
</template>
