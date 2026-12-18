import type { UiTheme } from './types';

import { controlBase, controlError, controlOutline } from './input';

export const inputDateConfig = {
  slots: { base: controlBase, segment: 'text-ink data-placeholder:text-subtle' },
  variants: {
    size: {
      md: {
        base: 'flex h-14 justify-start gap-0 px-4 pt-5 pb-1 text-base/6',
        trailing: 'pe-4',
        segment: 'px-0 data-[segment=month]:w-auto data-[segment=year]:w-auto',
      },
    },
    variant: { outline: controlOutline },
  },
  compoundVariants: [{ color: 'error', variant: 'outline', highlight: true, class: controlError }],
} satisfies UiTheme['inputDate'];
