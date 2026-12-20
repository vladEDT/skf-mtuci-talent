import type { UiTheme } from './types';

export const modalConfig = {
  slots: {
    content:
      'w-[calc(100vw-1.5rem)] max-h-[calc(100dvh-1.5rem)] rounded-2xl ring-stroke divide-stroke shadow-[0_24px_80px_#21104b30] sm:rounded-3xl',
    overlay: 'bg-[#190e3d]/45 backdrop-blur-[3px]',
    header: 'gap-3 px-5 py-4 sm:px-7 sm:py-5 [&>div]:min-w-0',
    body: 'min-w-0 overscroll-contain p-5 sm:p-7',
    footer: 'flex-wrap gap-2 px-5 py-4 sm:px-7 sm:py-5 [&>div]:min-w-0',
    close: 'size-10 shrink-0 rounded-xl bg-canvas text-primary hover:bg-lilac',
    title: 'text-lg font-bold tracking-tight wrap-anywhere text-ink sm:text-xl',
    description: 'text-sm leading-5 wrap-anywhere text-subtle',
  },
} satisfies UiTheme['modal'];
