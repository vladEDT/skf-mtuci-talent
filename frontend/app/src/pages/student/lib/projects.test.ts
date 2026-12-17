import { expect, it } from 'vitest';

import { projects } from './projects';

it('разбивает опыт на проекты и сохраняет многострочное описание', () => {
  expect(projects('Сервис\r\nAPI\r\nТесты\r\n\r\nСтажировка')).toEqual([
    { title: 'Сервис', description: 'API\nТесты' },
    { title: 'Стажировка', description: '' },
  ]);
  expect(projects(null)).toEqual([]);
});
