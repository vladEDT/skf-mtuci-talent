import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import SearchInput from './SearchInput.vue';

const meta = {
  title: 'Поля/Поиск',
  component: SearchInput,
  args: { modelValue: '', label: 'ФИО, группа или почта студента', submit: true },
  render: args => ({
    components: { SearchInput },
    setup() {
      const value = ref(args.modelValue);
      return { args, value };
    },
    template:
      '<div style="max-width:380px;margin:40px auto"><SearchInput v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof SearchInput>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Default: Story = {};
