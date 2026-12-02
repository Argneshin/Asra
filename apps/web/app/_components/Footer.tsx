import { FOOTER_TEXT } from '@asra/core';

/**
 * The mandatory branding footer. Rendered by the root layout on every page.
 * The text lives once, in @asra/core branding (mirrored in PHP Branding.php).
 */
export function Footer(): JSX.Element {
  return (
    <footer className="asra-footer" dir="rtl" lang="fa">
      <p>{FOOTER_TEXT}</p>
    </footer>
  );
}

export default Footer;
