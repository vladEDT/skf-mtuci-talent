import { expect, it } from 'vitest';

import { portfolioOf, validateEntries } from './portfolio';
import { editorValues, onlyJobStatusChanged, prepareForm } from './studentForm';

it('пропускает пустые строки и сохраняет ссылки и навыки', () => {
  const data = portfolioOf();
  const project = data.projects[0]!;
  project.values.title = 'Кампус';
  project.values.url = 'javascript:alert(1)';
  expect(validateEntries(data)[0]?.name).toBe('projects.0.url');
  project.values.url = 'https://example.org';
  expect(validateEntries(data)).toEqual([]);
  const form = prepareForm(
    { ...editorValues(), job_status: 'internship', skills: 'Go, SQL, Go' },
    { avatar: null, resume: null, download_allowed: true },
    data
  );
  expect(form.get('job_status')).toBe('internship');
  expect(form.getAll('skills[]')).toEqual(['Go', 'SQL']);
  expect(form.get('jobs')).toBe('[]');
  expect(form.get('download_allowed')).toBe('1');
  expect(form.has('resume')).toBe(false);
  expect(JSON.parse(String(form.get('projects')))[0].title).toBe('Кампус');
});
it('проверяет даты работы и обязательные поля', () => {
  const data = portfolioOf();
  Object.assign(data.jobs[0]!.values, { start: '2025-03', end: '2025-02' });
  expect(validateEntries(data).map(x => x.name)).toEqual([
    'jobs.0.company',
    'jobs.0.position',
    'jobs.0.end',
  ]);
});

it('сериализует выбранные файлы и несколько мест работы', () => {
  const data = portfolioOf();
  const row = data.jobs[0]!;
  Object.assign(row.values, { company: 'Лаборатория', position: 'Стажёр', start: '2024-01' });
  data.jobs.push({ id: 42, values: { ...row.values, company: 'Кампус' } });
  const resume = new File(['%PDF-'], 'cv.pdf');
  const avatar = new File(['photo'], 'photo.jpg');
  const form = prepareForm(editorValues(), { resume, avatar, download_allowed: false }, data);
  expect(JSON.parse(String(form.get('jobs')))).toHaveLength(2);
  expect((form.get('resume') as File).name).toBe('cv.pdf');
  expect((form.get('avatar') as File).name).toBe('photo.jpg');
});

it('связывает диплом с мероприятием после пропуска пустых строк', () => {
  const data = portfolioOf();
  const diploma = new File(['scan'], 'award.jpg');
  data.events.push({ id: 9, values: { type: 'contest', title: 'Кубок' }, diploma });
  const form = prepareForm(
    editorValues(),
    { resume: null, avatar: null, download_allowed: false },
    data
  );
  expect((form.get('diplomas[0]') as File).name).toBe('award.jpg');
  expect(validateEntries(data)).toEqual([]);
  data.events[1]!.diploma = new File(['x'], 'bad.svg');
  expect(validateEntries(data)[0]?.name).toBe('events.1.diploma');
});

it('uses the quick update only for a standalone job status change', () => {
  const before = new FormData();
  const after = new FormData();
  for (const form of [before, after]) {
    form.append('skills[]', 'SQL');
    form.append('skills[]', 'Git');
  }
  after.set('job_status', 'active');
  expect(onlyJobStatusChanged(before, after)).toBe(true);
  after.append('skills[]', 'Python');
  expect(onlyJobStatusChanged(before, after)).toBe(false);
  after.delete('skills[]');
  expect(onlyJobStatusChanged(before, after)).toBe(false);
});
