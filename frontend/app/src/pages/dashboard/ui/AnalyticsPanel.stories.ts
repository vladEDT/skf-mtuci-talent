import type { Dashboard } from '@/entities/student';
import type { Meta, StoryObj } from '@nuxtjs/storybook';

import AnalyticsPanel from './AnalyticsPanel.vue';

const series = Array.from({ length: 30 }, (_, index) => ({
  date: '2026-11-' + String(index + 1).padStart(2, '0'),
  profile: [
    1, 3, 2, 3, 4, 6, 3, 4, 5, 7, 5, 3, 6, 9, 7, 9, 8, 7, 3, 4, 6, 4, 8, 10, 13, 9, 6, 9, 12, 10,
  ][index]!,
  resume: (index % 4) + 1,
  download: index % 3,
  shortlist: index % 5 === 0 ? 1 : 0,
}));
const sum = (key: 'profile' | 'resume' | 'download' | 'shortlist') =>
  series.reduce((acc, row) => acc + row[key], 0);
const report: Dashboard = {
  days: 30,
  series,
  visitors: 17,
  totals: {
    profile: sum('profile'),
    resume: sum('resume'),
    download: sum('download'),
    shortlist: sum('shortlist'),
  },
  previous: { profile: 153, resume: 55, download: 20, shortlist: 3 },
  recent: [
    { day: '2026-11-30', kind: 'profile' },
    { day: '2026-11-29', kind: 'resume' },
  ],
  completion: {
    score: 85,
    missing: [
      { title: 'Фотография', weight: 5 },
      { title: 'Достижения', weight: 10 },
    ],
  },
  job_status: 'open',
  moderation_status: 'approved',
  moderation_reason: null,
};
const meta = {
  title: 'Студенты/Аналитика',
  component: AnalyticsPanel,
  args: { report },
} satisfies Meta<typeof AnalyticsPanel>;
export default meta;
export const Overview: StoryObj<typeof meta> = {};
const zero = { profile: 0, shortlist: 0, resume: 0, download: 0 };
export const Empty: StoryObj<typeof meta> = {
  args: {
    report: {
      ...report,
      totals: zero,
      previous: zero,
      visitors: 0,
      series: series.map(({ date }) => ({ date, ...zero })),
      recent: [],
    },
  },
};
