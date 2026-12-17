<script setup lang="ts">
import type { FloatAutocompleteProps } from './types';

import { useFloatAutocomplete } from '@/shared/composables/useFloatAutocomplete';
import { FloatLabel } from '@/shared/ui/float-label';

const props = defineProps<FloatAutocompleteProps>();
const model = defineModel<string>({ required: true });

const id = useId();
const {
  input,
  focused,
  index,
  failed,
  warning,
  chips,
  text,
  options,
  onInput,
  key,
  blur,
  remove,
  select,
} = useFloatAutocomplete(props, model, id);
</script>
<template>
  <div class="field-stack suggest">
    <div class="field chip-box" :class="{ filled: chips.length }" @click="input?.focus()">
      <span v-for="(chip, i) in chips" :key="chip" class="chip"
        >{{ chip
        }}<button type="button" :aria-label="'Убрать ' + chip" @click.stop="remove(i)">
          <UIcon name="i-lucide-x" /></button
      ></span>
      <input
        :id="id"
        ref="input"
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
        @focus="focused = true"
        @click="focused = true"
        @keydown="key"
        @blur="blur"
      />
      <FloatLabel :html-for="id" :raised="!!model || !!text || focused">{{ label }}</FloatLabel>
    </div>
    <div v-if="focused && options.length" :id="id + '-menu'" role="listbox" class="suggest-menu">
      <button
        v-for="(item, i) in options"
        :id="id + '-' + i"
        :key="item"
        type="button"
        tabindex="-1"
        role="option"
        :aria-selected="index === i"
        @mousedown.prevent
        @click="select(item)"
      >
        {{ item }}
      </button>
    </div>
    <small v-if="warning" role="alert">{{ warning }}</small
    ><small v-else-if="failed">Подсказки недоступны. Можно ввести своё значение.</small>
  </div>
</template>
