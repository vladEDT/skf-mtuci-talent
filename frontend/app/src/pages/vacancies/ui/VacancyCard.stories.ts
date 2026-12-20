import type { Meta, StoryObj } from '@nuxtjs/storybook';

import VacancyCard from './VacancyCard.vue';

const job = {
  id: 1,
  logo: null,
  required_skills: ['Python', 'SQL', 'Git'],
  visible_to_students: true,
  title: 'Стажёр в команду веб-разработки',
  company: 'Лаборатория связи',
  kind: 'internship',
  format: 'hybrid',
  city: 'Ростов-на-Дону',
  salary: 'от 45 000 ₽ в месяц',
  description:
    'Разрабатывайте сервисы для кампуса на PHP и Vue. Наставник поможет разобраться в проекте и подготовить первый релиз.',
  published_at: '2026-12-19T10:00:00Z',
  url: 'https://example.test/jobs',
};
const meta = {
  title: 'Вакансии/Карточка',
  component: VacancyCard,
  args: { manager: false, job },
  decorators: [() => ({ template: '<div class="mx-auto max-w-sm"><story/></div>' })],
} satisfies Meta<typeof VacancyCard>;
export default meta;
export const Published: StoryObj<typeof meta> = {};
export const Draft: StoryObj<typeof meta> = {
  args: { manager: true, job: { ...job, published_at: null } },
};

export const Applied: StoryObj<typeof meta> = { args: { job: { ...job, applied: true } } };
export const WithApplications: StoryObj<typeof meta> = {
  args: { manager: true, job: { ...job, applications_count: 5 } },
};

export const Recommended: StoryObj<typeof meta> = {
  args: { job: { ...job, match: { percent: 67, matched: ['Python', 'Git'], missing: ['SQL'] } } },
};

export const WithLogo: StoryObj<typeof meta> = {
  args: { job: { ...job, logo: '/brand/mark.svg' } },
};
