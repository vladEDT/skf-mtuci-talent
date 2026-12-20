import type { AccessToken, Account, PasswordReset, SignInResult, Tokens } from './types';

import { unauthorized } from '@/shared/api';

import { sessionApi } from '../api/sessionApi';
import { isApproved } from '../lib/profileAccess';

export const useSession = defineStore('session', () => {
  const user = ref<Account | null>(null);
  const accessToken = ref<AccessToken | null>(null);
  const refreshToken = useCookie<string | null>('mtuci.refresh-token', {
    default: () => null,
    maxAge: 2592000,
    path: '/',
    sameSite: 'lax',
    secure: location.protocol === 'https:',
  });
  const displayName = computed(() => {
    const current = user.value;
    if (!current) return '';
    const parts = current.name?.trim().split(/\s+/);
    const surnameFirst = current.role === 'student' && (parts?.length ?? 0) >= 3;
    const first = current.first_name || parts?.[surnameFirst ? 1 : 0];
    const last = current.last_name || parts?.[surnameFirst ? 0 : 1];
    return first
      ? [first, last ? last.slice(0, 1) + '.' : ''].filter(Boolean).join(' ')
      : (current.email.split('@')[0] ?? '');
  });
  async function saveProfile(body: FormData) {
    user.value = await sessionApi.saveProfile(body);
  }
  const staff = computed(() => user.value?.role === 'staff');
  const unlocked = computed(() => staff.value || isApproved(user.value));
  const home = computed(() => (staff.value ? '/' : unlocked.value ? '/dashboard' : '/profile'));
  let updating: Promise<void> | undefined;
  let version = 0;
  function getValidAccessToken() {
    const token = accessToken.value;
    return token && token.expiresAt > Date.now() + 10000 ? token.value : null;
  }
  function applyTokens(tokens: Tokens) {
    accessToken.value = {
      value: tokens.access_token,
      expiresAt: Date.now() + tokens.expires_in * 1000,
    };
    refreshToken.value = tokens.refresh_token;
  }
  function clearSession() {
    version++;
    user.value = null;
    accessToken.value = null;
    refreshToken.value = null;
  }
  async function refresh() {
    if (updating) return updating;
    const current = refreshToken.value;
    if (!current) throw Object.assign(new Error('Guest'), { status: 401 });
    const generation = version;
    updating = sessionApi
      .refresh(current)
      .then(tokens => {
        if (generation === version) applyTokens(tokens);
      })
      .finally(() => {
        updating = undefined;
      });
    return updating;
  }
  async function initialize() {
    if (!refreshToken.value) return 'guest';
    try {
      if (!getValidAccessToken()) await refresh();
      user.value ??= await sessionApi.me();
      return 'authenticated';
    } catch (error) {
      if (!unauthorized(error)) return 'unavailable';
      clearSession();
      return 'guest';
    }
  }
  async function verify(email: string, code: string) {
    accept(await sessionApi.verify(email, code));
  }
  async function loginWithPassword(email: string, password: string) {
    accept(await sessionApi.loginWithPassword(email, password));
  }
  async function setAccountPassword(body: PasswordReset) {
    accept(await sessionApi.setAccountPassword(body));
  }
  async function changeEmail(email: string, password: string, code: string) {
    accept(await sessionApi.changeEmail(email, password, code));
  }
  function accept(result: SignInResult) {
    version++;
    applyTokens(result.tokens);
    user.value = result.user;
  }
  async function logout() {
    if (updating) await updating.catch(() => {});
    if (refreshToken.value) await sessionApi.logout(refreshToken.value);
    clearSession();
    await nextTick();
    const channel = new BroadcastChannel('mtuci-session');
    channel.postMessage('logout');
    channel.close();
    location.replace('/login');
  }
  return {
    user,
    displayName,
    saveProfile,
    staff,
    home,
    unlocked,
    accessToken,
    getValidAccessToken,
    initialize,
    refresh,
    clearSession,
    loginWithPassword,
    setAccountPassword,
    changeEmail,
    sendEmailCode: sessionApi.sendEmailCode,
    sendPasswordCode: sessionApi.sendPasswordCode,
    resetPassword: sessionApi.resetPassword,
    send: sessionApi.send,
    verify,
    logout,
  };
});
