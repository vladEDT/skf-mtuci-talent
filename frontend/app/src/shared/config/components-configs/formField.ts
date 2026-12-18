import type { UiTheme } from './types';

export const formFieldConfig = {
  slots: {
    root: 'min-w-0',
    container: 'mt-0',
    label: 'mb-2 text-sm font-bold text-ink',
    help: 'mt-1.5 text-xs/5 text-subtle',
    error: 'mt-1.5 text-sm/5 font-medium text-error',
  },
} satisfies UiTheme['formField'];
