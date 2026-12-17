import type { DirectoryKind } from '@/entities/student';

export const fields = [
  ['name', 'ФИО', 180],
  ['study_group', 'Группа', 40],
  ['course', 'Курс', 1],
  ['program', 'Направление подготовки', 200],
  ['skills', 'Навыки', 1000],
  ['tools', 'Технологии и инструменты', 1000],
  ['interests', 'Интересы', 1000],
  ['experience_months', 'Опыт в месяцах', 3],
  ['experience', 'Опыт и проекты', 5000],
  ['achievements', 'Достижения', 3000],
] as const;
export const courses = Array.from({ length: 6 }, (_, i) => ({
  label: i + 1 + ' курс',
  value: String(i + 1),
}));

export type FieldKey = (typeof fields)[number][0];
export type EditorValues = Record<FieldKey, string>;

export function hasSuggestions(key: FieldKey): key is DirectoryKind {
  return (
    key === 'study_group' ||
    key === 'program' ||
    key === 'skills' ||
    key === 'tools' ||
    key === 'interests'
  );
}
