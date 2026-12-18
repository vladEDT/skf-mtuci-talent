import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import MonthPicker from './MonthPicker.vue';

const meta = {
  title: 'Поля/Период работы',
  component: MonthPicker,
  args: { label: 'Начало работы', modelValue: '2025-03', max: '2026-09', required: true },
  render: args => ({
    components: { MonthPicker },
    setup() {
      return { args, value: ref(args.modelValue) };
    },
    template:
      '<div class="mx-auto my-10 max-w-sm"><MonthPicker v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof MonthPicker>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Start: Story = {};
export const End: Story = {
  args: { label: 'Окончание работы', min: '2025-03', modelValue: '', required: false },
};
