import type { UiTheme } from './types';

export const badgeConfig = {
  slots: { base: 'max-w-full whitespace-normal wrap-anywhere' },
  variants: { size: { md: { base: 'rounded-lg px-2.5 py-1 text-xs' } } },
  compoundVariants: [
    { color: 'primary', variant: 'soft', class: 'bg-lilac text-primary font-semibold' },
    { color: 'neutral', variant: 'soft', class: 'bg-canvas text-ink' },
  ],
} satisfies UiTheme['badge'];
