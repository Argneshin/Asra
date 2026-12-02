# Database schema (`db/schema.sql`)

One file, two dialects. The active statements are SQLite (Cloudflare D1). The MySQL dialect
is a commented block at the end of the same file.

- **D1**: `wrangler d1 execute ASRA_DB --file=./db/schema.sql --remote`
- **MySQL**: the web installer extracts the lines between `-- >>> DIALECT:MYSQL` and
  `-- <<< DIALECT:MYSQL`, strips the leading `-- ` from each line, and runs the result
  (`apps/shared/installer/steps/07-migrate.php`).

## Rules

- Money is always `INTEGER` Toman. Never `DECIMAL`, never `FLOAT`.
- Primary keys: `telegram_id` (bigint) for users/admins, stable text UUIDs elsewhere.
- Every table carries `created_at` and `updated_at`.
- Timestamps are ISO-8601 UTC text on SQLite and `DATETIME` (UTC) on MySQL.

## Dialect differences

| Concern | SQLite (D1) | MySQL |
| --- | --- | --- |
| Booleans | `INTEGER` + `CHECK (x IN (0,1))` | `TINYINT(1)` |
| Enums | `TEXT` + `CHECK (status IN (...))` | native `ENUM(...)` |
| Ids | `TEXT` | `VARCHAR(36)` for UUIDs, `VARCHAR(191)` for tokens |
| Timestamps | `TEXT` default `strftime('%Y-%m-%dT%H:%M:%fZ','now')` | `DATETIME DEFAULT CURRENT_TIMESTAMP` |
| `updated_at` maintenance | written by the application | `ON UPDATE CURRENT_TIMESTAMP` |
| JSON | `TEXT`, validated in code | `JSON` |
| Foreign keys | `REFERENCES` (enforced by D1) | `CONSTRAINT fk_*` with `ON DELETE` |
| Upsert | `INSERT ... ON CONFLICT DO UPDATE` | `INSERT ... ON DUPLICATE KEY UPDATE` |
| Reserved word `key` | `key TEXT PRIMARY KEY` | `` `key` `` (backticks) |
| Engine / collation | n/a | `InnoDB`, `utf8mb4_unicode_ci` |

Index names are identical in both dialects wherever the dialect allows it.

Copyright © Argnestin · No Magic, No Tricks, Just DevParsi & Coffee
