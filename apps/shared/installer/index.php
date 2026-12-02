<?php

declare(strict_types=1);

/**
 * Asra web installer — step router.
 *
 * Pure PHP 8.2+, no Composer required. Each step lives in steps/NN-*.php and is
 * included by this router, which enforces the step gate, CSRF and the lock.
 */

$sharedRoot = dirname(__DIR__);
$configDir = $sharedRoot . '/config';
$storageDir = $sharedRoot . '/storage';
$logsDir = $sharedRoot . '/logs';
$lockFile = $configDir . '/installed.lock';
$repoRoot = dirname(__DIR__, 3);
$schemaFile = $repoRoot . '/db/schema.sql';
$envFile = $configDir . '/.env';

require_once $sharedRoot . '/src/Branding.php';
require_once $sharedRoot . '/src/Version.php';

use Asra\Shared\Branding;

const ASRA_STEPS = [
    1 => ['file' => '01-welcome.php', 'title' => 'خوش‌آمد'],
    2 => ['file' => '02-requirements.php', 'title' => 'پیش‌نیازها'],
    3 => ['file' => '03-database.php', 'title' => 'پایگاه داده'],
    4 => ['file' => '04-telegram.php', 'title' => 'ربات تلگرام'],
    5 => ['file' => '05-noapay.php', 'title' => 'درگاه پرداخت'],
    6 => ['file' => '06-admin.php', 'title' => 'مدیر اول'],
    7 => ['file' => '07-migrate.php', 'title' => 'نصب نهایی'],
    8 => ['file' => '08-done.php', 'title' => 'پایان'],
];

function asra_e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

function asra_assets(string $file): string
{
    return 'assets/' . $file;
}

function asra_step_done(int $step): bool
{
    return ($_SESSION['asra_installer']['done'][$step] ?? false) === true;
}

function asra_mark_done(int $step): void
{
    $_SESSION['asra_installer']['done'][$step] = true;
}

function asra_store(string $key, array $values): void
{
    $_SESSION['asra_installer']['data'][$key] = $values;
}

function asra_load(string $key): array
{
    $values = $_SESSION['asra_installer']['data'][$key] ?? [];

    return is_array($values) ? $values : [];
}

function asra_flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['asra_installer']['flash'] = $message;

        return null;
    }
    $flash = $_SESSION['asra_installer']['flash'] ?? null;
    unset($_SESSION['asra_installer']['flash']);

    return is_string($flash) ? $flash : null;
}

function asra_redirect(int $step): never
{
    header('Location: index.php?step=' . $step);
    exit;
}

function asra_latest_unlocked_step(): int
{
    $latest = 1;
    foreach (array_keys(ASRA_STEPS) as $step) {
        if (asra_step_done($step)) {
            $latest = $step + 1;
        }
    }

    return min($latest, count(ASRA_STEPS));
}

/** Extract one dialect's statements from db/schema.sql (markers documented in db/README.md). */
function asra_extract_sql_dialect(string $sql, string $dialect): string
{
    $dialect = strtoupper($dialect);
    $lines = preg_split('/\R/', $sql) ?: [];
    $inside = false;
    $collected = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '-- >>> DIALECT:' . $dialect) {
            $inside = true;
            continue;
        }
        if ($trimmed === '-- <<< DIALECT:' . $dialect) {
            $inside = false;
            continue;
        }
        if (! $inside) {
            continue;
        }
        $stripped = preg_replace('/^--\s?/', '', $trimmed) ?? '';

        if (trim($stripped) === '' || str_starts_with(trim($stripped), '--')) {
            continue;
        }
        $collected[] = $stripped;
    }

    return implode("\n", $collected);
}

/** Split a SQL script into individual statements, ignoring trailing comments. */
function asra_split_sql(string $sql): array
{
    $statements = [];
    foreach (explode(';', $sql) as $chunk) {
        $statement = trim($chunk);
        if ($statement !== '') {
            $statements[] = $statement;
        }
    }

    return $statements;
}

session_start([
    'name' => 'asra_installer',
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

$installerFinished = ($_SESSION['asra_installer']['done'][7] ?? false) === true;

if (is_file($lockFile) && ! $installerFinished) {
    http_response_code(403);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="fa" dir="rtl"><head><meta charset="utf-8">'
        . '<title>نصب انجام شده است</title><link rel="stylesheet" href="' . asra_e(asra_assets('installer.css')) . '"></head><body>'
        . '<main class="asra-shell"><section class="asra-card"><h1>نصب قبلاً انجام شده است</h1>'
        . '<p>برای نصب دوباره، فایل <code>config/installed.lock</code> را حذف کنید.</p>'
        . '</section></main>' . Branding::footerHtml() . '</body></html>';
    exit;
}

require_once __DIR__ . '/partials/csrf.php';

$requested = isset($_GET['step']) ? (int) $_GET['step'] : 1;
$step = array_key_exists($requested, ASRA_STEPS) ? $requested : 1;
$latest = asra_latest_unlocked_step();

if ($step > $latest) {
    $step = $latest;
}

$stepFile = __DIR__ . '/steps/' . ASRA_STEPS[$step]['file'];
if (! is_file($stepFile)) {
    http_response_code(500);
    exit('Installer step missing.');
}

$vars = [
    'sharedRoot' => $sharedRoot,
    'configDir' => $configDir,
    'storageDir' => $storageDir,
    'logsDir' => $logsDir,
    'lockFile' => $lockFile,
    'envFile' => $envFile,
    'schemaFile' => $schemaFile,
    'step' => $step,
    'latestStep' => $latest,
];

ob_start();
include $stepFile;
$stepContent = ob_get_clean() ?: '';

require __DIR__ . '/partials/header.php';
echo $stepContent;
require __DIR__ . '/partials/footer.php';

/** Shared cURL GET helper for the Telegram and NoaPay validation steps. */
function asra_http_get_json(string $url, array $headers = [], int $timeoutSeconds = 10): array
{
    if (! function_exists('curl_init')) {
        return ['status' => 0, 'decoded' => null, 'raw' => '', 'error' => 'افزونهٔ curl در دسترس نیست'];
    }

    $handle = curl_init($url);
    curl_setopt_array($handle, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $timeoutSeconds,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    $raw = curl_exec($handle);
    $curlError = curl_error($handle);
    $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    curl_close($handle);

    if ($raw === false) {
        return [
            'status' => $status,
            'decoded' => null,
            'raw' => '',
            'error' => $curlError !== '' ? $curlError : 'درخواست HTTP ناموفق بود',
        ];
    }

    $decoded = json_decode($raw, true);

    return [
        'status' => $status,
        'decoded' => is_array($decoded) ? $decoded : null,
        'raw' => $raw,
        'error' => null,
    ];
}

/** Opens the MySQL connection described by a stored database step. */
function asra_connect(array $database): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        (string) ($database['host'] ?? 'localhost'),
        (string) ($database['port'] ?? '3306'),
        (string) ($database['database'] ?? ''),
    );

    return new PDO($dsn, (string) ($database['user'] ?? ''), (string) ($database['password'] ?? ''), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ]);
}
