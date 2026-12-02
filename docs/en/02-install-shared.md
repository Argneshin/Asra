---
title: Install on shared hosting
lang: en
order: 2
---

# Install on shared hosting

## Steps

1. Upload the contents of `apps/shared/` into `public_html`
   (`public/`, `installer/`, `src/`, `composer.json`, `.htaccess`).
2. Put `db/` at the hosting root as well; the installer reads `db/schema.sql`.
3. Open `https://example.com/installer/`.
4. Complete the eight steps in order:
   welcome → requirements → database → Telegram → NoaPay → admin → migrate → done.
5. **Delete** `installer/` from the server when you are finished.

## What the installer creates

- `config/.env` (chmod `0600` attempted)
- `config/installed.lock`, which makes the installer return 403 afterwards
- The MySQL tables from `db/schema.sql`

## Requirements

PHP 8.2+, `pdo_mysql`, `curl`, `openssl`, `mbstring`, `json`, and writable
`config/`, `storage/` and `logs/` directories.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
