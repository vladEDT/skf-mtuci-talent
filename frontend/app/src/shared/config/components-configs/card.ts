import type { UiTheme } from './types';

export const cardConfig = {
  slots: { root: 'min-w-0 rounded-2xl wrap-anywhere shadow-xs', body: 'p-4 sm:p-6' },
  variants: { variant: { outline: { root: 'bg-white ring-stroke divide-stroke' } } },
} satisfies UiTheme['card'];
