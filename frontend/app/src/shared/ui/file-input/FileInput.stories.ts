import type { Meta, StoryObj } from '@nuxtjs/storybook';

import FileInput from './FileInput.vue';

const meta = {
  title: 'Поля/Документ',
  component: FileInput,
  args: { kind: 'resume' },
} satisfies Meta<typeof FileInput>;
export default meta;
export const Empty: StoryObj<typeof meta> = {};
export const Saved: StoryObj<typeof meta> = { args: { current: 'Резюме_Анна_Орлова.pdf' } };
export const Diploma: StoryObj<typeof meta> = {
  args: { kind: 'diploma', current: 'Диплом участника студенческого хакатона.pdf' },
};
