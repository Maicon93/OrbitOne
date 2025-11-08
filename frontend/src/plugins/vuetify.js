import 'vuetify/styles'

import { createVuetify } from 'vuetify'
import * as directives from 'vuetify/directives'
import * as components from 'vuetify/components'

export const vuetify = createVuetify({
  components,
  directives,
  theme: {
    defaultTheme: 'light',
    themes: {
      light: {
        dark: false,
        colors: {
          background: '#EDF1F6',           // Fundo principal frio
          surface: '#FFFFFF',              // Cards, sidebar e navbar brancos
          'surface-bright': '#F8FAFC',     // Destaque leve
          'surface-hover': '#F3F6FB',      // Feedback de hover
          'surface-variant': '#E2E8F0',    // Bordas e divisores
          primary: '#3B82F6',
          'primary-lighten-1': '#60A5FA',
          'primary-darken-1': '#1E40AF',
          secondary: '#0EA5E9',
          error: '#DC2626',
          info: '#0284C7',
          success: '#16A34A',
          warning: '#CA8A04',
          'on-surface': '#1E293B',
          'on-background': '#1E293B',
          'on-primary': '#FFFFFF',
          'on-secondary': '#FFFFFF',
          'on-surface-variant': '#64748B',
          // Sidebar e Navbar mesma cor dos cards (branco)
          'sidebar-bg': '#FFFFFF',
          'sidebar-text': '#1E293B',
          'sidebar-text-secondary': '#475569',
          'sidebar-active': '#1E40AF',
          'navbar-bg': '#FFFFFF',
        },
      },
      dark: {
        dark: true,
        colors: {
          background: '#090F1E',           // fundo mais profundo
          surface: '#1A2340',              // cards e tabelas
          'surface-bright': '#222E4E',     // hover / destaque
          'surface-hover': '#1F2B4C',
          'surface-variant': '#2C3A5D',
          primary: '#3B82F6',
          'primary-darken-1': '#1E40AF',
          'primary-lighten-1': '#60A5FA',  // hover mais claro
          secondary: '#06B6D4',
          error: '#F87171',
          info: '#38BDF8',
          success: '#22C55E',
          warning: '#EAB308',
          'on-surface': '#E2E8F0',
          'on-background': '#E2E8F0',
          'on-primary': '#FFFFFF',
          'on-secondary': '#0F172A',
          'on-surface-variant': '#94A3B8',
          'sidebar-bg': '#131B33',         // mais escuro que o body
          'sidebar-text': '#E2E8F0',
          'sidebar-text-secondary': '#94A3B8',
          'sidebar-active': '#3B82F6',
          'navbar-bg': '#1A2340',          // igual ao surface
        },
      },
    },
  },
})






export default vuetify
