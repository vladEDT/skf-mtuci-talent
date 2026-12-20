import type { ProfileAccess } from '../model/types';

export function isApproved(user: ProfileAccess | null) {
  return !!user?.profile_id && !user.archived && user.profile_status === 'approved';
}
export function onboardingRoute(user: ProfileAccess, path: string) {
  if (path === '/profile') return true;
  if (user.archived) return false;
  return user.profile_id ? path === '/students/' + user.profile_id + '/edit' : path === '/new';
}
