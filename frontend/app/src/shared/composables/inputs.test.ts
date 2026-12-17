import { describe, expect, it, vi } from 'vitest';
import { effectScope, nextTick, ref } from 'vue';

import { useCodeInput } from './useCodeInput';
import { useFloatAutocomplete } from './useFloatAutocomplete';
import { useSuggestions } from './useSuggestions';

describe('Поля ввода', () => {
  it('синхронизирует код в обе стороны и очищает ячейки при повторной отправке', async () => {
    const code = ref('123456');
    const { digits } = useCodeInput(code);
    expect(digits.value).toEqual([1, 2, 3, 4, 5, 6]);
    digits.value[0] = 0;
    await nextTick();
    expect(code.value).toBe('023456');
    code.value = '';
    await nextTick();
    expect(digits.value).toEqual([]);
  });
  it('добавляет чипы через запятую и Tab, пропускает повторы и сохраняет переход фокуса', () => {
    const model = ref('Python');
    const field = useFloatAutocomplete(
      { multiple: true, maxlength: 1000, load: async () => [] },
      model,
      'skills'
    );
    const preventDefault = vi.fn();
    field.text.value = 'SQL';
    field.key({ key: ',', preventDefault, isComposing: false });
    field.text.value = 'sql, Rust';
    field.key({ key: 'Tab', preventDefault, isComposing: false });
    expect(preventDefault).toHaveBeenCalledTimes(1);
    expect(field.chips.value).toEqual(['Python', 'SQL', 'Rust']);
    field.key({ key: 'Backspace', preventDefault, isComposing: false });
    expect(model.value).toBe('Python, SQL');
  });
  it('игнорирует запоздалый ответ при смене поискового запроса', async () => {
    vi.useFakeTimers();
    const scope = effectScope();
    try {
      const q = ref('Py');
      const focus = ref(false);
      let resolveFirst: (items: string[]) => void = () => {};
      const first = new Promise<string[]>(resolve => {
        resolveFirst = resolve;
      });
      const state = scope.run(() =>
        useSuggestions(q, focus, async query => (query === 'Py' ? first : ['SQL']))
      );
      focus.value = true;
      await nextTick();
      await vi.advanceTimersByTimeAsync(200);
      q.value = 'SQ';
      await nextTick();
      await vi.advanceTimersByTimeAsync(200);
      resolveFirst(['Python']);
      await vi.runAllTimersAsync();
      expect(state?.items.value).toEqual(['SQL']);
    } finally {
      scope.stop();
      vi.useRealTimers();
    }
  });
});
