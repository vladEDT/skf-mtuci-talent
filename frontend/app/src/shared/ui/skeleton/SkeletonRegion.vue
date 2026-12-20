<script setup lang="ts">
import type { RegionProps } from './types';

defineProps<RegionProps>();
</script>
<template>
  <div role="status" class="min-w-0 motion-reduce:[&_.animate-pulse]:animate-none">
    <span class="sr-only">{{ label }}</span>
    <div aria-hidden="true" class="contents"><slot /></div>
  </div>
</template>
