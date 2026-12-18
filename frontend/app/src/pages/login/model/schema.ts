import type { LoginMode } from './types';

import { z } from 'zod';

import { passwordError } from '../lib/password';

const email = z.string().trim().pipe(z.email('Проверьте адрес почты.'));
const code = z.string().regex(/^\d{6}$/, 'Введите шесть цифр из письма.');

export function loginSchema(mode: LoginMode, sent: boolean) {
  if (mode === 'password')
    return z.object({ email, password: z.string().min(1, 'Введите пароль.') });
  if (!sent) return z.object({ email });
  if (mode === 'code') return z.object({ code });
  return z
    .object({ code, password: z.string(), confirmation: z.string() })
    .superRefine(({ password, confirmation }, ctx) => {
      const error = passwordError(password, password);
      if (error) ctx.addIssue({ code: 'custom', path: ['password'], message: error });
      else if (password !== confirmation)
        ctx.addIssue({ code: 'custom', path: ['confirmation'], message: 'Пароли не совпадают.' });
    });
}
