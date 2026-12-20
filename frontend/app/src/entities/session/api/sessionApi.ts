import type { Account, PasswordReset, SignInResult, Tokens } from '../model/types';

import { api, publicApi } from '@/shared/api';

export const sessionApi = {
  saveProfile: async (body: FormData) =>
    (await api<{ data: Account }>('/auth/account/profile', { method: 'POST', body })).data,
  setAccountPassword: (body: PasswordReset) =>
    api<SignInResult>('/auth/account/password', { method: 'POST', body }),
  sendEmailCode: (email: string, password: string) =>
    api('/auth/account/email/code', { method: 'POST', body: { email, password } }),
  changeEmail: (email: string, password: string, code: string) =>
    api<SignInResult>('/auth/account/email', { method: 'POST', body: { email, password, code } }),
  loginWithPassword: (email: string, password: string) =>
    publicApi<SignInResult>('/auth/password', { method: 'POST', body: { email, password } }),
  sendPasswordCode: (email: string) =>
    publicApi('/auth/password/code', { method: 'POST', body: { email } }),
  resetPassword: (body: PasswordReset) =>
    publicApi('/auth/password/reset', { method: 'POST', body }),
  send: (email: string) => publicApi('/auth/code', { method: 'POST', body: { email } }),
  verify: (email: string, code: string) =>
    publicApi<SignInResult>('/auth/verify', {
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
