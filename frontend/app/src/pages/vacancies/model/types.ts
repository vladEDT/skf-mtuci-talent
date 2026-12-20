import type { SkillMatch, Vacancy } from '@/entities/vacancy';

export interface CardProps {
  job: Vacancy;
  manager: boolean;
}
export interface CardEvents {
  open: [];
  edit: [];
  remove: [];
}
export const tabs = [
  { label: 'Опубликованы', value: 'published' },
  { label: 'Черновики', value: 'draft' },
];

export interface MatchProps {
  match: SkillMatch;
  compact?: boolean;
}
export const studentTabs = [
  { label: 'Все вакансии', value: 'published' },
  { label: 'Для меня', value: 'recommended' },
];

export interface ResponsesSkeletonProps {
  mode: 'mine' | 'applicants' | 'candidates';
  single?: boolean;
}
