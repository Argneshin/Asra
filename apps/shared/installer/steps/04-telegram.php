<?php

declare(strict_types=1);

/** Step 4 — bot token and first admin. Validates the token via getMe. */

$saved = asra_load('telegram');
$errors = [];
$token = isset($_POST['token']) ? trim((string) $_POST['token']) : (string) ($saved['token'] ?? '');
$adminId = isset($_POST['admin_id']) ? trim((string) $_POST['admin_id']) : (string) ($saved['admin_id'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    }
    if (preg_match('/^\d{5,}:[A-Za-z0-9_-]{20,}$/', $token) !== 1) {
        $errors[] = 'قالب توکن ربات درست نیست (مثال: 123456:ABC-DEF...).';
    }
    if (preg_match('/^\d{5,}$/', $adminId) !== 1) {
        $errors[] = 'شناسهٔ عددی تلگرام مدیر را وارد کنید.';
    }

    if ($errors === []) {
        $response = asra_http_get_json('https://api.telegram.org/bot' . $token . '/getMe');
        $decoded = $response['decoded'];

        if ($response['error'] !== null) {
            $errors[] = 'درخواست به تلگرام ناموفق بود: ' . $response['error'];
        } elseif ($response['status'] !== 200 || ! is_array($decoded) || ($decoded['ok'] ?? false) !== true) {
            $errors[] = 'توکن ربات پذیرفته نشد (کد پاسخ: ' . (int) $response['status'] . ').';
        } else {
            $result = is_array($decoded['result'] ?? null) ? $decoded['result'] : [];
            asra_store('telegram', [
                'token' => $token,
                'admin_id' => $adminId,
                'username' => (string) ($result['username'] ?? ''),
                'bot_name' => (string) ($result['first_name'] ?? ''),
            ]);
            asra_mark_done(4);
            asra_redirect(5);
        }
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
?>
<p>
    توکن ربات را از <code>@BotFather</code> بگیرید. نام کاربری ربات به‌صورت خودکار از پاسخ
    <code>getMe</code> خوانده و ذخیره می‌شود.
</p>
<?php if (($saved['username'] ?? '') !== '' && $errors !== []): ?>
    <p class="asra-alert asra-alert--info">
        آخرین ربات تأییدشده: <code dir="ltr">@<?= asra_e((string) $saved['username']) ?></code>
    </p>
<?php endif; ?>
<form method="post">
    <?= asra_csrf_field() ?>
    <label class="asra-field">
        <span>توکن ربات</span>
        <input type="password" name="token" value="<?= asra_e($token) ?>" dir="ltr" autocomplete="off" required>
    </label>
    <label class="asra-field">
        <span>شناسهٔ تلگرام مدیر اصلی</span>
        <input type="text" name="admin_id" value="<?= asra_e($adminId) ?>" dir="ltr"
               inputmode="numeric" pattern="\d{5,}" required>
    </label>
    <div class="asra-actions">
        <a class="asra-button asra-button--ghost" href="index.php?step=3">بازگشت</a>
        <button class="asra-button" type="submit">تأیید با getMe و ادامه</button>
    </div>
</form>
