import type { AutocompleteKeyEvent, AutocompleteOptions } from './types';

import { computed, nextTick, ref } from 'vue';

import { useSuggestions } from './useSuggestions';

export function useFloatAutocomplete(props: AutocompleteOptions, model: Ref<string>, id: string) {
  const input = ref<HTMLInputElement>();
  const draft = ref('');
  const focused = ref(false);
  const warning = ref('');
  const chips = computed(() =>
    props.multiple
      ? model.value
          .split(',')
          .map(s => s.trim())
          .filter(Boolean)
      : []
  );
  const text = computed({
    get: () => (props.multiple ? draft.value : model.value),
    set: (value: string) => {
      if (props.multiple) draft.value = value;
      else model.value = value;
    },
  });
  const { items, index, failed } = useSuggestions(text, focused, q => props.load(q));
  const options = computed(() =>
    items.value.filter(s => !chips.value.some(c => c.toLowerCase() === s.toLowerCase()))
  );
  function commit(value = text.value) {
    input.value?.setCustomValidity('');
    warning.value = '';
    if (!props.multiple) {
      model.value = value.trim();
      items.value = [];
      return;
    }
    const list = [...chips.value];
    for (const part of value.split(/[,;\n]+/)) {
      const tag = part.trim();
      if (!tag || list.some(t => t.toLowerCase() === tag.toLowerCase())) continue;
      if (
        tag.length > 70 ||
        list.length >= 40 ||
        [...list, tag].join(', ').length > props.maxlength
      ) {
        warning.value = 'До 40 значений, каждое до 70 символов. Сократите список.';
        input.value?.setCustomValidity(warning.value);
        return;
      }
      list.push(tag);
    }
    model.value = list.join(', ');
    draft.value = '';
    if (input.value) input.value.value = '';
    index.value = -1;
  }
  function remove(i: number) {
    const list = [...chips.value];
    list.splice(i, 1);
    model.value = list.join(', ');
    warning.value = '';
    input.value?.setCustomValidity('');
  }
  function select(item: string) {
    commit(item);
    input.value?.focus();
    if (!props.multiple) focused.value = false;
  }
  function onInput(e: Event) {
    const v = (e.target as HTMLInputElement).value;
    warning.value = '';
    input.value?.setCustomValidity('');
    text.value = v;
    if (props.multiple && /[,;\n]/.test(v) && !(e as InputEvent).isComposing) commit(v);
  }
  function key(e: AutocompleteKeyEvent) {
    if (e.isComposing) return;
    if (e.key === 'Escape') {
      focused.value = false;
      return;
    }
    if (e.key === 'Backspace' && !text.value && chips.value.length) {
      e.preventDefault();
      remove(chips.value.length - 1);
      return;
    }
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      focused.value = true;
      if (options.value.length) {
        index.value =
          (index.value + (e.key === 'ArrowDown' ? 1 : -1) + options.value.length) %
          options.value.length;
        nextTick(() =>
          document.getElementById(id + '-' + index.value)?.scrollIntoView({ block: 'nearest' })
        );
      }
      return;
    }
    if (e.key === 'Enter' || e.key === 'Tab' || (props.multiple && e.key === ',')) {
      const item = options.value[index.value];
      if (e.key !== 'Tab') e.preventDefault();
      if (item) select(item);
      else if (props.multiple) commit();
    }
  }
  function blur() {
    focused.value = false;
    if (props.multiple) commit();
  }

  return {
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
  };
}
