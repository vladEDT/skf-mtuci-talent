import type { UiTheme } from './types';

import { inputConfig } from './input';

export const textareaConfig = {
  ...inputConfig,
  slots: { ...inputConfig.slots, base: inputConfig.slots.base + ' resize-y' },
} satisfies UiTheme['textarea'];
