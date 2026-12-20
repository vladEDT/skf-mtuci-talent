import type { UiTheme } from './types';

import { controlBase, controlError, controlFocus, controlOutline } from './input';

export const selectMenuConfig = {
  slots: {
    base: controlBase,
    content: 'rounded-xl bg-white shadow-xl ring-stroke',
    item: 'rounded-lg px-3 py-2 text-sm text-ink data-highlighted:before:bg-lilac data-[state=checked]:text-primary',
    itemLabel: 'whitespace-normal wrap-break-word',
    value: 'truncate',
    viewport: 'overscroll-contain p-1.5',
  },
  variants: {
    size: { md: { base: 'h-14 ps-4 pe-14 pt-5 pb-1 text-sm' } },
    variant: { outline: controlOutline },
  },
  compoundVariants: [
    {
      variant: 'outline',
      color: 'primary',
      class: controlFocus + ' data-[state=open]:ring-2 data-[state=open]:ring-primary',
    },
    { variant: 'outline', color: 'error', highlight: true, class: controlError },
  ],
} satisfies UiTheme['selectMenu'];
