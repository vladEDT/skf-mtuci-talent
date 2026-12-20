import type { Student } from '@/entities/student';
import type { Entry, Portfolio, Section } from '../model/portfolio';

import { sections } from '../model/portfolio';

let nextId = 0;
export function entry(section: Section, data: object = {}): Entry {
  const values: Record<string, string> = Object.fromEntries(
    section.fields.map(({ key }) => [key, String(Reflect.get(data, key) ?? '')])
  );
  if (section.key === 'events' && 'diploma' in data && typeof data.diploma === 'string')
    values.diploma = data.diploma;
  return {
    id: ++nextId,
    diplomaName:
      'diploma_name' in data && typeof data.diploma_name === 'string'
        ? data.diploma_name
        : undefined,
    values,
  };
}
export function portfolioOf(student?: Student | null): Portfolio {
  const projects = [...(student?.projects ?? [])];
  for (const block of student?.experience?.trim().split(/\r?\n\s*\r?\n/) ?? []) {
    const [title, ...lines] = block.split(/\r?\n/);
    if (title) projects.push({ title, description: lines.join('\n') });
  }
  const events =
    student?.events ??
    (['hackathon', 'contest'] as const)
      .filter(type => student?.[type])
      .map(type => ({ type, title: type === 'contest' ? 'Конкурс' : 'Хакатон' }));
  const data = { projects, jobs: student?.jobs ?? [], events };
  const result: Portfolio = { projects: [], jobs: [], events: [] };
  for (const section of sections) {
    for (const row of data[section.key]) result[section.key].push(entry(section, row));
    if (!result[section.key].length) result[section.key].push(entry(section));
  }
  return result;
}
export function occupied(row: Entry) {
  return !!row.diploma || Object.values(row.values).some(v => v.trim());
}
export function serialize(rows: Entry[]) {
  return JSON.stringify(
    rows
      .filter(occupied)
      .map(row =>
        Object.fromEntries(Object.entries(row.values).map(([k, v]) => [k, v.trim() || null]))
      )
  );
}
export function thisMonth() {
  const d = new Date();
  return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0');
}
export function validateEntries(portfolio: Portfolio) {
  const errors: { name: string; message: string }[] = [];
  for (const section of sections)
    portfolio[section.key].forEach((row, i) => {
      if (!occupied(row)) return;
      if (
        row.diploma &&
        (!/\.(pdf|jpe?g|png|webp)$/i.test(row.diploma.name) ||
          !row.diploma.size ||
          row.diploma.size > 5 * 1024 * 1024)
      ) {
        errors.push({
          name: 'events.' + i + '.diploma',
          message: 'Выберите PDF, JPG, PNG или WebP до 5 МБ.',
        });
      }
      for (const field of section.fields) {
        const value = row.values[field.key]?.trim() ?? '';
        const name = section.key + '.' + i + '.' + field.key;
        if (!value) {
          if (field.required) errors.push({ name, message: 'Заполните поле' });
          continue;
        }
        if (
          field.key === 'url' &&
          (!/^https?:\/\//i.test(value) || !URL.canParse(value) || /\s/.test(value))
        )
          errors.push({ name, message: 'Укажите полный адрес с https:// или http://' });
        if (field.month) {
          if (!/^\d{4}-(0[1-9]|1[0-2])$/.test(value) || value < '1900-01' || value > thisMonth())
            errors.push({ name, message: 'Выберите прошедший или текущий месяц' });
          else if (field.key === 'end' && row.values.start && value < row.values.start)
            errors.push({ name, message: 'Окончание раньше начала работы' });
        }
      }
    });
  return errors;
}
