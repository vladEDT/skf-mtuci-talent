import { expect, it } from 'vitest';

import { usePortfolioSection } from './usePortfolioSection';

it('показывает все компетенции и раскрывает списки независимо', () => {
  const section = { title: 'Проекты', icon: '', count: 7 };
  const skills = usePortfolioSection({ ...section, alwaysVisible: true });
  const projects = usePortfolioSection({ ...section, layout: 'projects' });
  expect(usePortfolioSection({ ...section, layout: 'projects', count: 4 }).collapsible.value).toBe(
    false
  );
  const jobs = usePortfolioSection(section);
  expect(skills.visible.value).toBe(7);
  expect(skills.collapsible.value).toBe(false);
  expect(projects.visible.value).toBe(4);
  projects.toggle();
  expect(projects.visible.value).toBe(7);
  expect(jobs.visible.value).toBe(3);
  projects.toggle();
  expect(projects.visible.value).toBe(4);
  expect(usePortfolioSection({ ...section, count: 3 }).collapsible.value).toBe(false);
});
