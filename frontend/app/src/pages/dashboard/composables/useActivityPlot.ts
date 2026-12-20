import type { PlotProps } from '../model/dashboard';

import { dayLabel, plot } from '../lib/plot';
import { metrics } from '../model/dashboard';

export function useActivityPlot(props: PlotProps) {
  const gradient = 'graph-' + useId().replaceAll(':', '');
  const index = ref(0);
  const active = ref(false);
  const chart = computed(() => plot(props.series.map(row => row[props.metric])));
  const meta = computed(() => metrics[props.metric]);
  const labels = computed(() => {
    const last = props.series.length - 1;
    const steps = last === 6 ? 6 : 4;
    return Array.from({ length: steps + 1 }, (_, i) =>
      dayLabel(props.series[Math.round((i * last) / steps)]!.date)
    );
  });
  const focus = computed(() => {
    const point = chart.value.points[index.value];
    const row = props.series[index.value];
    if (!point || !row) return;
    return {
      left: point.x / 10 + '%',
      top: point.y / 2 + '%',
      date: dayLabel(row.date),
      value: row[props.metric],
      align: point.x < 250 ? 'left-0' : point.x > 750 ? 'right-0' : 'left-1/2 -translate-x-1/2',
    };
  });
  watch(
    () => [props.metric, props.series],
    () => {
      index.value = 0;
      active.value = false;
    }
  );
  function move(e: PointerEvent) {
    const rect = (e.currentTarget as HTMLElement).getBoundingClientRect();
    const ratio = Math.max(0, Math.min(1, (e.clientX - rect.left) / rect.width));
    index.value = Math.round(ratio * (props.series.length - 1));
    active.value = true;
  }
  return { chart, meta, labels, gradient, focus, index, active, move };
}
