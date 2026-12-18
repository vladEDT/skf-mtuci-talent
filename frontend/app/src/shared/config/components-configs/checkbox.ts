import type { UiTheme } from './types';

export const checkboxConfig = {
  slots: { label: 'cursor-pointer font-medium text-ink', base: 'cursor-pointer rounded-md' },
} satisfies UiTheme['checkbox'];
