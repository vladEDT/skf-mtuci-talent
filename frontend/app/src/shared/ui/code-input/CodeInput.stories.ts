import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import CodeInput from './CodeInput.vue';

const meta = {
  title: 'Поля/Код из письма',
  component: CodeInput,
  args: { modelValue: '', invalid: false },
  render: args => ({
    components: { CodeInput },
    setup() {
      const value = ref(args.modelValue);
      return { args, value };
    },
    template:
      '<div style="max-width:380px;margin:40px auto"><CodeInput v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof CodeInput>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Default: Story = {};
export const Invalid: Story = { args: { invalid: true, modelValue: '123456' } };
