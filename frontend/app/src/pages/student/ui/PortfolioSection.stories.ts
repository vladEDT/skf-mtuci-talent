import type { Meta, StoryObj } from '@nuxtjs/storybook';

import PortfolioItem from './PortfolioItem.vue';
import PortfolioSection from './PortfolioSection.vue';
import WorkItem from './WorkItem.vue';

const meta = {
  title: 'Студенты/Портфолио',
  component: PortfolioSection,
  args: { title: 'Проекты', icon: 'i-lucide-folder-code', layout: 'projects', count: 2 },
  render: args => ({
    components: { PortfolioSection, PortfolioItem, WorkItem },
    setup() {
      return { args };
    },
    template: `
 <div class="mx-auto max-w-4xl divide-y divide-stroke rounded-2xl bg-white p-4">
 <PortfolioSection v-bind="args">
 <PortfolioItem title="Запись на консультации" url="https://example.com/#consultations" description="Разработка API и проектирование базы данных." />
 <PortfolioItem title="Личный кабинет студента" description="Веб-приложение на Nuxt."/>
 </PortfolioSection>
 <PortfolioSection title="Опыт работы" icon="i-lucide-briefcase-business" :count="2">
 <WorkItem position="Full-stack developer" company="Учебная лаборатория" dates="май 2025 — по настоящее время" />
 <WorkItem position="Стажёр" company="Центр разработки" dates="март 2025 — апрель 2025"/>
 </PortfolioSection>
 <PortfolioSection v-slot="{limit}" title="Достижения" icon="i-lucide-trophy" layout="achievements" :count="4">
 <PortfolioItem v-for="title in ['Код кампуса','Студенческий стартап','Цифровые технологии','Кубок факультета'].slice(0,limit)" :key="title" :title="title" description="Конкурс" achievement result="Финалист"/>
 </PortfolioSection>
 </div>`,
  }),
} satisfies Meta<typeof PortfolioSection>;
export default meta;
export const Profile: StoryObj<typeof meta> = {};
