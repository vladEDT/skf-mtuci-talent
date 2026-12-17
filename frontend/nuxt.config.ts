import { fileURLToPath } from 'node:url';

export default defineNuxtConfig({
  compatibilityDate: '2026-07-01',
  ssr: false,
  runtimeConfig: { public: { adminUrl: 'http://localhost:8080/admin' } },
  devtools: { enabled: false },
  modules: ['@nuxt/ui', '@pinia/nuxt', '@pinia/colada-nuxt', '@nuxt/eslint'],
  alias: { '@': fileURLToPath(new URL('./app/src', import.meta.url)) },
  css: ['~/assets/css/main.css', '~/assets/css/controls.css', '~/assets/css/identity.css'],
  ui: { fonts: false, colorMode: false },
  app: { head: { htmlAttrs: { lang: 'ru' }, title: 'Кадровый контур · СКФ МТУСИ' } },
  routeRules: { '/api/**': { proxy: 'http://api:8000/api/**' } },
});
