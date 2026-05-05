import type { NuxtConfig } from '@nuxt/config'

export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  
  modules: [
    '@nuxtjs/tailwindcss',
    '@pinia/nuxt',
    '@vueuse/nuxt',
    '@nuxt/icon'
  ],

  app: {
    head: {
      title: 'PharmaExpress - Your Trusted Pharmacy',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'PharmaExpress - Trusted online pharmacy in Bangladesh. Genuine medicines, fast delivery, 24/7 service.' },
        { name: 'keywords', content: 'pharmacy, medicine, online pharmacy Bangladesh, healthcare, medicine delivery' },
        { property: 'og:title', content: 'PharmaExpress - Your Trusted Pharmacy' },
        { property: 'og:description', content: 'Genuine medicines with fast delivery across Bangladesh' },
        { property: 'og:type', content: 'website' },
      ],
      link: [
        { rel: 'icon', type: 'image/x-icon', href: '/favicon.ico' },
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: '' },
        { 
          rel: 'stylesheet', 
          href: 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Hind+Siliguri:wght@400;500;600;700&display=swap'
        },
      ],
      htmlAttrs: {
        lang: 'en',
      },
    },
  },

  css: ['~/assets/css/main.css'],

  routeRules: {
    '/': { prerender: true },
    '/products/**': { swr: 3600 },
    '/categories/**': { swr: 3600 },
  },

  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://localhost:8000/api',
      siteName: 'PharmaExpress',
      currency: '৵',
      currencyCode: 'BDT',
    },
  },
})
