import type { StorybookConfig } from '@nuxtjs/storybook';

const config: StorybookConfig = {
  stories: ['../app/src/**/*.stories.ts'],
  framework: { name: '@nuxtjs/storybook', options: {} },
  core: { disableTelemetry: true },
  viteFinal(config) {
    config.define = { ...config.define, 'process.env.NODE_ENV': '"development"' };
    return config;
  },
};
export default config;
