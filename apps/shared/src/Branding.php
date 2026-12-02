<?php

declare(strict_types=1);

namespace Asra\Shared;

/**
 * Branding strings. Mirrors packages/core/src/config/branding.ts.
 * Every web page, HTML email and PDF MUST render footerHtml().
 */
final class Branding
{
    public const NAME = 'Asra';
    public const NAME_FA = 'اسرا';
    public const BOT_USERNAME = 'isAsra';
    public const AUTHOR = '𝐃𝐞𝐯𝐏𝐚𝐫𝐬𝐢';
    public const ORGANIZATION = '𝐀𝐫𝐠𝐧𝐞𝐬𝐡𝐢𝐧';
    public const ORGANIZATION_LATIN = 'Argnestin';
    public const LOCALE = 'fa';
    public const DIRECTION = 'rtl';
    public const FOOTER_TEXT = 'Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee';

    /** The mandatory footer, as HTML. */
    public static function footerHtml(): string
    {
        return '<footer class="asra-footer" dir="rtl" lang="fa">'
            . htmlspecialchars(self::FOOTER_TEXT, ENT_QUOTES | ENT_HTML5, 'UTF-8')
            . '</footer>';
    }

    /** The mandatory footer, as plain text (emails, PDF bodies, bot messages). */
    public static function footerText(): string
    {
        return self::FOOTER_TEXT;
    }

    public static function botUrl(): string
    {
        return 'https://t.me/' . self::BOT_USERNAME;
    }
}
