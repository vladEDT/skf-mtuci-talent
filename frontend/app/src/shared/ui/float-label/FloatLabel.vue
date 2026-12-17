<script setup lang="ts">
import type { FloatLabelProps } from './types';

defineProps<FloatLabelProps>();
</script>
<template>
  <label class="float-caption" :class="{ raised }" :for="htmlFor"><slot /></label>
</template>
