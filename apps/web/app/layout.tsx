import type { Metadata } from 'next';
import type { ReactNode } from 'react';
import { BRANDING } from '@asra/core';
import { Footer } from './_components/Footer';
import { ThemeProvider } from './_components/ThemeProvider';
import './globals.css';

export const metadata: Metadata = {
  title: `${BRANDING.nameFa} — ${BRANDING.name}`,
  description: `${BRANDING.nameFa} (${BRANDING.name}) by ${BRANDING.author}, ${BRANDING.organization}.`,
};

/** RTL, Persian, and the footer is always present — it is part of the layout, not the page. */
export default function RootLayout({ children }: { children: ReactNode }): JSX.Element {
  return (
    <html lang="fa" dir="rtl">
      <head>
        <link rel="preconnect" href="https://cdn.jsdelivr.net" />
        <link
          rel="stylesheet"
          href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css"
        />
      </head>
      <body className="min-h-screen bg-pearl-100 font-sans text-ink-900 antialiased">
        <ThemeProvider>
          <main className="mx-auto flex min-h-screen w-full max-w-3xl flex-col items-center justify-center px-6 py-16">
            {children}
          </main>
          <Footer />
        </ThemeProvider>
      </body>
    </html>
  );
}
