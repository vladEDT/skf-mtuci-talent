import { expect, it } from 'vitest';

import { passwordError } from './password';

it('проверяет длину пароля в символах и байтах и совпадение подтверждения', () => {
  expect(passwordError('короткий', 'короткий')).toContain('10');
  expect(passwordError('я'.repeat(37), 'я'.repeat(37))).toContain('72');
  expect(passwordError('1234567890', '1234567891')).toContain('совпадают');
  expect(passwordError('пароль1234', 'пароль1234')).toBe('');
});
