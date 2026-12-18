import { expect, it } from 'vitest';

import { loginSchema } from './schema';

it('проверяет только видимые поля текущего шага', () => {
  const email = 'person@example.test';
  expect(loginSchema('code', false).safeParse({ email, password: '' }).success).toBe(true);
  expect(loginSchema('code', true).safeParse({ code: '012345' }).success).toBe(true);
  expect(
    loginSchema('password', false).safeParse({ email, password: '' }).error?.issues[0]?.path
  ).toEqual(['password']);
});

it('разделяет ошибки кода и повторного ввода пароля', () => {
  const result = loginSchema('reset', true).safeParse({
    code: '123',
    password: '1234567890',
    confirmation: 'other',
  });
  expect(result.error?.issues.map(i => i.path[0])).toEqual(['code', 'confirmation']);
});
