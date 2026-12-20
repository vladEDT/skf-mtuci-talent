import { expect, it } from 'vitest';

import { applicationLink, vacancyForm } from './vacancy';

it('allows visibility by default after publication', () =>
  expect(vacancyForm().visible_to_students).toBe(true));
it('starts with an unpublished vacancy', () => expect(vacancyForm().published).toBe(false));
it('accepts employer links and rejects scripts or ambiguous addresses', () => {
  expect(applicationLink('https://работа.рф/intern')).toBe(true);
  for (const value of ['javascript:alert(1)', '//example.test', 'https://x@y.test', 'https://'])
    expect(applicationLink(value)).toBe(false);
});
