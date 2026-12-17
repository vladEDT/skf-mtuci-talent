import type { Student } from '@/entities/student';
import type { EditorValues } from '../model/fields';

import { fields } from '../model/fields';

export function editorValues(student?: Student | null): EditorValues {
  return Object.fromEntries(
    fields.map(([key]) => {
      const value = student?.[key];
      return [key, Array.isArray(value) ? value.join(', ') : String(value ?? '')];
    })
  ) as EditorValues;
}
export function prepareForm(body: FormData, values: EditorValues) {
  if (!values.course) {
    return 'Выберите курс';
  }
  body.set('course', values.course);
  for (const key of ['study_group', 'program', 'interests', 'skills', 'tools'] as const)
    body.set(key, values[key] ?? '');
  for (const key of ['contest', 'hackathon']) body.set(key, body.has(key) ? '1' : '0');
  if (!values.skills?.trim()) {
    return 'Добавьте хотя бы один навык';
  }
  for (const key of ['skills', 'tools']) {
    const tags = String(body.get(key))
      .split(',')
      .map(t => t.trim())
      .filter(Boolean);
    body.delete(key);
    for (const tag of new Set(tags)) body.append(key + '[]', tag);
  }
  body.set('download_allowed', body.has('download_allowed') ? '1' : '0');
  const file = body.get('resume') as File | null;
  if (!file?.name) body.delete('resume');
  if (file && file.size > 5 * 1024 * 1024) {
    return 'Размер PDF превышает 5 МБ';
  }

  return '';
}
