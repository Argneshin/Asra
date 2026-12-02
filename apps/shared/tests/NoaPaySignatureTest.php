<?php

declare(strict_types=1);

/**
 * Standalone NoaPay signature test — no framework, no Composer.
 * Run with: php apps/shared/tests/NoaPaySignatureTest.php
 * Exit code 0 = all assertions passed.
 */

require_once dirname(__DIR__) . '/src/Utils/NoaPaySignature.php';

use Asra\Shared\Utils\NoaPaySignature;

$failures = 0;
$assertions = 0;

function check(string $label, bool $condition): void
{
    global $failures, $assertions;
    $assertions++;
    if ($condition) {
        echo "  ok   {$label}\n";

        return;
    }
    $failures++;
    echo "  FAIL {$label}\n";
}

/** NoaPay published test vector. Do not edit these values. */
$secret = 'noapay_test_secret_do_not_use';
$timestamp = 1767225600;
$body = '{"event":"invoice.confirmed","invoice_token":"abc123","order_code":"ORD1","status":"confirmed","quantity":1,"stars_count":1,"total_toman":"100007.00","metadata":"order-1001","timestamp":"2026-01-01T00:00:00.000Z"}';
$signature = '486e7c661484f3cc0fda57067cf52684114e62fdafc10bcdcc4612da445ceb35';
$header = 't=1767225600,v1=' . $signature;

echo "NoaPay signature (v1)\n";

check(
    'signed payload is "<t>.<raw body>"',
    NoaPaySignature::signedPayload($timestamp, $body) === $timestamp . '.' . $body,
);
check(
    'HMAC-SHA256 matches the NoaPay spec vector',
    NoaPaySignature::compute($secret, $timestamp, $body) === $signature,
);
check(
    'header parsing is order independent',
    NoaPaySignature::parseHeader('v1=' . $signature . ',t=' . $timestamp) === ['t' => $timestamp, 'v1' => $signature],
);
check(
    'spec vector verifies',
    NoaPaySignature::verify($secret, $header, $body, $timestamp) === true,
);
check(
    'tampered body is rejected',
    NoaPaySignature::verify(
        $secret,
        $header,
        str_replace('"total_toman":"100007.00"', '"total_toman":"999999.00"', $body),
        $timestamp,
    ) === false,
);
check(
    'stale timestamp is rejected',
    NoaPaySignature::verify($secret, $header, $body, $timestamp + 3600) === false,
);
check(
    'wrong secret is rejected',
    NoaPaySignature::verify('other-secret', $header, $body, $timestamp) === false,
);
check(
    'unsigned header is rejected',
    NoaPaySignature::verify($secret, 't=' . $timestamp, $body, $timestamp) === false,
);

echo "\n{$assertions} assertions, {$failures} failure(s)\n";
exit($failures === 0 ? 0 : 1);
