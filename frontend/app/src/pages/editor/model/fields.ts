import type { DirectoryKind } from '@/entities/student';

export const fields = [
  ['name', 'ФИО', 180],
  ['study_group', 'Группа', 40],
  ['course', 'Курс', 1],
  ['program', 'Направление подготовки', 200],
  ['job_status', 'Статус поиска работы', 30],
  ['skills', 'Навыки', 1000],
  ['tools', 'Технологии и инструменты', 1000],
  ['interests', 'Интересы', 1000],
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

export interface EditorExtras {
  resume: File | null;
  avatar: File | null;
  download_allowed: boolean;
}
export type EditorWarnings = Partial<Record<DirectoryKind, string>>;
export const hints: Partial<Record<FieldKey, string>> = {
  skills: 'Запятая, Tab или Enter добавляют значение. Можно ввести своё.',
};

export const groups = [
  { title: 'Студент и обучение', icon: 'i-lucide-graduation-cap', fields: fields.slice(0, 4) },
  { title: 'Компетенции и интересы', icon: 'i-lucide-layers', fields: fields.slice(5, 8) },
];
