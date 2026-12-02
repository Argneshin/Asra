---
title: مینی‌اپ
lang: fa
order: 4
---

# مینی‌اپ

مینی‌اپ تلگرام با Next.js 14 (App Router، خروجی استاتیک) و رابط فارسی راست‌به‌چپ ساخته می‌شود.

## وضعیت

در فاز ۰ فقط صفحهٔ placeholder در `apps/web/app/page.tsx` وجود دارد.
تأیید `initData` از همین حالا در `packages/core/src/utils/telegram-auth.ts` آماده است.

## تأیید initData

```text
data_check_string = همهٔ فیلدها به‌جز hash، مرتب‌شده، به شکل k=v و جداشده با newline
secret_key        = HMAC-SHA256(key="WebAppData", message=<bot token>)
hash              = hex(HMAC-SHA256(key=secret_key, message=data_check_string))
```

- `auth_date` قدیمی‌تر از `MINIAPP_INITDATA_MAX_AGE_SECONDS` رد می‌شود.
- امضا با مقایسهٔ ثابت‌زمان بررسی می‌شود.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
