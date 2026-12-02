---
title: Install on Cloudflare Workers
lang: en
order: 1
---

# Install on Cloudflare Workers

## Steps

1. Fork the repository: <https://github.com/Argnestin/asra/fork>
2. In your fork, open **Settings → Secrets and variables → Actions** and add:
   `CLOUDFLARE_API_TOKEN`, `CLOUDFLARE_ACCOUNT_ID`, `TELEGRAM_BOT_TOKEN`,
   `TELEGRAM_ADMIN_USER_ID`, `NOAPAY_API_KEY`, `NOAPAY_WEBHOOK_SECRET`, `WEB_SESSION_SECRET`.
3. Click the **Deploy to Cloudflare** button in [`DEPLOY.md`](../../DEPLOY.md) and paste the same secrets.
4. When it finishes, `https://<worker>/health` must return:

```json
{"ok":true,"version":"0.1.0"}
```

## Wrangler configuration

- One config: `/wrangler.toml` at the repo root, used by the Deploy button, CI and local
  dev (`pnpm --filter @asra/worker dev` passes `--config ../../wrangler.toml`).
- Replace `database_id` and the KV namespace id in that one file before deploying.

## Database migration

```bash
wrangler d1 execute ASRA_DB --file=./db/schema.sql --remote
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
