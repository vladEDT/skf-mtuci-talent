import { loginDestination, onboardingRoute, reviewId, useSession } from '@/entities/session';

export default defineNuxtRouteMiddleware(async to => {
  const session = useSession();
  const status = await session.initialize();
  if (status === 'unavailable')
    throw createError({ statusCode: 503, statusMessage: 'Сервис входа временно недоступен' });
  const user = session.user;
  if (status === 'guest' || !user) {
    if (to.path === '/login') return;
    const review = reviewId(to.path);
    return navigateTo(review ? { path: '/login', query: { review } } : '/login');
  }
  if (to.path === '/login')
    return navigateTo(loginDestination(session.staff, session.home, to.query.review));
  if (!session.unlocked) {
    if (!onboardingRoute(user, to.path)) return navigateTo('/profile', { replace: true });
    return;
  }
  if (/^\/vacancies(?:\/|$)/i.test(to.path)) {
    const allowed = session.staff
      ? user.can_manage_vacancies
      : user.show_vacancies && /^\/vacancies\/?$/i.test(to.path);
    if (!allowed) return navigateTo(session.home);
    return;
  }
  if (session.staff) {
    if (/^\/applications\/?$/i.test(to.path)) return navigateTo('/');
    if (/^\/moderation(?:\/|$)/i.test(to.path) && !user.can_moderate) return navigateTo('/');
    if (to.path === '/dashboard' || to.path === '/new' || to.path.endsWith('/edit'))
      return navigateTo('/');
    return;
  }
  if (/^\/(dashboard|applications)\/?$/i.test(to.path)) return;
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
  return navigateTo('/dashboard');
});
