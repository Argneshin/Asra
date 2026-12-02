---
title: Mini App
lang: en
order: 4
---

# Mini App

The Telegram Mini App is a Next.js 14 App Router project with a static export,
Persian copy and a right-to-left layout.

## Status

Phase 0 ships only the placeholder page in `apps/web/app/page.tsx`.
`initData` verification already lives in `packages/core/src/utils/telegram-auth.ts`.

## initData verification

```text
data_check_string = all fields except hash, sorted, "k=v", joined by a newline
secret_key        = HMAC-SHA256(key="WebAppData", message=<bot token>)
hash              = hex(HMAC-SHA256(key=secret_key, message=data_check_string))
```

- An `auth_date` older than `MINIAPP_INITDATA_MAX_AGE_SECONDS` is rejected.
- Digests are compared in constant time.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
