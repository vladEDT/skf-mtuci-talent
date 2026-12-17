import type { Meta, StoryObj } from '@nuxtjs/storybook';

import { ref } from 'vue';

import FloatAutocomplete from './FloatAutocomplete.vue';

const meta = {
  title: 'Поля/Подсказки',
  component: FloatAutocomplete,
  args: {
    modelValue: '',
    label: 'Направление',
    maxlength: 200,
    load: async (q: string) =>
      ['Прикладная информатика', 'Радиотехника'].filter(s =>
        s.toLowerCase().includes(q.toLowerCase())
      ),
  },
  render: args => ({
    components: { FloatAutocomplete },
    setup() {
      const value = ref(args.modelValue);
      return { args, value };
    },
    template:
      '<div style="max-width:380px;margin:40px auto"><FloatAutocomplete v-bind="args" v-model="value"/></div>',
  }),
} satisfies Meta<typeof FloatAutocomplete>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Default: Story = {};
export const Skills: Story = {
  args: {
    label: 'Навыки',
    modelValue: 'Python, SQL',
    multiple: true,
    maxlength: 1000,
    load: async (q: string) =>
      ['Python', 'SQL', 'Kotlin', 'Rust'].filter(s => s.toLowerCase().includes(q.toLowerCase())),
  },
};
