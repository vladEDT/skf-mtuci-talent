<script setup lang="ts">
import type { SkillListProps } from '../model/SkillList';

defineProps<SkillListProps>();
</script>
<template>
  <div class="flex flex-wrap gap-1.5">
    <UBadge
      v-for="item in items"
      :key="item"
      variant="soft"
      :color="highlight.includes(item) ? 'primary' : 'neutral'"
      >{{ item }}</UBadge
    >
  </div>
</template>
