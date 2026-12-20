import { expect, it } from 'vitest';

import { formatFileSize } from './formatFileSize';

it('показывает размер документа с русскими единицами', () => {
  expect(formatFileSize(0)).toBe('0 Б');
  expect(formatFileSize(247 * 1024)).toBe('247 КБ');
  expect(formatFileSize(1.5 * 1024 ** 2)).toBe('1,5 МБ');
});
