import { fileURLToPath } from 'node:url';

export default defineNuxtConfig({
  compatibilityDate: '2026-07-01',
  ssr: false,
  runtimeConfig: { public: { adminUrl: process.env.NUXT_PUBLIC_ADMIN_URL || 'http://localhost:8080/admin' } },
  devtools: { enabled: false },
  modules: ['@nuxt/ui', '@pinia/nuxt', '@pinia/colada-nuxt', '@nuxt/eslint'],
  alias: { '@': fileURLToPath(new URL('./app/src', import.meta.url)) },
  css: ['~/assets/css/main.css', '~/assets/css/controls.css', '~/assets/css/identity.css'],
  ui: { fonts: false, colorMode: false },
  app: {
    head: {
      htmlAttrs: { lang: 'ru' },
      title: 'Талант СКФ МТУСИ',
      meta: [
        { name: 'theme-color', content: '#38267c' },
        {
          name: 'description',
          content: 'Навыки, проекты и достижения студентов СКФ МТУСИ в одном каталоге.',
        },
      ],
      link: [
        { rel: 'icon', href: '/favicon.ico', sizes: '16x16 32x32 48x48' },
        { rel: 'icon', type: 'image/png', sizes: '32x32', href: '/favicon-32x32.png' },
        { rel: 'icon', type: 'image/svg+xml', sizes: 'any', href: '/favicon.svg' },
        { rel: 'apple-touch-icon', sizes: '180x180', href: '/apple-touch-icon.png' },
        { rel: 'mask-icon', href: '/brand/monochrome.svg', color: '#38267c' },
        { rel: 'manifest', href: '/site.webmanifest' },
      ],
    },
  },
  routeRules: { '/api/**': { proxy: 'http://api:8000/api/**' } },
});
