import { describe, expect, it } from 'vitest';

import { loginDestination, reviewId } from './reviewLink';

describe('Переход из письма о модерации', () => {
  it('открывает проверку после входа сотрудника', () => {
    expect(loginDestination(true, '/', reviewId('/moderation/42'))).toBe('/moderation/42');
    expect(loginDestination(false, '/profile', '42')).toBe('/profile');
  });
  it('принимает только номер анкеты', () => {
    expect(reviewId('/moderation/42/edit')).toBeUndefined();
    for (const value of ['//example.org', '0', '1?x', ['1'], undefined]) {
      expect(loginDestination(true, '/', value)).toBe('/');
    }
  });
});
