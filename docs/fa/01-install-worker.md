---
title: نصب روی Cloudflare Workers
lang: fa
order: 1
---

# نصب روی Cloudflare Workers

## گام‌ها

1. مخزن را فورک کنید: <https://github.com/Argnestin/asra/fork>
2. در مخزن فورک‌شده، از مسیر **Settings → Secrets and variables → Actions** این سکرت‌ها را اضافه کنید:
   `CLOUDFLARE_API_TOKEN`، `CLOUDFLARE_ACCOUNT_ID`، `TELEGRAM_BOT_TOKEN`،
   `TELEGRAM_ADMIN_USER_ID`، `NOAPAY_API_KEY`، `NOAPAY_WEBHOOK_SECRET`، `WEB_SESSION_SECRET`.
3. دکمهٔ **Deploy to Cloudflare** را در [`DEPLOY.md`](../../DEPLOY.md) بزنید و همان سکرت‌ها را وارد کنید.
4. پس از پایان، نشانی `https://<worker>/health` باید برگرداند:

```json
{"ok":true,"version":"0.1.0"}
```

## تنظیمات wrangler

- تنها فایل تنظیمات: `/wrangler.toml` در ریشهٔ مخزن؛ دکمهٔ Deploy، CI و توسعهٔ محلی
  (`pnpm --filter @asra/worker dev` با `--config ../../wrangler.toml`) همه همین را می‌خوانند.
- پیش از استقرار، `database_id` و شناسهٔ KV را فقط در همین یک فایل جایگزین کنید.

## مهاجرت پایگاه داده

```bash
wrangler d1 execute ASRA_DB --file=./db/schema.sql --remote
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
