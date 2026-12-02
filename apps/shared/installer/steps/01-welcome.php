<?php

declare(strict_types=1);

/** Step 1 — welcome. */

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    } else {
        asra_mark_done(1);
        asra_redirect(2);
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
?>
<p>
    به نصب‌کنندهٔ <strong><?= asra_e(\Asra\Shared\Branding::NAME_FA) ?></strong> خوش آمدید.
    این ویزارد در هشت گام، ربات و پنل را روی هاست اشتراکی راه‌اندازی می‌کند.
</p>
<ul>
    <li>پیش‌نیازهای PHP بررسی می‌شوند (نسخه ۸.۲ یا بالاتر).</li>
    <li>اتصال به MySQL آزمایش و سپس جداول ساخته می‌شوند.</li>
    <li>توکن ربات و کلید درگاه پرداخت اعتبارسنجی می‌شوند.</li>
    <li>در پایان، فایل <code>config/.env</code> نوشته و نصب‌کننده قفل می‌شود.</li>
</ul>
<p class="asra-alert asra-alert--warn">
    پیش از شروع، از پایگاه داده و فایل‌های فعلی نسخهٔ پشتیبان بگیرید.
</p>
<form method="post">
    <?= asra_csrf_field() ?>
    <div class="asra-actions">
        <button class="asra-button" type="submit">شروع نصب</button>
    </div>
</form>
