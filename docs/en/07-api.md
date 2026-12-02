---
title: API
lang: en
order: 7
---

# API

## Available routes (phase 0)

| Method | Path | Response |
| --- | --- | --- |
| GET | `/health` | `{"ok":true,"version":"0.1.0"}` |

The shared-hosting entry point `apps/shared/public/index.php` returns the same payload.

## Planned routes

| Method | Path | Phase |
| --- | --- | --- |
| POST | `/webhook/noapay` | 0.2.0 |
| POST | `/api/miniapp/session` | 0.4.0 |
| GET | `/api/admin/overview` | 0.5.0 |

## Contracts

- Always JSON with an `ok` key.
- Amounts are always integer Toman.
- Errors use a meaningful HTTP status and a short machine-readable code.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
