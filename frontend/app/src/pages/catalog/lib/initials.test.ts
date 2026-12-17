import { expect, it } from 'vitest';

import { initials } from './initials';

it('берёт первые две буквы фамилии и имени с учётом лишних пробелов', () => {
  expect(initials(' Орлова   Анна Сергеевна ')).toBe('ОА');
  expect(initials('Анна')).toBe('А');
});
