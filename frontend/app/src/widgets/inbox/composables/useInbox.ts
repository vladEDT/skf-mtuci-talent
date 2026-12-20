import type { Notice } from '@/entities/notification';

import { useEventListener, useIntervalFn } from '@vueuse/core';

import { inbox } from '@/entities/notification';
import { onboardingRoute, useSession } from '@/entities/session';

import { useInboxSocket } from './useInboxSocket';

export function useInbox() {
  const session = useSession();
  const route = useRoute();
  const notices = ref<Notice[]>([]);
  const open = ref(false);
  const unread = ref(0);
  const more = ref(false);
  const busy = ref(false);
  const failed = ref(false);
  let serial = 0;
  const icons = {
    application_status: 'i-lucide-mail-check',
    application: 'i-lucide-briefcase-business',
    moderation: 'i-lucide-clipboard-check',
    password: 'i-lucide-key-round',
    email: 'i-lucide-mail',
    shortlist: 'i-lucide-folders',
  };
  const formatter = new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'short',
    hour: '2-digit',
    minute: '2-digit',
  });
  function date(value: string) {
    return formatter.format(new Date(value));
  }
  async function load(append = false) {
    if (!session.user) return;
    const n = ++serial;
    busy.value = true;
    try {
      const previous = session.user;
      const snapshot = [previous.profile_status, previous.profile_id, previous.archived].join('/');
      const res = await inbox.list(append ? notices.value.at(-1)?.id : undefined);
      if (n !== serial || !session.user) return;
      if (res.permissions) {
        if (
          previous !== session.user ||
          snapshot !==
            [session.user.profile_status, session.user.profile_id, session.user.archived].join('/')
        )
          return;
        const before = session.unlocked;
        Object.assign(session.user, res.permissions);
        if (!session.unlocked && !onboardingRoute(session.user, route.path)) {
          open.value = false;
          await navigateTo('/profile', { replace: true });
        } else if (!before && session.unlocked && route.path === '/profile') {
          await navigateTo(session.home, { replace: true });
        }
        if (
          !session.staff &&
          !session.user.show_vacancies &&
          /^\/vacancies(?:\/|$)/i.test(route.path)
        )
          await navigateTo(session.home, { replace: true });
        if (
          session.staff &&
          ((!session.user.can_moderate && /^\/moderation(?:\/|$)/i.test(route.path)) ||
            (!session.user.can_manage_vacancies && /^\/vacancies(?:\/|$)/i.test(route.path)))
        ) {
          await navigateTo('/', { replace: true });
        }
      }
      failed.value = false;
      notices.value = append ? [...notices.value, ...res.data] : res.data;
      unread.value = res.unread;
      more.value = res.more;
    } catch {
      if (n === serial) failed.value = true;
    } finally {
      if (n === serial) busy.value = false;
    }
  }
  const refresh = () => load();
  const online = useInboxSocket(() => {
    refresh();
    if (route.path === '/applications') void refreshNuxtData('my-applications-' + session.user?.id);
  });
  watch(
    () => session.user?.id,
    () => {
      serial++;
      notices.value = [];
      unread.value = 0;
      open.value = false;
      refresh();
    },
    { immediate: true }
  );
  watch(open, value => {
    if (value) refresh();
  });
  useIntervalFn(() => {
    if (!online.value && !document.hidden) refresh();
  }, 45000);
  useEventListener(document, 'visibilitychange', () => {
    if (!document.hidden) refresh();
  });
  async function mark(item?: Notice) {
    try {
      if (!item?.read_at) {
        await inbox.read(item?.id);
        await refresh();
      }
      if (item?.path) {
        open.value = false;
        if (item.kind === 'application' && route.path === item.path) {
          await navigateTo(
            { path: item.path, query: { notice: String(item.id) } },
            { replace: true }
          );
        } else await navigateTo(item.path);
      }
    } catch {
      failed.value = true;
    }
  }
  return { open, notices, unread, more, busy, failed, load, mark, date, icons };
}
