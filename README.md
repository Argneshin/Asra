# Asra — اسرا

Telegram bot, Mini App and admin surface for `@isAsra`, deployable to **Cloudflare Workers**
or to **shared PHP hosting**. Phase 0 is the skeleton: tooling, shared data model, design
system, installers and documentation — no business logic yet.

- Version: **0.1.0** (see `/VERSION`)
- Author: 𝐃𝐞𝐯𝐏𝐚𝐫𝐬𝐢 · Organization: 𝐀𝐫𝐠𝐧𝐞𝐬𝐡𝐢𝐧
- UI language: Persian (`fa`), RTL everywhere
- Docs: [فارسی](docs/fa/README.md) · [English](docs/en/README.md)

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee

---

## فارسی

### نمای کلی

اسرا یک ربات تلگرام است که هم روی Cloudflare Workers و هم روی هاست اشتراکی PHP اجرا می‌شود.
نسخهٔ ۰.۱.۰ فقط اسکلت است: ابزارها، مدل داده، سیستم طراحی، اینستالر و مستندات.

### شروع سریع

```bash
pnpm install
pnpm -w build
pnpm -w test
pnpm --filter @asra/worker dev   # http://localhost:8787/health
pnpm --filter @asra/web dev      # http://localhost:3000
```

### ساختار

| مسیر | توضیح |
| --- | --- |
| `packages/core` | دامنه، پورت‌ها، ابزارها و تنظیمات مشترک (TypeScript) |
| `apps/worker` | اپ Hono روی Cloudflare Workers |
| `apps/web` | مینی‌اپ/وب با Next.js 14 و خروجی استاتیک |
| `apps/shared` | نسخهٔ PHP برای هاست اشتراکی + اینستالر وب |
| `db` | شمای SQL برای D1 (SQLite) و MySQL |
| `docs` | مستندات فارسی و انگلیسی |

### نقشهٔ راه

| نسخه | محتوا |
| --- | --- |
| 0.1.0 | Bootstrap (همین نسخه) |
| 0.2.0 | منطق هسته + لایهٔ داده + کلاینت NoaPay |
| 0.3.0 | هندلرهای ربات (Worker) |
| 0.4.0 | مینی‌اپ + رابط وب |
| 0.5.0 | پنل مدیریت |
| 0.6.0 | هم‌ترازی نسخهٔ هاست اشتراکی |
| 1.0.0 | مستندات کامل + CI/CD + hardening |

---

## English

### Overview

Asra is a Telegram bot that runs on Cloudflare Workers or shared PHP hosting.
Version 0.1.0 is the skeleton: tooling, shared data model, design system, installers and docs.

### Quick start

```bash
pnpm install
pnpm -w build
pnpm -w test
pnpm --filter @asra/worker dev   # http://localhost:8787/health
pnpm --filter @asra/web dev      # http://localhost:3000
```

### Layout

| Path | Purpose |
| --- | --- |
| `packages/core` | Shared domain, ports, utils and config (TypeScript) |
| `apps/worker` | Hono app on Cloudflare Workers |
| `apps/web` | Mini App / web surface, Next.js 14 static export |
| `apps/shared` | PHP parity surface + web installer |
| `db` | SQL schema for D1 (SQLite) and MySQL |
| `docs` | Persian and English documentation |

### Roadmap

| Version | Scope |
| --- | --- |
| 0.1.0 | Bootstrap (this release) |
| 0.2.0 | Core logic + DB layer + NoaPay client |
| 0.3.0 | Bot handlers (Worker) |
| 0.4.0 | Mini App + web UI |
| 0.5.0 | Admin panel (web) |
| 0.6.0 | Shared-hosting parity |
| 1.0.0 | Complete docs + CI/CD + hardening |

### Deploy

See [DEPLOY.md](DEPLOY.md) for the Deploy-to-Cloudflare button, and
[docs/en/02-install-shared.md](docs/en/02-install-shared.md) for the shared-hosting installer.

## License

Proprietary — see [LICENSE](LICENSE).
