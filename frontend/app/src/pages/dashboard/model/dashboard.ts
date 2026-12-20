import type { Dashboard, Days, Metric, Point } from '@/entities/student';

export interface PlotProps {
  series: Point[];
  metric: Metric;
  mini?: boolean;
}
export interface AnalyticsProps {
  report: Dashboard;
  editUrl?: string;
  loading?: boolean;
}
export interface AnalyticsEvents {
  period: [days: Days];
}
export const metrics = {
  profile: {
    label: 'Просмотры профиля',
    icon: 'i-lucide-eye',
    color: '#6747cd',
    tint: '#eee9ff',
    event: 'Открыли ваш профиль',
  },
  shortlist: {
    label: 'Добавления в подборки',
    icon: 'i-lucide-bookmark-plus',
    color: '#087f78',
    tint: '#ddf6f1',
    event: 'Добавили в подборку',
  },
  resume: {
    label: 'Открытия резюме',
    icon: 'i-lucide-file-text',
    color: '#386ad1',
    tint: '#e6efff',
    event: 'Открыли ваше резюме',
  },
  download: {
    label: 'Скачивания резюме',
    icon: 'i-lucide-download',
    color: '#c05823',
    tint: '#fff0df',
    event: 'Скачали ваше резюме',
  },
} as const;
export const periods = [7, 30, 90] as const;
