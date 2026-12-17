import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import FloatInput from './FloatInput.vue';

const meta = {
  title: 'Поля/Поле ввода',
  component: FloatInput,
  args: { modelValue: '', label: 'Название компании' },
  render: args => ({
    components: { FloatInput },
    setup() {
      const value = ref(args.modelValue);
      return { args, value };
    },
    template:
      '<div style="max-width:380px;margin:40px auto"><FloatInput v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof FloatInput>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Default: Story = {};
export const Filled: Story = { args: { modelValue: 'СКФ МТУСИ' } };
export const Invalid: Story = { args: { error: 'Укажите название компании' } };
export const Multiline: Story = { args: { label: 'Опыт и проекты', rows: 4 } };
