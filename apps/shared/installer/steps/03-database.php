<?php

declare(strict_types=1);

/** Step 3 — MySQL connection. The connection must answer SELECT 1 before continuing. */

$saved = asra_load('database');
$errors = [];
$database = [
    'host' => isset($_POST['host']) ? (string) $_POST['host'] : (string) ($saved['host'] ?? 'localhost'),
    'port' => isset($_POST['port']) ? (string) $_POST['port'] : (string) ($saved['port'] ?? '3306'),
    'database' => isset($_POST['database']) ? (string) $_POST['database'] : (string) ($saved['database'] ?? 'asra'),
    'user' => isset($_POST['user']) ? (string) $_POST['user'] : (string) ($saved['user'] ?? ''),
    'password' => isset($_POST['password']) ? (string) $_POST['password'] : '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (! asra_csrf_valid()) {
        $errors[] = 'توکن امنیتی نامعتبر است؛ صفحه را دوباره باز کنید.';
    }
    if ($database['database'] === '' || $database['user'] === '') {
        $errors[] = 'نام پایگاه داده و نام کاربری الزامی است.';
    }
    if ($errors === []) {
        try {
            $pdo = asra_connect($database);
            $pdo->query('SELECT 1');
            asra_store('database', $database);
            asra_mark_done(3);
            asra_redirect(4);
        } catch (Throwable $exception) {
            $errors[] = 'اتصال برقرار نشد: ' . $exception->getMessage();
        }
    }
}

foreach ($errors as $error) {
    echo '<p class="asra-alert asra-alert--error">' . asra_e($error) . '</p>';
}
?>
<p>مشخصات پایگاه دادهٔ MySQL را وارد کنید. اتصال با <code>SELECT 1</code> آزمایش می‌شود.</p>
<form method="post">
    <?= asra_csrf_field() ?>
    <label class="asra-field">
        <span>هاست</span>
        <input type="text" name="host" value="<?= asra_e($database['host']) ?>" dir="ltr" required>
    </label>
    <label class="asra-field">
        <span>پورت</span>
        <input type="number" name="port" value="<?= asra_e($database['port']) ?>" dir="ltr" required>
    </label>
    <label class="asra-field">
        <span>نام پایگاه داده</span>
        <input type="text" name="database" value="<?= asra_e($database['database']) ?>" dir="ltr" required>
    </label>
    <label class="asra-field">
        <span>نام کاربری</span>
        <input type="text" name="user" value="<?= asra_e($database['user']) ?>" dir="ltr" required>
    </label>
    <label class="asra-field">
        <span>گذرواژه</span>
        <input type="password" name="password" value="" dir="ltr" autocomplete="off">
    </label>
    <div class="asra-actions">
        <a class="asra-button asra-button--ghost" href="index.php?step=2">بازگشت</a>
        <button class="asra-button" type="submit">آزمایش اتصال و ادامه</button>
    </div>
</form>
