import { expect, it } from 'vitest';

import { editorValues } from './studentForm';
import { validateProfile } from './validation';

const extras = { resume: null, avatar: null, download_allowed: false };

it('возвращает ошибки по ключам UFormField и сохраняет старое резюме при редактировании', () => {
  const values = editorValues();
  expect(validateProfile(values, extras, true, {}).map(e => e.name)).toEqual([
    'name',
    'study_group',
    'course',
    'program',
    'skills',
    'resume',
  ]);
  Object.assign(values, {
    name: 'Анна Орлова',
    study_group: 'БПИ-31',
    course: '3',
    program: 'Информатика',
    skills: 'Python',
  });
  expect(validateProfile(values, extras, false, {})).toEqual([]);
  expect(
    validateProfile(values, extras, false, {
      tools: 'Сократите список.',
    }).map(e => e.name)
  ).toEqual(['tools']);
});

it('привязывает ошибку слишком большого PDF к загрузке', () => {
  const resume = new File([new Uint8Array(5 * 1024 * 1024 + 1)], 'cv.pdf');
  const errors = validateProfile(editorValues(), { ...extras, resume }, true, {});
  expect(errors.find(e => e.name === 'resume')?.message).toContain('5 МБ');
});
