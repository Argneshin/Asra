<?php

declare(strict_types=1);

/** Step 5 — NoaPay settings, validated against GET /api/v1/me. */

$saved = asra_load('noapay');
$errors = [];
$baseUrl = rtrim(
    isset($_POST['base_url']) ? trim((string) $_POST['base_url']) : (string) ($saved['base_url'] ?? 'https://noapay.org'),
    '/',
);
$apiKey = isset($_POST['api_key']) ? trim((string) $_POST['api_key']) : (string) ($saved['api_key'] ?? '');
$webhookSecret = isset($_POST['webhook_secret']) ? trim((string) $_POST['webhook_secret']) : '';
$useMock = isset($_POST['use_mock']) ? $_POST['use_mock'] === '1' : (bool) ($saved['use_mock'] ?? true);
$accountLabel = (string) ($saved['label'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    }
    if (filter_var($baseUrl, FILTER_VALIDATE_URL) === false) {
        $errors[] = 'آدرس پایهٔ درگاه معتبر نیست.';
    }
    if (! $useMock && $apiKey === '') {
        $errors[] = 'برای حالت واقعی، کلید API لازم است.';
    }

    if ($errors === []) {
        if (! $useMock) {
            $response = asra_http_get_json($baseUrl . '/api/v1/me', [
                'Authorization: Bearer ' . $apiKey,
                'Accept: application/json',
            ]);
            $decoded = $response['decoded'];

            if ($response['error'] !== null) {
                $errors[] = 'درخواست به NoaPay ناموفق بود: ' . $response['error'];
            } elseif ($response['status'] !== 200) {
                $errors[] = 'NoaPay کلید را نپذیرفت (کد پاسخ: ' . (int) $response['status'] . ').';
            } else {
                $accountLabel = (string) (
                    $decoded['label']
                    ?? $decoded['name']
                    ?? $decoded['data']['label']
                    ?? 'حساب تأیید شد'
                );
            }
        } else {
            $accountLabel = 'حالت آزمایشی (mock)';
        }
    }

    if ($errors === []) {
        asra_store('noapay', [
            'base_url' => $baseUrl,
            'api_key' => $apiKey,
            'webhook_secret' => $webhookSecret,
            'use_mock' => $useMock,
            'label' => $accountLabel,
        ]);
        asra_mark_done(5);
        asra_redirect(6);
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
?>
<p>
    اطلاعات درگاه را وارد کنید. اگر «حالت آزمایشی» روشن باشد، هیچ درخواستی به NoaPay ارسال
    نمی‌شود؛ در غیر این صورت کلید با <code dir="ltr">GET /api/v1/me</code> بررسی می‌شود.
</p>
<?php if ($accountLabel !== ''): ?>
    <p class="asra-alert asra-alert--info">حساب: <?= asra_e($accountLabel) ?></p>
<?php endif; ?>
<form method="post">
    <?= asra_csrf_field() ?>
    <label class="asra-field">
        <span>آدرس پایهٔ NoaPay</span>
        <input type="url" name="base_url" value="<?= asra_e($baseUrl) ?>" dir="ltr" required>
    </label>
    <label class="asra-field">
        <span>کلید API</span>
        <input type="password" name="api_key" value="<?= asra_e($apiKey) ?>" dir="ltr" autocomplete="off">
    </label>
    <label class="asra-field">
        <span>کلید امضای وب‌هوک (webhook secret)</span>
        <input type="password" name="webhook_secret" value="<?= asra_e($webhookSecret) ?>" dir="ltr" autocomplete="off">
    </label>
    <label class="asra-check">
        <input type="checkbox" name="use_mock" value="1" <?= $useMock ? 'checked' : '' ?>>
        حالت آزمایشی (بدون تماس با درگاه)
    </label>
    <div class="asra-actions">
        <a class="asra-button asra-button--ghost" href="index.php?step=4">بازگشت</a>
        <button class="asra-button" type="submit">ذخیره و ادامه</button>
    </div>
</form>
