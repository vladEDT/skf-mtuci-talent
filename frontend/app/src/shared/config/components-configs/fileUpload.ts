import type { UiTheme } from './types';

export const fileUploadConfig = {
  slots: {
    base: 'rounded-xl border-dashed border-stroke hover:bg-lilac/40',
    icon: 'text-primary',
    label: 'text-sm font-bold text-ink',
    description: 'text-xs/5 text-subtle',
  },
} satisfies UiTheme['fileUpload'];
