import type { HeaderLink } from '../model/header';

import { useMediaQuery } from '@vueuse/core';

import { useSessionSync } from '@/entities/session';

export function useHeader() {
  const session = useSessionSync();
  const route = useRoute();
  const adminUrl = useRuntimeConfig().public.adminUrl;
  const desktop = useMediaQuery('(min-width: 1024px)');
  const expanded = ref(false);
  const links = computed(() => {
    const account = session.user;
    if (!account || !session.unlocked) return [];
    const items: HeaderLink[] = session.staff
      ? [
          { to: '/', label: 'Каталог', icon: 'i-lucide-layout-grid' },
          { to: '/shortlists', label: 'Подборки', icon: 'i-lucide-folders' },
        ]
      : [{ to: '/dashboard', label: 'Обзор', icon: 'i-lucide-chart-no-axes-combined' }];
    if (session.staff && account.can_moderate)
      items.push({ to: '/moderation', label: 'Модерация', icon: 'i-lucide-clipboard-check' });
    if (session.staff ? account.can_manage_vacancies : account.show_vacancies)
      items.push({ to: '/vacancies', label: 'Вакансии', icon: 'i-lucide-briefcase-business' });
    if (!session.staff)
      items.push({ to: '/applications', label: 'Мои отклики', icon: 'i-lucide-send' });
    if (session.staff)
      items.push({
        to: adminUrl,
        label: 'Админка',
        icon: 'i-lucide-panels-top-left',
        external: true,
      });
    return items;
  });
  function close() {
    expanded.value = false;
  }
  watch([() => route.fullPath, desktop, () => session.unlocked], close);
  return { session, links, expanded, desktop, close };
}
