import { expect, it } from 'vitest';
import { nextTick, reactive } from 'vue';

import { useServerErrors } from './useServerErrors';

it('показывает ошибки Laravel у полей и очищает только исправленное поле', async () => {
  const state = reactive({ skills: 'PHP', name: '' });
  const form = useServerErrors(state);
  expect(
    form.apply({ status: 422, data: { errors: { 'skills.0': ['Повтор'], name: ['Укажите ФИО'] } } })
  ).toBe(true);
  expect(form.errors.skills).toBe('Повтор');
  state.skills = 'SQL';
  await nextTick();
  expect(form.errors).toEqual({ name: 'Укажите ФИО' });
  expect(form.apply({ status: 503 })).toBe(false);
});
