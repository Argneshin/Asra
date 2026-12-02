<?php

declare(strict_types=1);

/**
 * Step 6 — first admin. Admins are Telegram ids: nothing is hashed, nothing is stored
 * as a password. The row is inserted now when the tables already exist; otherwise the
 * migrate step inserts it straight after running db/schema.sql.
 */

$saved = asra_load('admin');
$telegram = asra_load('telegram');
$errors = [];
$adminId = isset($_POST['telegram_id'])
    ? trim((string) $_POST['telegram_id'])
    : (string) ($saved['telegram_id'] ?? $telegram['admin_id'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    }
    if (preg_match('/^\d{5,}$/', $adminId) !== 1) {
        $errors[] = 'شناسهٔ عددی تلگرام را وارد کنید.';
    }

    $created = false;
    if ($errors === []) {
        try {
            $pdo = asra_connect(asra_load('database'));
            $tables = $pdo->query("SHOW TABLES LIKE 'admins'")->fetchAll();
            if ($tables !== []) {
                $statement = $pdo->prepare(
                    'INSERT INTO admins (telegram_id, role) VALUES (:telegram_id, :role)
                     ON DUPLICATE KEY UPDATE role = VALUES(role)',
                );
                $statement->execute(['telegram_id' => (int) $adminId, 'role' => 'owner']);
                $created = true;
            }
        } catch (Throwable $exception) {
            $errors[] = 'ثبت مدیر ناموفق بود: ' . $exception->getMessage();
        }
    }

    if ($errors === []) {
        asra_store('admin', [
            'telegram_id' => (string) (int) $adminId,
            'created' => $created,
        ]);
        asra_mark_done(6);
        asra_redirect(7);
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
?>
<p>این شناسه، مالک ربات است و به پنل مدیریت دسترسی کامل دارد.</p>
<?php if (($saved['created'] ?? false) === true): ?>
    <p class="asra-alert asra-alert--info">مدیر ثبت شد.</p>
<?php endif; ?>
<form method="post">
    <?= asra_csrf_field() ?>
    <label class="asra-field">
        <span>شناسهٔ تلگرام مدیر</span>
        <input type="text" name="telegram_id" value="<?= asra_e($adminId) ?>" dir="ltr"
               inputmode="numeric" pattern="\d{5,}" required>
    </label>
    <p class="asra-alert asra-alert--warn">
        اگر جداول هنوز ساخته نشده‌اند، این رکورد در گام نصب نهایی درج می‌شود.
    </p>
    <div class="asra-actions">
        <a class="asra-button asra-button--ghost" href="index.php?step=5">بازگشت</a>
        <button class="asra-button" type="submit">ثبت مدیر و ادامه</button>
    </div>
</form>
