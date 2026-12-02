<?php

declare(strict_types=1);

/**
 * Shared-hosting entry point. Phase 0 exposes the same health payload as the
 * worker: {"ok":true,"version":"0.1.0"}.
 * Every future HTML page rendered here MUST include Branding::footerHtml().
 */

require_once dirname(__DIR__) . '/src/Version.php';

use Asra\Shared\Version;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

echo json_encode(
    ['ok' => true, 'version' => Version::current()],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
);
