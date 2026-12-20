<script setup lang="ts">
import type { FloatAutocompleteEmits, FloatAutocompleteProps } from './types';

import { useFloatAutocomplete } from '@/shared/composables/useFloatAutocomplete';
import { FloatLabel } from '@/shared/ui/float-label';

const props = defineProps<FloatAutocompleteProps>();
const model = defineModel<string>({ required: true });

const id = useId();
const emit = defineEmits<FloatAutocompleteEmits>();
const { ariaAttrs, emitFormBlur, emitFormInput, emitFormFocus } = useFormField({ id });
const {
  input,
  focused,
  index,
  failed,
  warning,
  chips,
  text,
  loading,
  options,
  onInput,
  key,
  blur,
  remove,
  select,
} = useFloatAutocomplete(props, model, id);
watch(warning, value => emit('warning', value));
watch(model, () => emitFormInput());
</script>
<template>
  <div class="relative min-w-0">
    <div
      class="relative flex min-h-14 cursor-text flex-wrap items-center gap-1.5 rounded-xl bg-white px-4 pt-5 pb-1.5 ring-1 ring-stroke ring-inset transition-shadow focus-within:ring-2 focus-within:ring-primary has-[[aria-invalid=true]]:ring-2 has-[[aria-invalid=true]]:ring-error"
      @click="input?.focus()"
    >
      <UBadge
        v-for="(chip, i) in chips"
        :key="chip"
        variant="soft"
        class="max-w-full gap-1 rounded-lg text-sm whitespace-normal wrap-anywhere max-sm:gap-0.5 max-sm:py-0.5 max-sm:ps-2 max-sm:pe-0.5 max-sm:text-xs"
        >{{ chip
        }}<UButton
          type="button"
          size="xs"
          class="shrink-0 p-0.5 max-sm:size-6 max-sm:min-h-6 max-sm:rounded-md"
          :ui="{ leadingIcon: 'max-sm:size-3.5' }"
          icon="i-lucide-x"
          variant="ghost"
          :aria-label="'Убрать ' + chip"
          @click.stop="remove(i)"
      /></UBadge>
      <input
        :id="id"
        ref="input"
        v-bind="ariaAttrs"
        class="min-w-20 flex-1 bg-transparent text-base/6 outline-none"
        :value="text"
        autocomplete="off"
        role="combobox"
        aria-autocomplete="list"
        :aria-expanded="focused && !!options.length"
        :aria-controls="id + '-menu'"
        :aria-activedescendant="index >= 0 ? id + '-' + index : undefined"
        :required="required && !chips.length"
        :maxlength="maxlength"
        @input="onInput"
        @focus="
          focused = true;
          emitFormFocus();
        "
        @click="focused = true"
        @keydown="key"
        @blur="
          blur();
          emitFormBlur();
        "
      />
      <FloatLabel :required="required" :html-for="id" :raised="!!model || !!text || focused">{{
        label
      }}</FloatLabel>
    </div>
    <div
      v-if="focused && loading"
      role="status"
      class="absolute inset-x-0 top-full z-20 mt-1 grid gap-5 rounded-xl bg-white p-4 shadow-xl ring-1 ring-stroke motion-reduce:[&_.animate-pulse]:animate-none"
    >
      <span class="sr-only">Ищем подсказки…</span>
      <USkeleton v-for="i in 3" :key="i" class="h-3 w-2/3 first-of-type:w-1/2 last:w-1/3" />
    </div>
    <div
      v-else-if="focused && options.length"
      :id="id + '-menu'"
      role="listbox"
      class="absolute inset-x-0 top-full z-20 mt-1 max-h-60 overflow-y-auto overscroll-contain rounded-xl bg-white p-1.5 shadow-xl ring-1 ring-stroke"
    >
      <UButton
        v-for="(item, i) in options"
        :id="id + '-' + i"
        :key="item"
        variant="ghost"
        type="button"
        tabindex="-1"
        role="option"
        class="block w-full font-medium whitespace-normal rounded-lg px-3 py-2 text-start text-sm wrap-anywhere hover:bg-lilac aria-selected:bg-lilac aria-selected:text-primary"
        :aria-selected="index === i"
        @mousedown.prevent
        @click="select(item)"
      >
        {{ item }}
      </UButton>
    </div>
    <small v-if="failed" class="text-subtle"
      >Подсказки недоступны. Можно ввести своё значение.</small
    >
  </div>
</template>
