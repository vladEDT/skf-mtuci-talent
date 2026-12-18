import type { FormError } from '@nuxt/ui';
import type { EditorExtras, EditorValues, EditorWarnings } from '../model/fields';

export function validateProfile(
  values: EditorValues,
  extras: EditorExtras,
  creating: boolean,
  warnings: EditorWarnings
) {
  const errors: FormError[] = [];
  const required = {
    name: 'Укажите ФИО',
    study_group: 'Укажите группу',
    course: 'Выберите курс',
    program: 'Укажите направление подготовки',
    skills: 'Добавьте хотя бы один навык',
  } as const;
  for (const [name, message] of Object.entries(required)) {
    if (!values[name as keyof typeof required].trim()) errors.push({ name, message });
  }
  for (const [name, message] of Object.entries(warnings)) {
    if (message) errors.unshift({ name, message });
  }
  if (
    extras.avatar &&
    (!['image/jpeg', 'image/webp', 'image/png'].includes(extras.avatar.type) ||
      extras.avatar.size > 2097152)
  )
    errors.push({ name: 'avatar', message: 'Выберите JPG, PNG или WebP до 2 МБ.' });
  const file = extras.resume;
  if (creating && !file) errors.push({ name: 'resume', message: 'Загрузите резюме в PDF.' });
  if (file && (!/\.pdf$/i.test(file.name) || file.size > 5 * 1024 * 1024 || !file.size))
    errors.push({ name: 'resume', message: 'Выберите непустой PDF до 5 МБ.' });
  return errors;
}
