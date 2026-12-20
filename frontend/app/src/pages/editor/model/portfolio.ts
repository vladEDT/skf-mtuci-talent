export const sections: readonly Section[] = [
  {
    key: 'projects',
    title: 'Проекты',
    add: 'Добавить проект',
    icon: 'i-lucide-folder-code',
    fields: [
      { key: 'title', label: 'Название проекта', max: 5000, required: true },
      { key: 'url', label: 'Ссылка на проект', max: 2048 },
      { key: 'description', label: 'Описание проекта', max: 5000, rows: 5 },
    ],
  },
  {
    key: 'jobs',
    title: 'Опыт работы',
    add: 'Добавить место работы',
    icon: 'i-lucide-briefcase-business',
    fields: [
      { key: 'company', label: 'Компания', max: 200, required: true },
      { key: 'position', label: 'Должность', max: 200, required: true },
      { key: 'start', label: 'Начало работы', required: true, month: true },
      { key: 'end', label: 'Окончание работы', month: true },
    ],
  },
  {
    key: 'events',
    title: 'Мероприятия и достижения',
    add: 'Добавить мероприятие',
    icon: 'i-lucide-trophy',
    fields: [
      { key: 'type', label: 'Тип мероприятия', required: true },
      { key: 'title', label: 'Название мероприятия', max: 250, required: true },
      { key: 'result', label: 'Результат или роль', max: 1000, rows: 2 },
    ],
  },
];
export interface Section {
  key: 'projects' | 'jobs' | 'events';
  title: string;
  add: string;
  icon: string;
  fields: readonly EntryField[];
}
export interface EntryField {
  key: string;
  label: string;
  max?: number;
  required?: boolean;
  rows?: number;
  month?: boolean;
}
export interface Entry {
  diploma?: File | null;
  diplomaName?: string;
  id: number;
  values: Record<string, string>;
}
export type Portfolio = Record<Section['key'], Entry[]>;
export const eventTypes = [
  { label: 'Хакатон', value: 'hackathon' },
  { label: 'Конкурс', value: 'contest' },
];
