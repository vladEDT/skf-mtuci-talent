import { expect, it } from 'vitest';

import { filterParams } from './filterParams';

it('keeps repeated filters, ignores empty values and preserves commas', () => {
  const params = filterParams({
    q: '',
    course: ['1', '3'],
    program: ['Сети, связь'],
    activity: [],
    page: '2',
  });
  expect([...params]).toEqual([
    ['course[]', '1'],
    ['course[]', '3'],
    ['program[]', 'Сети, связь'],
    ['page', '2'],
  ]);
});
