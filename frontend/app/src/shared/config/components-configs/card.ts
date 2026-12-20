import type { UiTheme } from './types';

export const cardConfig = {
  slots: {
    root: 'min-w-0 rounded-2xl wrap-anywhere shadow-[0_3px_12px_#37247605] sm:rounded-[20px]',
    body: 'p-4 sm:p-6',
  },
  variants: { variant: { outline: { root: 'bg-white ring-stroke divide-stroke' } } },
} satisfies UiTheme['card'];
