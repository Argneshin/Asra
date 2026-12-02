/**
 * Branding strings. Defined exactly once for the TypeScript surface.
 * The PHP surface mirrors these in `apps/shared/src/Branding.php`.
 * Never inline these strings anywhere else: import them.
 */
export const BRANDING = {
  name: 'Asra',
  nameFa: 'اسرا',
  botUsername: 'isAsra',
  author: '𝐃𝐞𝐯𝐏𝐚𝐫𝐬𝐢',
  organization: '𝐀𝐫𝐠𝐧𝐞𝐬𝐡𝐢𝐧',
  organizationLatin: 'Argnestin',
  locale: 'fa',
  direction: 'rtl',
  footerText: 'Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee',
  footerHtml:
    '<footer class="asra-footer" dir="rtl" lang="fa">Copyright © Argnestin · No Magic, No Tricks, Just DevParsi &amp; Coffee</footer>',
} as const;

/** Plain-text footer, for bot messages and email/PDF text parts. */
export const FOOTER_TEXT: string = BRANDING.footerText;

/** Bot deep link, e.g. `https://t.me/isAsra`. */
export const BOT_URL: string = `https://t.me/${BRANDING.botUsername}`;

/**
 * Server-side footer helper (HTML/PDF/email).
 * Any server-rendered page MUST call this instead of hard-coding the notice.
 */
export function renderFooter(): string {
  return BRANDING.footerHtml;
}

/** Footer for plain-text channels (Telegram HTML messages, email text parts). */
export function renderFooterText(): string {
  return BRANDING.footerText;
}
