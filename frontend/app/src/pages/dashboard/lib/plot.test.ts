import { expect, it } from 'vitest';

import { difference, plot } from './plot';

it('показывает нули без искусственных всплесков', () => {
  const empty = plot(Array(30).fill(0));
  expect(empty.empty).toBe(true);
  expect(empty.points.every(p => p.y === 200)).toBe(true);
  expect(empty.line).not.toContain('NaN');
});
it('сохраняет границы серии и вычисляет разницу за период', () => {
  const curve = plot([0, 5, 0, 2, 0]);
  expect(curve.points[0]?.x).toBe(0);
  expect(curve.points.at(-1)?.x).toBe(1000);
  expect(curve.ticks).toEqual([8, 6, 4, 2, 0]);
  expect(difference(5, 0)).toBe('+5');
  expect(difference(1, 3)).toBe('-2');
});
