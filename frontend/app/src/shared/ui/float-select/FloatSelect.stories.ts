import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import FloatSelect from './FloatSelect.vue';

const meta = {
  title: 'Поля/Выбор',
  component: FloatSelect,
  args: {
    modelValue: '',
    label: 'Направление',
    clearable: true,
    items: [
      { value: '1', label: 'Прикладная информатика' },
      { value: '2', label: 'Радиотехника' },
    ],
  },
  render: args => ({
    components: { FloatSelect },
    setup() {
      const value = ref(args.modelValue);
      return { args, value };
    },
    template:
      '<div style="max-width:380px;margin:40px auto"><FloatSelect v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof FloatSelect>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Default: Story = {};
export const Filled: Story = { args: { modelValue: '1' } };
