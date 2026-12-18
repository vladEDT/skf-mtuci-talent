import { uiComponents } from '@/shared/config/components-configs';

export default defineAppConfig({
  ui: {
    colors: { primary: 'violet', neutral: 'slate', error: 'rose' },
    ...uiComponents,
  },
});
