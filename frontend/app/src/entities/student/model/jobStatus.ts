import type { JobStatus } from './types';

export const jobLabels = {
  active: 'Активно ищу работу',
  internship: 'Ищу стажировку',
  open: 'Рассматриваю предложения',
  closed: 'Пока не ищу работу',
} satisfies Record<JobStatus, string>;
export const jobOptions = Object.entries(jobLabels).map(([value, label]) => ({ value, label }));
