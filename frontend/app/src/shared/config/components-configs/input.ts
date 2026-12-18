import type { UiTheme } from './types';

export const controlBase =
  'w-full rounded-xl font-medium text-ink transition-[box-shadow,background-color] duration-200 disabled:cursor-not-allowed disabled:opacity-60';
export const controlOutline = 'bg-white ring-1 ring-inset ring-stroke hover:ring-primary/50';
export const controlFocus =
  'focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none';
export const controlError = 'ring-2 ring-error hover:ring-error focus-visible:ring-error';

export const inputConfig = {
  slots: { root: 'w-full min-w-0', base: controlBase },
  variants: { variant: { outline: controlOutline } },
  compoundVariants: [
    { color: 'primary', variant: 'outline', class: controlFocus },
    { color: 'error', variant: 'outline', highlight: true, class: controlError },
  ],
} satisfies UiTheme['input'];

export const floatingBase = 'peer min-h-14 px-4 pt-5 pb-1 text-base/6 placeholder:text-transparent';
