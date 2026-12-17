import { expect, it } from 'vitest';

import { editorValues, prepareForm } from './studentForm';

it('передаёт курс, списки навыков, участие и согласие в формате Laravel', () => {
  const values = { ...editorValues(), course: '3', skills: 'Python, SQL, Python', tools: 'Git' };
  const body = new FormData();
  body.set('contest', 'on');
  body.set('download_allowed', 'on');
  expect(prepareForm(body, values)).toBe('');
  expect(body.getAll('skills[]')).toEqual(['Python', 'SQL']);
  expect(body.getAll('tools[]')).toEqual(['Git']);
  expect(body.get('course')).toBe('3');
  expect(body.get('contest')).toBe('1');
  expect(body.get('hackathon')).toBe('0');
  expect(body.get('download_allowed')).toBe('1');
  expect(body.has('resume')).toBe(false);
});
it('требует курс и хотя бы один навык', () => {
  const values = editorValues();
  expect(prepareForm(new FormData(), values)).toContain('курс');
  values.course = '1';
  expect(prepareForm(new FormData(), values)).toContain('навык');
});
it('отклоняет слишком большой PDF', () => {
  const body = new FormData();
  body.set('resume', new File([new Uint8Array(5 * 1024 * 1024 + 1)], 'cv.pdf'));
  expect(prepareForm(body, { ...editorValues(), course: '1', skills: 'SQL' })).toContain('5 МБ');
});
