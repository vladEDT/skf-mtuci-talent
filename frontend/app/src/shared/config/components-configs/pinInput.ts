import type { UiTheme } from './types';

import { controlBase, controlError, controlFocus, controlOutline } from './input';

export const pinInputConfig = {
  slots: { root: 'grid w-full grid-cols-6 items-center', base: controlBase },
  variants: {
    size: {
      md: {
        root: 'gap-1.5 sm:gap-2',
        base: 'm-0 h-12 w-full min-w-0 p-0 text-center text-xl/normal font-bold tracking-normal tabular-nums indent-0 placeholder:text-transparent placeholder-shown:not-focus:bg-[radial-gradient(circle_at_center,var(--color-dot)_2.7px,transparent_3px)] sm:h-14',
      },
    },
    variant: { outline: controlOutline },
  },
  compoundVariants: [
    { color: 'primary', variant: 'outline', class: controlFocus },
    { color: 'error', variant: 'outline', highlight: true, class: controlError },
  ],
} satisfies UiTheme['pinInput'];
