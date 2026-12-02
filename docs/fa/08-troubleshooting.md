---
title: عیب‌یابی
lang: fa
order: 8
---

# عیب‌یابی

## اینستالر خطای ۴۰۳ می‌دهد

فایل `config/installed.lock` وجود دارد. برای نصب دوباره فقط همین فایل را حذف کنید.

## «اتصال برقرار نشد» در گام ۳

- هاست MySQL را بررسی کنید (`localhost` یا IP سرور).
- کاربر پایگاه داده باید دسترسی `CREATE` داشته باشد.
- اگر رمز شامل کاراکترهای خاص است، آن را بدون کوتیشن وارد کنید.

## توکن ربات پذیرفته نمی‌شود

- توکن را از `@BotFather` دوباره بگیرید.
- اگر سرور به `api.telegram.org` دسترسی ندارد، از پروکسی معتبر استفاده کنید.

## صفحه بدون CSS بالا می‌آید

مسیر `installer/assets/installer.css` را بررسی کنید؛ پوشهٔ `assets` باید کنار `index.php` باشد.

## بررسی سریع سلامت

```bash
curl -s https://example.com/health
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
