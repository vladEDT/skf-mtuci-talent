import type { Account, Tokens } from '../model/types';

import { api, publicApi } from '@/shared/api';

export const sessionApi = {
  send: (email: string) => publicApi('/auth/code', { method: 'POST', body: { email } }),
  verify: (email: string, code: string) =>
    publicApi<{ user: Account; tokens: Tokens }>('/auth/verify', {
      method: 'POST',
      body: { email, code },
    }),
  me: async () => (await api<{ data: Account }>('/auth/me')).data,
  refresh: async (refresh_token: string) =>
    (
      await publicApi<{ data: Tokens }>('/auth/refresh', {
        method: 'POST',
        body: { refresh_token },
      })
    ).data,
  logout: (refresh_token: string) =>
    publicApi('/auth/logout', { method: 'POST', body: { refresh_token } }),
};
