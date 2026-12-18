import type { UiTheme } from './types';

export const emptyConfig = {
  slots: {
    root: 'mx-auto my-6 max-w-2xl rounded-2xl wrap-anywhere',
    title: 'font-bold tracking-tight',
    description: 'leading-relaxed text-subtle',
  },
  variants: { variant: { outline: { root: 'bg-white ring-stroke', title: 'text-ink' } } },
} satisfies UiTheme['empty'];
