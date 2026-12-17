import { useSession } from '@/entities/session';

export default defineNuxtRouteMiddleware(async to => {
  const session = useSession();
  const status = await session.initialize();
  if (status === 'unavailable')
    throw createError({ statusCode: 503, statusMessage: 'Сервис входа временно недоступен' });
  const user = session.user;
  if (status === 'guest' || !user) return to.path === '/login' ? undefined : navigateTo('/login');
  if (to.path === '/login') return navigateTo(session.home);
  if (session.staff) {
    if (to.path === '/profile' || to.path === '/new' || to.path.endsWith('/edit'))
      return navigateTo('/');
    return;
  }
  if (to.path === '/profile') {
    if (user.profile_id && !user.archived)
      return navigateTo('/students/' + user.profile_id, { replace: true });
    return;
  }
  if (!user.archived) {
    if (!user.profile_id && to.path === '/new') return;
    if (
      user.profile_id &&
      ['/students/' + user.profile_id, '/students/' + user.profile_id + '/edit'].includes(to.path)
    )
      return;
  }
  return navigateTo('/profile');
});
