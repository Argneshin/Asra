-- Asra (اسرا) — database schema.
--
-- ACTIVE statements below are SQLite, which is what Cloudflare D1 runs:
--   wrangler d1 execute ASRA_DB --file=./db/schema.sql --remote
-- The MySQL dialect for shared hosting is the commented block at the end of this
-- file; apps/shared/installer/steps/07-migrate.php extracts it. See db/README.md.
--
-- Money is ALWAYS an INTEGER number of Toman. Never DECIMAL, never FLOAT.

CREATE TABLE IF NOT EXISTS users (
    telegram_id INTEGER PRIMARY KEY,
    username TEXT,
    first_name TEXT NOT NULL DEFAULT '',
    last_name TEXT,
    balance_toman INTEGER NOT NULL DEFAULT 0 CHECK (balance_toman >= 0),
    is_banned INTEGER NOT NULL DEFAULT 0 CHECK (is_banned IN (0, 1)),
    is_admin INTEGER NOT NULL DEFAULT 0 CHECK (is_admin IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE TABLE IF NOT EXISTS invoices (
    id TEXT PRIMARY KEY,
    user_telegram_id INTEGER NOT NULL REFERENCES users (telegram_id) ON DELETE CASCADE,
    noapay_token TEXT,
    amount_toman INTEGER NOT NULL CHECK (amount_toman >= 0),
    total_toman INTEGER NOT NULL CHECK (total_toman >= 0),
    status TEXT NOT NULL DEFAULT 'pending'
        CHECK (status IN ('pending', 'under_review', 'paid', 'rejected', 'expired', 'cancelled')),
    metadata TEXT,
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    expires_at TEXT NOT NULL,
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE INDEX IF NOT EXISTS idx_invoices_user ON invoices (user_telegram_id, created_at);
CREATE INDEX IF NOT EXISTS idx_invoices_status ON invoices (status);
CREATE UNIQUE INDEX IF NOT EXISTS idx_invoices_noapay_token ON invoices (noapay_token);

CREATE TABLE IF NOT EXISTS transactions (
    id TEXT PRIMARY KEY,
    user_telegram_id INTEGER NOT NULL REFERENCES users (telegram_id) ON DELETE CASCADE,
    type TEXT NOT NULL CHECK (type IN ('deposit', 'withdraw', 'purchase', 'admin_adjust')),
    amount_toman INTEGER NOT NULL,
    balance_after_toman INTEGER NOT NULL CHECK (balance_after_toman >= 0),
    invoice_id TEXT REFERENCES invoices (id) ON DELETE SET NULL,
    note TEXT,
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE INDEX IF NOT EXISTS idx_transactions_user ON transactions (user_telegram_id, created_at);
CREATE INDEX IF NOT EXISTS idx_transactions_invoice ON transactions (invoice_id);

CREATE TABLE IF NOT EXISTS admins (
    telegram_id INTEGER PRIMARY KEY,
    role TEXT NOT NULL DEFAULT 'admin' CHECK (role IN ('owner', 'admin', 'support')),
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE TABLE IF NOT EXISTS join_channels (
    id TEXT PRIMARY KEY,
    chat_id TEXT NOT NULL,
    chat_type TEXT NOT NULL CHECK (chat_type IN ('channel', 'group')),
    title TEXT NOT NULL,
    invite_link TEXT,
    is_active INTEGER NOT NULL DEFAULT 1 CHECK (is_active IN (0, 1)),
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE UNIQUE INDEX IF NOT EXISTS idx_join_channels_chat ON join_channels (chat_id);

CREATE TABLE IF NOT EXISTS settings (
    key TEXT PRIMARY KEY,
    value TEXT NOT NULL DEFAULT '',
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE TABLE IF NOT EXISTS webhook_deliveries (
    delivery_id TEXT PRIMARY KEY,
    event TEXT NOT NULL,
    processed_at TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now')),
    updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);

CREATE INDEX IF NOT EXISTS idx_webhook_deliveries_event ON webhook_deliveries (event);

-- ============================================================================
-- MySQL dialect (shared hosting) — every line is a comment so D1 ignores it.
-- The web installer reads only the lines between the DIALECT:MYSQL markers and
-- strips the leading "-- " before executing them.
-- ============================================================================
-- >>> DIALECT:MYSQL
-- CREATE TABLE IF NOT EXISTS users (
--     telegram_id BIGINT NOT NULL,
--     username VARCHAR(64) NULL,
--     first_name VARCHAR(255) NOT NULL DEFAULT '',
--     last_name VARCHAR(255) NULL,
--     balance_toman BIGINT NOT NULL DEFAULT 0,
--     is_banned TINYINT(1) NOT NULL DEFAULT 0,
--     is_admin TINYINT(1) NOT NULL DEFAULT 0,
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (telegram_id),
--     CONSTRAINT chk_users_balance CHECK (balance_toman >= 0)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- CREATE TABLE IF NOT EXISTS invoices (
--     id VARCHAR(36) NOT NULL,
--     user_telegram_id BIGINT NOT NULL,
--     noapay_token VARCHAR(191) NULL,
--     amount_toman BIGINT NOT NULL,
--     total_toman BIGINT NOT NULL,
--     status ENUM('pending','under_review','paid','rejected','expired','cancelled') NOT NULL DEFAULT 'pending',
--     metadata JSON NULL,
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     expires_at DATETIME NOT NULL,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (id),
--     UNIQUE KEY uq_invoices_noapay_token (noapay_token),
--     KEY idx_invoices_user (user_telegram_id, created_at),
--     KEY idx_invoices_status (status),
--     CONSTRAINT fk_invoices_user FOREIGN KEY (user_telegram_id) REFERENCES users (telegram_id) ON DELETE CASCADE
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- CREATE TABLE IF NOT EXISTS transactions (
--     id VARCHAR(36) NOT NULL,
--     user_telegram_id BIGINT NOT NULL,
--     type ENUM('deposit','withdraw','purchase','admin_adjust') NOT NULL,
--     amount_toman BIGINT NOT NULL,
--     balance_after_toman BIGINT NOT NULL,
--     invoice_id VARCHAR(36) NULL,
--     note VARCHAR(512) NULL,
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (id),
--     KEY idx_transactions_user (user_telegram_id, created_at),
--     KEY idx_transactions_invoice (invoice_id),
--     CONSTRAINT fk_transactions_user FOREIGN KEY (user_telegram_id) REFERENCES users (telegram_id) ON DELETE CASCADE,
--     CONSTRAINT fk_transactions_invoice FOREIGN KEY (invoice_id) REFERENCES invoices (id) ON DELETE SET NULL
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- CREATE TABLE IF NOT EXISTS admins (
--     telegram_id BIGINT NOT NULL,
--     role ENUM('owner','admin','support') NOT NULL DEFAULT 'admin',
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (telegram_id)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- CREATE TABLE IF NOT EXISTS join_channels (
--     id VARCHAR(36) NOT NULL,
--     chat_id VARCHAR(64) NOT NULL,
--     chat_type ENUM('channel','group') NOT NULL,
--     title VARCHAR(255) NOT NULL,
--     invite_link VARCHAR(255) NULL,
--     is_active TINYINT(1) NOT NULL DEFAULT 1,
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (id),
--     UNIQUE KEY uq_join_channels_chat (chat_id)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- CREATE TABLE IF NOT EXISTS settings (
--     `key` VARCHAR(191) NOT NULL,
--     value TEXT NOT NULL,
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (`key`)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- CREATE TABLE IF NOT EXISTS webhook_deliveries (
--     delivery_id VARCHAR(191) NOT NULL,
--     event VARCHAR(191) NOT NULL,
--     processed_at DATETIME NOT NULL,
--     created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
--     updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
--     PRIMARY KEY (delivery_id),
--     KEY idx_webhook_deliveries_event (event)
-- ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- <<< DIALECT:MYSQL
