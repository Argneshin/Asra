---
title: درگاه NoaPay
lang: fa
order: 6
---

# درگاه NoaPay

## متغیرها

| کلید | توضیح |
| --- | --- |
| `NOAPAY_BASE_URL` | پیش‌فرض `https://noapay.org` |
| `NOAPAY_API_KEY` | کلید API، در هدر `Authorization: Bearer` |
| `NOAPAY_WEBHOOK_SECRET` | کلید امضای وب‌هوک |
| `NOAPAY_USE_MOCK` | در حالت `true` هیچ تماسی با درگاه انجام نمی‌شود |

## امضای وب‌هوک

```text
signed payload = "<t>.<raw body>"
v1             = hex(HMAC-SHA256(secret, signed payload))
header         = "t=<unix seconds>,v1=<hex>"
```

- بدنه باید **خام** باشد؛ JSON دوباره‌سازی‌شده امضا را می‌شکند.
- اختلاف زمانی بیش از ۳۰۰ ثانیه رد می‌شود.
- پیاده‌سازی TS: `packages/core/src/utils/noapay-signature.ts`
- پیاده‌سازی PHP: `apps/shared/src/Utils/NoaPaySignature.php`

## آزمون

```bash
pnpm --filter @asra/core test
php apps/shared/tests/NoaPaySignatureTest.php
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
