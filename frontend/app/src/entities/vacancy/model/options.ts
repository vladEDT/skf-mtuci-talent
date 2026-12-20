export const formats = [
  { value: 'remote', label: 'Удалённо' },
  { value: 'office', label: 'В офисе' },
  { value: 'hybrid', label: 'Гибрид' },
];
export const kinds = [
  { value: 'internship', label: 'Стажировка' },
  { value: 'full', label: 'Полная занятость' },
  { value: 'part', label: 'Частичная занятость' },
];
export const formatLabels = Object.fromEntries(formats.map(({ value, label }) => [value, label]));
export const kindLabels = Object.fromEntries(kinds.map(({ value, label }) => [value, label]));
