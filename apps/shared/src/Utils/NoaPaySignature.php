<?php

declare(strict_types=1);

namespace Asra\Shared\Utils;

/**
 * NoaPay webhook signature (v1). Mirrors packages/core/src/utils/noapay-signature.ts.
 *
 *   signed payload = "<t>.<raw body>"
 *   v1             = hex(HMAC-SHA256(secret, signed payload))
 *   header         = "t=<unix seconds>,v1=<hex>"
 */
final class NoaPaySignature
{
    public const DEFAULT_TOLERANCE_SECONDS = 300;

    public static function signedPayload(int $timestamp, string $rawBody): string
    {
        return $timestamp . '.' . $rawBody;
    }

    public static function compute(string $secret, int $timestamp, string $rawBody): string
    {
        return hash_hmac('sha256', self::signedPayload($timestamp, $rawBody), $secret);
    }

    /** @return array{t:int, v1:string}|null */
    public static function parseHeader(string $header): ?array
    {
        $fields = [];
        foreach (explode(',', $header) as $part) {
            $separator = strpos($part, '=');
            if ($separator === false || $separator === 0) {
                continue;
            }
            $name = strtolower(trim(substr($part, 0, $separator)));
            $value = trim(substr($part, $separator + 1));
            if ($name !== '' && $value !== '') {
                $fields[$name] = $value;
            }
        }

        if (!isset($fields['t'], $fields['v1'])) {
            return null;
        }
        if (preg_match('/^\d+$/', $fields['t']) !== 1) {
            return null;
        }
        if (preg_match('/^[0-9a-f]{64}$/i', $fields['v1']) !== 1) {
            return null;
        }

        return ['t' => (int) $fields['t'], 'v1' => strtolower($fields['v1'])];
    }

    public static function verify(
        string $secret,
        string $header,
        string $rawBody,
        ?int $now = null,
        int $toleranceSeconds = self::DEFAULT_TOLERANCE_SECONDS,
    ): bool {
        if ($secret === '') {
            return false;
        }

        $parsed = self::parseHeader($header);
        if ($parsed === null) {
            return false;
        }

        $now ??= time();
        if (abs($now - $parsed['t']) > $toleranceSeconds) {
            return false;
        }

        return hash_equals(self::compute($secret, $parsed['t'], $rawBody), $parsed['v1']);
    }
}
