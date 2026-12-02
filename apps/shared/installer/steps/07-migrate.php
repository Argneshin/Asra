<?php

declare(strict_types=1);

/** Step 7 — run the schema, write config/.env, lock the installer. */

$database = asra_load('database');
$telegram = asra_load('telegram');
$noapay = asra_load('noapay');
$admin = asra_load('admin');

$errors = [];
$log = [];
$installed = false;

$scheme = (! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = preg_replace('/[^A-Za-z0-9.\-:]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost')) ?? 'localhost';
$appUrl = $scheme . '://' . $host;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    }
    if ($database === []) {
        $errors[] = 'اطلاعات پایگاه داده ناقص است؛ گام ۳ را دوباره انجام دهید.';
    }
    if (! is_file($schemaFile)) {
        $errors[] = 'فایل db/schema.sql پیدا نشد.';
    }

    if ($errors === []) {
        try {
            $pdo = asra_connect($database);

            $schema = file_get_contents($schemaFile);
            if ($schema === false) {
                throw new RuntimeException('خواندن db/schema.sql ناموفق بود.');
            }
            $statements = asra_split_sql(asra_extract_sql_dialect($schema, 'mysql'));
            if ($statements === []) {
                throw new RuntimeException('هیچ دستور SQL برای MySQL در schema.sql پیدا نشد.');
            }
            foreach ($statements as $statement) {
                $pdo->exec($statement);
            }
            $log[] = 'جداول ساخته شدند (' . count($statements) . ' دستور).';

            if (($admin['telegram_id'] ?? '') !== '') {
                $insert = $pdo->prepare(
                    'INSERT INTO admins (telegram_id, role) VALUES (:telegram_id, :role)
                     ON DUPLICATE KEY UPDATE role = VALUES(role)',
                );
                $insert->execute(['telegram_id' => (int) $admin['telegram_id'], 'role' => 'owner']);
                $log[] = 'مدیر اصلی ثبت شد.';
            }

            if (! is_dir($configDir) && ! mkdir($configDir, 0755, true) && ! is_dir($configDir)) {
                throw new RuntimeException('پوشهٔ config ساخته نشد.');
            }

            $sessionSecret = bin2hex(random_bytes(32));
            $env = implode("\n", [
                'APP_VERSION=' . \Asra\Shared\Version::current(),
                'APP_ENV=production',
                'APP_URL=' . $appUrl,
                '',
                'TELEGRAM_BOT_TOKEN=' . (string) ($telegram['token'] ?? ''),
                'TELEGRAM_BOT_USERNAME=' . (string) ($telegram['username'] ?? \Asra\Shared\Branding::BOT_USERNAME),
                'TELEGRAM_ADMIN_USER_ID=' . (string) ($admin['telegram_id'] ?? ($telegram['admin_id'] ?? '')),
                '',
                'NOAPAY_BASE_URL=' . (string) ($noapay['base_url'] ?? 'https://noapay.org'),
                'NOAPAY_API_KEY=' . (string) ($noapay['api_key'] ?? ''),
                'NOAPAY_WEBHOOK_SECRET=' . (string) ($noapay['webhook_secret'] ?? ''),
                'NOAPAY_USE_MOCK=' . ((bool) ($noapay['use_mock'] ?? true) ? 'true' : 'false'),
                '',
                'D1_DATABASE_ID=',
                'D1_DATABASE_NAME=asra',
                '',
                'MYSQL_HOST=' . (string) ($database['host'] ?? 'localhost'),
                'MYSQL_PORT=' . (string) ($database['port'] ?? '3306'),
                'MYSQL_DATABASE=' . (string) ($database['database'] ?? ''),
                'MYSQL_USER=' . (string) ($database['user'] ?? ''),
                'MYSQL_PASSWORD=' . (string) ($database['password'] ?? ''),
                '',
                'MINIAPP_INITDATA_MAX_AGE_SECONDS=3600',
                'WEB_SESSION_SECRET=' . $sessionSecret,
                '',
            ]);

            if (file_put_contents($envFile, $env) === false) {
                throw new RuntimeException('نوشتن config/.env ناموفق بود.');
            }
            @chmod($envFile, 0600);
            $log[] = 'config/.env نوشته شد.';

            $lockWritten = file_put_contents($lockFile, gmdate('c') . "\n");
            if ($lockWritten === false) {
                throw new RuntimeException('ساخت config/installed.lock ناموفق بود.');
            }
            @chmod($lockFile, 0600);
            $log[] = 'نصب‌کننده قفل شد.';

            asra_mark_done(7);
            $installed = true;
        } catch (Throwable $exception) {
            $errors[] = 'نصب ناموفق بود: ' . $exception->getMessage();
        }
    }

    if ($installed) {
        asra_redirect(8);
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
foreach ($log as $line) {
    echo '<p class="asra-alert asra-alert--info">' . asra_e($line) . '</p>';
}
?>
<p>همهٔ اطلاعات جمع‌آوری شد. با زدن دکمهٔ زیر، جداول ساخته و فایل تنظیمات نوشته می‌شود.</p>
<table class="asra-table">
    <tbody>
    <tr><th>پایگاه داده</th><td dir="ltr"><?= asra_e((string) ($database['database'] ?? '—')) ?>@<?= asra_e((string) ($database['host'] ?? '—')) ?></td></tr>
    <tr><th>ربات</th><td dir="ltr">@<?= asra_e((string) ($telegram['username'] ?? '—')) ?></td></tr>
    <tr><th>مدیر</th><td dir="ltr"><?= asra_e((string) ($admin['telegram_id'] ?? '—')) ?></td></tr>
    <tr><th>NoaPay</th><td dir="ltr"><?= asra_e((string) ($noapay['label'] ?? ($noapay['base_url'] ?? '—'))) ?></td></tr>
    <tr><th>آدرس برنامه</th><td dir="ltr"><?= asra_e($appUrl) ?></td></tr>
    </tbody>
</table>
<form method="post">
    <?= asra_csrf_field() ?>
    <div class="asra-actions">
        <a class="asra-button asra-button--ghost" href="index.php?step=6">بازگشت</a>
        <button class="asra-button" type="submit">اجرای نصب</button>
    </div>
</form>
