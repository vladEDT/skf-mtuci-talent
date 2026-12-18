import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import CodeInput from './CodeInput.vue';

const meta = {
  title: 'Поля/Код из письма',
  component: CodeInput,
  args: { modelValue: '' },
  render: args => ({
    components: { CodeInput },
    setup() {
      const value = ref(args.modelValue);
      return { args, value };
    },
    template:
      '<div class="mx-auto my-10 max-w-[380px]"><CodeInput v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof CodeInput>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Default: Story = {};
