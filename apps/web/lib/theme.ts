/**
 * Design tokens — Pearl White & Pastel Green (مرواریدی + سبز پاستیلی).
 * Shared by tailwind.config.ts and the runtime ThemeProvider.
 * `apps/shared/installer/assets/installer.css` duplicates these values on
 * purpose, so the installer has no build-time dependency on this app.
 */
export const theme = {
  colors: {
    pearl: {
      50: '#FCFDFC',
      100: '#F7FAF7',
      200: '#EFF5EF',
      300: '#E3EEE3',
    },
    pastelGreen: {
      50: '#F0F9F1',
      100: '#DCF2DE',
      200: '#B8E5BC',
      300: '#8FD495',
      400: '#6BC072',
      500: '#4FA857',
      600: '#3D8A44',
      700: '#2F6B35',
    },
    ink: {
      900: '#1F2A22',
      700: '#3B4A3F',
      500: '#6B7A6E',
      300: '#A8B3AB',
    },
    danger: {
      500: '#D14D4D',
      600: '#B23A3A',
    },
    success: {
      500: '#4FA857',
      600: '#3D8A44',
    },
  },
  fontFamily: {
    sans: ['Vazirmatn', 'system-ui', 'sans-serif'],
  },
  borderRadius: {
    md: '12px',
    lg: '16px',
    xl: '22px',
  },
} as const;

export type ThemeTokens = typeof theme;

/** Light theme only in phase 0. */
export const defaultTheme: ThemeTokens = theme;
