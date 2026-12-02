# Changelog

All notable changes to this project are documented here.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project
adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.1.0] - 2026-12-01

### Added

- pnpm + Turborepo workspace: `packages/core`, `apps/worker`, `apps/web`, plus the PHP
  `apps/shared` surface.
- `@asra/core`: branding, zod-validated env schema, constants, domain types for users,
  invoices, transactions, admins and join channels, ports (database, KV, HTTP, clock),
  money helpers (integer Toman), NoaPay signature verification and Telegram `initData`
  verification.
- Worker app: Hono with `GET /health` returning `{"ok":true,"version":"0.1.0"}`.
- Web app: Next.js 14 static export, RTL Persian layout, Pearl White & Pastel Green theme,
  and the mandatory shared footer component.
- Shared hosting: PHP 8.2 mirror of the domain, ports and utils, plus an eight-step web
  installer with CSRF, step gating, `getMe` / NoaPay validation, `config/.env` writing and
  an `installed.lock` guard.
- `db/schema.sql` for SQLite (D1) and MySQL, with the dialect differences documented in
  `db/README.md`.
- Documentation in Persian and English, `DEPLOY.md` with a Deploy-to-Cloudflare button, and
  the `deploy-worker` / `deploy-shared` GitHub Actions workflows.
- Tests: NoaPay signature (TypeScript and PHP), Telegram `initData`, and money.

### Notes

- No bot handlers, payment flows or admin pages yet: those are phases 0.2.0–0.5.0.
- `wrangler.toml` at the repo root is the single Wrangler config for deployment, CI and
  local dev (`--config ../../wrangler.toml` from `apps/worker`); binding ids live only there.

[Unreleased]: https://github.com/Argnestin/asra/compare/v0.1.0...HEAD
[0.1.0]: https://github.com/Argnestin/asra/releases/tag/v0.1.0
