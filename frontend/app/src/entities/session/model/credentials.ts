import { z } from 'zod';

import { passwordError } from '../lib/password';

export const email = z
  .string()
  .trim()
  .max(254, 'Адрес слишком длинный.')
  .pipe(z.email('Проверьте адрес почты.'));
export const code = z.string().regex(/^\d{6}$/, 'Введите шесть цифр из письма.');
export const passwordSetup = z
  .object({ code, password: z.string(), confirmation: z.string() })
  .superRefine(({ password, confirmation }, ctx) => {
    const error = passwordError(password, password);
    if (error) ctx.addIssue({ code: 'custom', path: ['password'], message: error });
    else if (password !== confirmation)
      ctx.addIssue({ code: 'custom', path: ['confirmation'], message: 'Пароли не совпадают.' });
  });
