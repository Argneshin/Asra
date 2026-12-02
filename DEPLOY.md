# Deploy Asra to Cloudflare

[![Deploy to Cloudflare](https://deploy.workers.cloudflare.com/button)](https://deploy.workers.cloudflare.com/?url=https://github.com/Argnestin/asra)

The button does four things:

1. forks `Argneshin/Asra` into your own GitHub account,
2. prompts for the secrets below,
3. runs `wrangler deploy`,
4. runs `wrangler d1 execute ASRA_DB --file=./db/schema.sql --remote` after the deploy.

## Secrets you will be asked for

| Name | Required | Notes |
| --- | --- | --- |
| `TELEGRAM_BOT_TOKEN` | yes | From `@BotFather` |
| `TELEGRAM_ADMIN_USER_ID` | yes | Numeric Telegram id of the owner |
| `NOAPAY_API_KEY` | yes (phase 0 accepts empty with mock) | NoaPay API key |
| `NOAPAY_WEBHOOK_SECRET` | yes | NoaPay webhook signing secret |
| `WEB_SESSION_SECRET` | yes | Random 32+ byte string |

## Wrangler configuration: one file

`/wrangler.toml` at the repo root is the **only** Wrangler config. The Deploy button and
`.github/workflows/deploy-worker.yml` read it because the button only looks at the repository
root, and local development points at the same file:

```bash
pnpm --filter @asra/worker dev   # wrangler dev --config ../../wrangler.toml
```

Paths inside the config are resolved relative to the config file, so `main =
"apps/worker/src/index.ts"` works from either directory. Set `database_id` and the KV
namespace id once, in this file.

## Before you deploy

1. Create a D1 database named `asra` and a KV namespace, then paste their ids into
   `/wrangler.toml`.
2. Optionally set `CLOUDFLARE_API_TOKEN` and `CLOUDFLARE_ACCOUNT_ID` as repository secrets
   for the GitHub Actions workflow.
3. Verify locally:

```bash
pnpm install
pnpm -w build
pnpm -w test
```

## After you deploy

```bash
curl -s https://<your-worker>.workers.dev/health
# {"ok":true,"version":"0.1.0"}
```

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
