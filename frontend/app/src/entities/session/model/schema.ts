import type { LoginMode } from './loginMode';

import { z } from 'zod';

import { code, email, passwordSetup } from './credentials';

export function loginSchema(mode: LoginMode, sent: boolean) {
  if (mode === 'password')
    return z.object({ email, password: z.string().min(1, 'Введите пароль.') });
  if (!sent) return z.object({ email });
  if (mode === 'code') return z.object({ code });
  return passwordSetup;
}
