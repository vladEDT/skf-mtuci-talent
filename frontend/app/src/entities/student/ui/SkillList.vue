<script setup lang="ts">
import type { SkillListProps } from '../model/SkillList';

defineProps<SkillListProps>();
</script>
<template>
  <div class="tags">
    <span v-for="item in items" :key="item" :class="{ hit: highlight.includes(item) }">{{
      item
    }}</span>
  </div>
</template>
