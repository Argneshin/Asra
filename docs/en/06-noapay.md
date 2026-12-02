---
title: NoaPay
lang: en
order: 6
---

# NoaPay

## Variables

| Key | Meaning |
| --- | --- |
| `NOAPAY_BASE_URL` | Defaults to `https://noapay.org` |
| `NOAPAY_API_KEY` | API key, sent as `Authorization: Bearer` |
| `NOAPAY_WEBHOOK_SECRET` | Signature secret |
| `NOAPAY_USE_MOCK` | When `true`, nothing is sent to NoaPay |

## Webhook signature

```text
signed payload = "<t>.<raw body>"
v1             = hex(HMAC-SHA256(secret, signed payload))
header         = "t=<unix seconds>,v1=<hex>"
```

- Sign the **raw** body; re-serialised JSON breaks the signature.
- Skew greater than 300 seconds is rejected.
- TypeScript: `packages/core/src/utils/noapay-signature.ts`
- PHP: `apps/shared/src/Utils/NoaPaySignature.php`

## Tests

```bash
pnpm --filter @asra/core test
php apps/shared/tests/NoaPaySignatureTest.php
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
