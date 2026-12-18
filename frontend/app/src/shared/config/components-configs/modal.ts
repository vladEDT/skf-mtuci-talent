import type { UiTheme } from './types';

export const modalConfig = {
  slots: {
    content: 'rounded-2xl ring-stroke divide-stroke',
    title: 'text-lg font-bold tracking-tight text-ink',
    description: 'text-subtle',
  },
} satisfies UiTheme['modal'];
