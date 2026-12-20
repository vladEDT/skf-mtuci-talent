import { expect, it } from 'vitest';

import { skillCoverage } from './skillCoverage';

it('compares distinct requirements without case and ignores duplicate tools', () => {
  expect(skillCoverage(['sql', ' SQL ', 'Python', 'Git'], ['Git', 'SQL', 'sql']).percent).toBe(67);
  expect(skillCoverage([], ['Git']).percent).toBeNull();
});
