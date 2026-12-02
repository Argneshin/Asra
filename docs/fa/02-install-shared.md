---
title: نصب روی هاست اشتراکی
lang: fa
order: 2
---

# نصب روی هاست اشتراکی

## گام‌ها

1. محتویات `apps/shared/` را در `public_html` آپلود کنید
   (`public/`، `installer/`، `src/`، `composer.json`، `.htaccess`).
2. پوشهٔ `db/` را هم در ریشهٔ هاست قرار دهید؛ اینستالر فایل `db/schema.sql` را می‌خواند.
3. نشانی `https://example.com/installer/` را باز کنید.
4. هشت گام را به‌ترتیب انجام دهید:
   خوش‌آمد → پیش‌نیازها → پایگاه داده → ربات → NoaPay → مدیر → نصب → پایان.
5. در پایان، پوشهٔ `installer/` را از سرور **حذف** کنید.

## چه چیزی ساخته می‌شود

- `config/.env` با مجوز `0600`
- `config/installed.lock` که اجرای دوبارهٔ اینستالر را با خطای ۴۰۳ متوقف می‌کند
- جدول‌های MySQL طبق `db/schema.sql`

## پیش‌نیازها

PHP 8.2+، افزونه‌های `pdo_mysql`، `curl`، `openssl`، `mbstring`، `json` و
قابل‌نوشتن بودن پوشه‌های `config/`، `storage/` و `logs/`.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
