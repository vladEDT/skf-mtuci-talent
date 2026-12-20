import type { UiTheme } from './types';

export const accordionConfig = {
  slots: {
    root: 'flex min-w-0 flex-col gap-2',
    item: 'rounded-xl border border-transparent bg-canvas px-3.5 transition-colors duration-200 last:border-b hover:bg-lilac/70 data-[state=open]:border-stroke data-[state=open]:bg-violet-50/60',
    trigger:
      'min-h-12 cursor-pointer gap-2.5 rounded-lg py-3 text-left text-sm font-bold text-primary focus-visible:outline-2 focus-visible:outline-primary',
    leadingIcon: 'size-4.5 shrink-0',
    trailingIcon:
      'size-4 shrink-0 text-primary transition-transform duration-300 motion-reduce:transition-none',
    label: 'min-w-0 flex-1 wrap-anywhere',
    body: 'border-t border-stroke/80 py-3.5 text-sm leading-6 whitespace-pre-line wrap-anywhere text-ink',
  },
} satisfies UiTheme['accordion'];
