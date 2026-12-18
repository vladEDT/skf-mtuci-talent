import type { Meta, StoryObj } from '@nuxtjs/storybook';

import UButton from '@nuxt/ui/components/Button.vue';

import { inverseButton } from './button';

const meta = {
  title: 'Компоненты/Кнопка',
  component: UButton,
  args: { label: 'Получить код', size: 'xl' },
} satisfies Meta<typeof UButton>;
export default meta;
type Story = StoryObj<typeof meta>;
export const Primary: Story = {};
export const Loading: Story = { args: { loading: true } };
export const Outline: Story = {
  args: { variant: 'outline', label: 'Скачать', icon: 'i-lucide-download' },
};
export const Inverse: Story = {
  args: { ...inverseButton, label: 'Каталог', icon: 'i-lucide-layout-grid' },
  decorators: [() => ({ template: '<div class="bg-primary p-4"><story /></div>' })],
};
