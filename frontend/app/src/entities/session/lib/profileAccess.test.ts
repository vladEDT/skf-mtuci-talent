import { expect, it } from 'vitest';

import { isApproved, onboardingRoute } from './profileAccess';

const empty = { profile_id: null, profile_status: null, profile_reason: null, archived: false };
it('keeps new students on profile and first edit', () => {
  expect(isApproved(empty)).toBe(false);
  for (const path of ['/dashboard', '/applications', '/vacancies', '/students/1/edit'])
    expect(onboardingRoute(empty, path)).toBe(false);
  expect(onboardingRoute(empty, '/new')).toBe(true);
});
it('only unlocks active approved students and lets others fix their own profile', () => {
  for (const profile_status of ['pending', 'rejected', 'approved'] as const) {
    const user = { ...empty, profile_id: 7, profile_status };
    expect(isApproved(user)).toBe(profile_status === 'approved');
    expect(onboardingRoute(user, '/students/7/edit')).toBe(true);
    expect(onboardingRoute(user, '/students/8/edit')).toBe(false);
    expect(isApproved({ ...user, archived: true })).toBe(false);
    expect(onboardingRoute({ ...user, archived: true }, '/students/7/edit')).toBe(false);
  }
});
