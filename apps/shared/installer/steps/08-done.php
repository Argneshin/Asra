<?php

declare(strict_types=1);

/** Step 8 — done. */

$telegram = asra_load('telegram');
$username = (string) ($telegram['username'] ?? \Asra\Shared\Branding::BOT_USERNAME);
$botUrl = 'https://t.me/' . $username;
?>
<p class="asra-alert asra-alert--info">
    نصب با موفقیت تمام شد. فایل <code>config/.env</code> نوشته و نصب‌کننده قفل شد.
</p>
<table class="asra-table">
    <tbody>
    <tr>
        <th>ربات</th>
        <td dir="ltr"><a href="<?= asra_e($botUrl) ?>" target="_blank" rel="noopener noreferrer"><?= asra_e($botUrl) ?></a></td>
    </tr>
    <tr>
        <th>پنل مدیریت</th>
        <td dir="ltr"><code>/public/admin</code> (فاز ۵ — فعلاً فعال نیست)</td>
    </tr>
    </tbody>
</table>
<p class="asra-alert asra-alert--warn">
    برای جلوگیری از اجرای دوبارهٔ اینستالر، پوشهٔ <code>installer/</code> را از سرور حذف کنید.
</p>
