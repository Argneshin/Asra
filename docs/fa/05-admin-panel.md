---
title: پنل مدیریت
lang: fa
order: 5
---

# پنل مدیریت

## وضعیت

فاز ۰ هیچ صفحهٔ مدیریتی ندارد. ساختار داده در جدول `admins` آماده است:
`owner`، `admin`، `support`.

## دامنهٔ اختیارات

| نقش | دسترسی |
| --- | --- |
| owner | همه‌چیز، از جمله تغییر نقش‌ها |
| admin | کاربران، فاکتورها، کانال‌های عضویت |
| support | مشاهده و پاسخ به کاربران |

## قواعد

- احراز هویت مدیر با `telegram_id` است؛ گذرواژه‌ای ذخیره نمی‌شود.
- هر صفحهٔ HTML باید کامپوننت فوتر یا `Branding::footerHtml()` را رندر کند.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
