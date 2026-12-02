'use client';

import { createContext, useContext, useMemo, type ReactNode } from 'react';
import { defaultTheme, type ThemeTokens } from '@/lib/theme';

const ThemeContext = createContext<ThemeTokens>(defaultTheme);

/** Phase 0: a single light theme, provided through context so pages read tokens, never literals. */
export function ThemeProvider({ children }: { children: ReactNode }): JSX.Element {
  const value = useMemo(() => defaultTheme, []);
  return <ThemeContext.Provider value={value}>{children}</ThemeContext.Provider>;
}

export function useTheme(): ThemeTokens {
  return useContext(ThemeContext);
}

export default ThemeProvider;
