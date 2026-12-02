---
title: API
lang: fa
order: 7
---

# API

## مسیرهای موجود (فاز ۰)

| متد | مسیر | پاسخ |
| --- | --- | --- |
| GET | `/health` | `{"ok":true,"version":"0.1.0"}` |

همین پاسخ از `apps/shared/public/index.php` روی هاست اشتراکی هم برگردانده می‌شود.

## مسیرهای آینده

| متد | مسیر | فاز |
| --- | --- | --- |
| POST | `/webhook/noapay` | ۰.۲.۰ |
| POST | `/api/miniapp/session` | ۰.۴.۰ |
| GET | `/api/admin/overview` | ۰.۵.۰ |

## قراردادها

- همیشه JSON با کلید `ok`.
- مبالغ همیشه عدد صحیح تومان.
- خطاها با کد HTTP معنادار و پیام کوتاه انگلیسی بازگردانده می‌شوند.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
