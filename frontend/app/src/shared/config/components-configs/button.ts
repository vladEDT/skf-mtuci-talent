import type { UiTheme } from './types';

export const inverseButton = {
  color: 'neutral',
  variant: 'ghost',
  class:
    'text-white hover:text-white hover:bg-white/20 active:bg-white/25 focus-visible:outline-white',
} as const;

export const buttonConfig = {
  slots: {
    base: 'justify-center rounded-xl font-bold cursor-pointer [&>span.iconify]:shrink-0 max-sm:min-h-10 max-sm:whitespace-normal max-sm:wrap-anywhere motion-reduce:transition-none motion-safe:active:scale-[.98]',
  },
  variants: {
    size: { lg: { base: 'min-h-11 px-5 text-sm' }, xl: { base: 'min-h-14 px-6 text-base' } },
  },
  compoundVariants: [
    {
      variant: ['soft', 'ghost', 'outline', 'link', 'subtle'],
      class:
        'motion-safe:transition-[background-color,color,box-shadow,scale,border-color] motion-safe:duration-250 ease-out',
    },
    { color: 'primary', variant: 'soft', class: 'text-primary bg-lilac hover:bg-violet-100' },
    {
      color: 'primary',
      variant: 'outline',
      class:
        'bg-white text-primary ring-stroke hover:bg-lilac hover:ring-primary/30 active:bg-violet-50 disabled:bg-white aria-disabled:bg-white',
    },
    {
      color: 'primary',
      variant: 'solid',
      class:
        'text-white hover:text-white action-surface motion-safe:[transition:var(--action-transition)] hover:bg-primary active:bg-primary hover:shadow-[0_6px_16px_-4px_#39257e54] focus-visible:shadow-[0_6px_16px_-4px_#39257e54]',
    },
    { color: 'primary', variant: 'ghost', class: 'text-primary hover:bg-lilac hover:text-primary' },
  ],
} satisfies UiTheme['button'];
