<script setup lang="ts">
import type { InboxProps } from '../model/types';

import { inverseButton } from '@/shared/config/components-configs';
import { SkeletonLines, SkeletonRegion } from '@/shared/ui/skeleton';

const props = defineProps<InboxProps>();

const { open, notices, unread, more, busy, failed, load, mark, date, icons } = props.inbox;
</script>
<template>
  <UPopover
    v-model:open="open"
    :content="{ align: 'end', sideOffset: 12, collisionPadding: 12 }"
    :ui="{ content: 'w-[min(400px,calc(100vw-24px))] rounded-2xl bg-white shadow-xl' }"
  >
    <UButton
      v-bind="mobile ? {} : inverseButton"
      :variant="mobile ? 'soft' : 'ghost'"
      class="relative size-10 shrink-0"
      :aria-label="unread ? 'Уведомления, непрочитанных ' + unread : 'Уведомления'"
    >
      <UIcon name="i-lucide-bell" class="size-5 shrink-0" />
      <span
        v-if="unread"
        class="absolute top-2 right-2 size-2 rounded-full bg-rose-400 ring-2 ring-[#412989]"
      />
    </UButton>
    <template #content>
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stroke p-4">
        <h2 class="flex items-center gap-2 text-lg font-bold text-ink">
          Уведомления <UBadge v-if="unread" variant="soft">{{ unread }}</UBadge>
        </h2>
        <UButton v-if="unread" variant="link" size="xs" :disabled="busy" @click="mark()"
          >Прочитать все</UButton
        >
      </div>
      <div class="max-h-[min(60dvh,480px)] overflow-y-auto overscroll-contain">
        <UButton v-if="failed" block variant="ghost" color="error" @click="load()"
          >Не удалось загрузить. Повторить</UButton
        >
        <SkeletonRegion
          v-else-if="busy && !notices.length"
          label="Загружаем уведомления…"
          class="divide-y divide-stroke"
        >
          <div v-for="i in 3" :key="i" class="p-4">
            <SkeletonLines avatar="square" /><USkeleton class="ml-15 mt-1 h-2.5 w-20" />
          </div>
        </SkeletonRegion>
        <p v-else-if="!notices.length" class="p-8 text-center text-sm text-subtle">
          Уведомлений пока нет
        </p>
        <button
          v-for="item in notices"
          :key="item.id"
          class="flex w-full cursor-pointer items-start gap-3 border-b border-stroke p-4 text-left text-sm transition-colors last:border-0 hover:bg-lilac/60 focus-visible:outline-primary"
          :class="!item.read_at && 'bg-violet-50/60'"
          @click="mark(item)"
        >
          <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-lilac text-primary"
            ><UIcon :name="icons[item.kind]" class="size-5"
          /></span>
          <span class="min-w-0 flex-1 wrap-anywhere"
            ><strong class="block text-ink">{{ item.title }}</strong
            ><span class="my-1 block text-subtle">{{ item.body }}</span
            ><time :datetime="item.created_at" class="text-xs text-subtle">{{
              date(item.created_at)
            }}</time></span
          >
          <span v-if="!item.read_at" class="mt-1.5 size-2 shrink-0 rounded-full bg-primary" />
        </button>
        <UButton v-if="more" block variant="ghost" :loading="busy" @click="load(true)"
          >Показать ещё</UButton
        >
      </div></template
    ></UPopover
  >
</template>
