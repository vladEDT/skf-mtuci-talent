<script setup lang="ts">
import type { FileInputProps } from './types';

import { formatFileSize } from '@/shared/lib/formatFileSize';

const props = defineProps<FileInputProps>();
const emit = defineEmits<{ remove: [] }>();
const file = defineModel<File | null>();
const diploma = computed(() => props.kind === 'diploma');
const name = computed(() => file.value?.name || props.current);
const parts = computed(() => name.value?.split(/(?<=_)/));
const format = computed(() => name.value?.match(/\.(pdf|jpg|jpeg|png|webp)$/i)?.[1]?.toUpperCase());
const removable = computed(() => !!file.value || (diploma.value && !!props.current));
</script>
<template>
  <div class="relative min-w-0">
    <UFileUpload
      v-model="file"
      :accept="diploma ? '.pdf,.jpg,.jpeg,.png,.webp' : '.pdf,application/pdf'"
      :preview="false"
      :file-image="false"
      :ui="{
        base: ['bg-white p-3', name && 'border-solid', removable && 'pe-13'],
        wrapper: 'grid grid-cols-[auto_minmax(0,1fr)] items-center gap-x-3 p-0 text-start',
        label: 'mt-0 text-sm/5 wrap-anywhere',
        description: 'mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs/4',
      }"
    >
      <template #leading>
        <span
          class="row-span-2 grid size-10 shrink-0 place-items-center rounded-xl bg-lilac text-primary"
        >
          <UIcon
            :name="
              !name
                ? 'i-lucide-upload'
                : format && format !== 'PDF'
                  ? 'i-lucide-file-image'
                  : 'i-lucide-file-text'
            "
            class="size-5"
          />
        </span>
      </template>
      <template #label>
        <template v-if="name">
          <template v-for="(part, index) in parts" :key="index"
            ><wbr v-if="index" />{{ part }}</template
          >
        </template>
        <template v-else>{{ diploma ? 'Прикрепить диплом' : 'Загрузить резюме' }}</template>
      </template>
      <template #description>
        <template v-if="name">
          <span>{{
            [format, file ? formatFileSize(file.size) : 'Сохранено'].filter(Boolean).join(' · ')
          }}</span>
          <span class="font-semibold text-primary">Заменить</span>
        </template>
        <template v-else>{{ diploma ? 'PDF, JPG, PNG или WebP' : 'PDF' }} до 5 МБ</template>
      </template>
    </UFileUpload>
    <UButton
      v-if="removable"
      class="absolute end-1.5 top-1/2 size-10 -translate-y-1/2"
      type="button"
      variant="ghost"
      :icon="file ? 'i-lucide-x' : 'i-lucide-trash-2'"
      :aria-label="file ? (current ? 'Отменить замену' : 'Убрать файл') : 'Убрать диплом'"
      @click="file ? (file = null) : emit('remove')"
    />
  </div>
</template>
