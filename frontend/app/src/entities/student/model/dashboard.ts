import type { JobStatus, ModerationStatus } from './types';

export type Days = 7 | 30 | 90;
export type Metric = 'profile' | 'resume' | 'download' | 'shortlist';
export type Counts = Record<Metric, number>;
export type Point = Counts & { date: string };
export interface Dashboard {
  days: Days;
  series: Point[];
  totals: Counts;
  previous: Counts;
  visitors: number;
  recent: { kind: Metric; day: string }[];
  completion: { score: number; missing: { title: string; weight: number }[] };
  job_status: JobStatus | null;
  moderation_status: ModerationStatus;
  moderation_reason: string | null;
}
