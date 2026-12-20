import type { Meta, StoryObj } from '@nuxtjs/storybook';

import ApplicationCard from './ApplicationCard.vue';

const item = {
  id: 1,
  logo: null,
  company: 'Лаборатория связи',
  job_title: 'Стажёр в команду веб-разработки',
  status: 'reviewing' as const,
  created_at: '2026-12-18T10:00:00Z',
  updated_at: '2026-12-20T08:00:00Z',
  message: 'Хочу применить опыт разработки на PHP в вашей команде.',
  rejection_reason: null,
};
const meta = {
  title: 'Вакансии/Мои отклики',
  component: ApplicationCard,
  args: { item },
  decorators: [() => ({ template: '<div class="mx-auto max-w-xl"><story/></div>' })],
} satisfies Meta<typeof ApplicationCard>;
export default meta;
export const Reviewing: StoryObj<typeof meta> = {};
export const Rejected: StoryObj<typeof meta> = {
  args: {
    item: {
      ...item,
      status: 'rejected',
      rejection_reason:
        'Для проекта нужен опыт настройки PostgreSQL. Добавьте пример работы с базой данных в портфолио.',
    },
  },
};

export const WithLogo: StoryObj<typeof meta> = {
  args: { item: { ...item, logo: '/brand/mark.svg' } },
};
