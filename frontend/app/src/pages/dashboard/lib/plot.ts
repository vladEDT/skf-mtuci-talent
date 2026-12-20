export function plot(values: number[]) {
  const max = Math.max(1, ...values);
  const step = Math.ceil(max / 4);
  const ceiling = 4 * step;
  const points = values.map((value, i) => ({
    x: (1000 * i) / Math.max(1, values.length - 1),
    y: 200 * (1 - value / ceiling),
  }));
  let line = '';
  points.forEach(({ x, y }, i) => {
    const last = points[i - 1];
    if (!last) {
      line = 'M' + x + ' ' + y;
      return;
    }
    const mid = (last.x + x) / 2;
    line += ' C' + mid + ' ' + last.y + ' ' + mid + ' ' + y + ' ' + x + ' ' + y;
  });
  return {
    line,
    area: line + ' L1000 200 L0 200 Z',
    ticks: [ceiling, 3 * step, 2 * step, step, 0],
    points,
    empty: !values.some(Boolean),
  };
}
const short = new Intl.DateTimeFormat('ru-RU', { day: 'numeric', month: 'short', timeZone: 'UTC' });
export function dayLabel(value: string) {
  return short.format(new Date(value + 'T00:00:00Z')).replace('.', '');
}
export function difference(current: number, previous: number) {
  const delta = current - previous;
  return delta > 0 ? '+' + delta : String(delta);
}
