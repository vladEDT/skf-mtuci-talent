import type { Meta, StoryObj } from '@nuxtjs/storybook';

import UFormField from '@nuxt/ui/components/FormField.vue';
import { ref } from 'vue';

import { FloatInput } from '@/shared/ui/float-input';

const meta = {
  title: 'Поля/Состояния формы',
  component: UFormField,
  args: { name: 'company', help: 'Название видно только сотруднику.' },
  render: args => ({
    components: { UFormField, FloatInput },
    setup() {
      return { args, company: ref('') };
    },
    template:
      '<UFormField v-bind="args" class="mx-auto my-10 max-w-sm"><FloatInput v-model="company" label="Компания" /></UFormField>',
  }),
} satisfies Meta<typeof UFormField>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Help: Story = {};
export const Invalid: Story = { args: { error: 'Укажите название компании.' } };
