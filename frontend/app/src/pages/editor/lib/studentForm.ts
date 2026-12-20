import type { Student } from '@/entities/student';
import type { EditorExtras, EditorValues } from '../model/fields';
import type { Portfolio } from '../model/portfolio';

import { fields } from '../model/fields';
import { occupied, serialize } from './portfolio';

export function editorValues(student?: Student | null): EditorValues {
  return Object.fromEntries(
    fields.map(([key]) => {
      const value = student?.[key];
      return [key, Array.isArray(value) ? value.join(', ') : String(value ?? '')];
    })
  ) as EditorValues;
}

export function prepareForm(values: EditorValues, extras: EditorExtras, portfolio: Portfolio) {
  const body = new FormData();
  for (const [key] of fields) {
    if (key !== 'skills' && key !== 'tools') {
      body.set(key, values[key]);
      continue;
    }
    const tags = values[key]
      .split(',')
      .map(tag => tag.trim())
      .filter(Boolean);
    for (const tag of new Set(tags)) body.append(key + '[]', tag);
  }
  body.set('download_allowed', extras.download_allowed ? '1' : '0');
  body.set('experience', '');
  for (const [key, rows] of Object.entries(portfolio)) body.set(key, serialize(rows));
  portfolio.events.filter(occupied).forEach((row, i) => {
    if (row.diploma) body.set('diplomas[' + i + ']', row.diploma);
  });
  if (extras.avatar) body.set('avatar', extras.avatar);
  if (extras.resume) body.set('resume', extras.resume);
  return body;
}

export function onlyJobStatusChanged(before: FormData, after: FormData) {
  const otherFields = (data: FormData) =>
    [...data.entries()].filter(([key]) => key !== 'job_status');
  if (!after.get('job_status') || before.get('job_status') === after.get('job_status'))
    return false;
  const previous = otherFields(before);
  const current = otherFields(after);
  return (
    previous.length === current.length &&
    current.every(([key, value], i) => previous[i]?.[0] === key && previous[i]?.[1] === value)
  );
}
