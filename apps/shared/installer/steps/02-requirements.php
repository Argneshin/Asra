<?php

declare(strict_types=1);

/** Step 2 — requirements. */

$checks = [];
$checks[] = [
    'label' => 'PHP >= 8.2',
    'ok' => PHP_VERSION_ID >= 80200,
    'detail' => PHP_VERSION,
];

foreach (['pdo', 'pdo_mysql', 'curl', 'openssl', 'mbstring', 'json'] as $extension) {
    $loaded = extension_loaded($extension);
    $checks[] = [
        'label' => 'ext-' . $extension,
        'ok' => $loaded,
        'detail' => $loaded ? 'نصب است' : 'نصب نیست',
    ];
}

$directories = ['config' => $configDir, 'storage' => $storageDir, 'logs' => $logsDir];
foreach ($directories as $name => $path) {
    if (! is_dir($path)) {
        @mkdir($path, 0755, true);
    }
    $writable = is_dir($path) && is_writable($path);
    $checks[] = [
        'label' => $name . '/ قابل نوشتن',
        'ok' => $writable,
        'detail' => $writable ? $path : $path . ' (قابل نوشتن نیست)',
    ];
}

$schemaReadable = is_file($schemaFile) && is_readable($schemaFile);
$checks[] = [
    'label' => 'db/schema.sql',
    'ok' => $schemaReadable,
    'detail' => $schemaReadable ? $schemaFile : 'فایل پیدا نشد',
];

$allOk = true;
foreach ($checks as $check) {
    if (! $check['ok']) {
        $allOk = false;
    }
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    } elseif (! $allOk) {
        $errors[] = 'تا زمانی که همهٔ موارد قرمز نشوند نمی‌توان ادامه داد.';
    } else {
        asra_mark_done(2);
        asra_redirect(3);
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
?>
<p>این موارد روی همین سرور بررسی می‌شوند. برای رفع هر مورد قرمز، با هاستینگ خود تماس بگیرید.</p>
<table class="asra-table">
    <thead>
    <tr>
        <th>بررسی</th>
        <th>وضعیت</th>
        <th>جزئیات</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($checks as $check): ?>
        <tr>
            <td><?= asra_e($check['label']) ?></td>
            <td class="<?= $check['ok'] ? 'asra-ok' : 'asra-fail' ?>">
                <?= $check['ok'] ? '✓' : '✕' ?>
            </td>
            <td dir="auto"><?= asra_e($check['detail']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<form method="post">
    <?= asra_csrf_field() ?>
    <div class="asra-actions">
        <a class="asra-button asra-button--ghost" href="index.php?step=1">بازگشت</a>
        <button class="asra-button" type="submit" <?= $allOk ? '' : 'disabled' ?>>ادامه</button>
    </div>
</form>
