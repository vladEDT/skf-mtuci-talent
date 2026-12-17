import type { Meta, StoryObj } from '@nuxtjs/storybook';

import SkillList from './SkillList.vue';

const meta = { title: 'Студенты/Навыки', component: SkillList } satisfies Meta<typeof SkillList>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Matched: Story = {
  args: { items: ['Python', 'SQL', 'FastAPI', 'Git'], highlight: ['Python', 'SQL'] },
};
export const Default: Story = { args: { items: ['Vue', 'Nuxt', 'Figma'], highlight: [] } };
