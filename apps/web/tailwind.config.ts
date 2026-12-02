import type { Config } from 'tailwindcss';
import { theme as tokens } from './lib/theme';

const config: Config = {
  content: ['./app/**/*.{ts,tsx}', './lib/**/*.{ts,tsx}'],
  theme: {
    extend: {
      colors: {
        pearl: tokens.colors.pearl,
        pastelGreen: tokens.colors.pastelGreen,
        ink: tokens.colors.ink,
        danger: tokens.colors.danger,
        success: tokens.colors.success,
      },
      fontFamily: {
        sans: [...tokens.fontFamily.sans],
      },
      borderRadius: {
        md: tokens.borderRadius.md,
        lg: tokens.borderRadius.lg,
        xl: tokens.borderRadius.xl,
      },
    },
  },
  plugins: [],
};

export default config;
