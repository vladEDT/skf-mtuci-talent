import type { UiTheme } from './types';

export const avatarConfig = {
  slots: {
    root: 'aspect-square shrink-0 rounded-2xl',
    image: 'object-cover',
    fallback: 'font-bold tracking-tight',
  },
  variants: {
    color: {
      primary: { root: 'bg-linear-to-br from-violet-100 to-violet-200', fallback: 'text-primary' },
      success: { root: 'bg-linear-to-br from-teal-50 to-teal-100', fallback: 'text-teal-800' },
      warning: {
        root: 'bg-linear-to-br from-orange-50 to-orange-100',
        fallback: 'text-orange-900',
      },
      info: { root: 'bg-linear-to-br from-blue-50 to-indigo-100', fallback: 'text-blue-900' },
    },
  },
} satisfies UiTheme['avatar'];
