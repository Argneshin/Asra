<?php

declare(strict_types=1);

namespace Asra\Shared\Utils;

/**
 * Telegram Mini App initData verification. Mirrors packages/core/src/utils/telegram-auth.ts.
 * secret_key = HMAC-SHA256(key="WebAppData", message=<bot token>).
 */
final class TelegramAuth
{
    public const DEFAULT_MAX_AGE_SECONDS = 3600;

    /** @param array<string, string> $params */
    public static function dataCheckString(array $params): string
    {
        unset($params['hash']);
        ksort($params, SORT_STRING);

        $pairs = [];
        foreach ($params as $key => $value) {
            $pairs[] = $key . '=' . $value;
        }

        return implode("\n", $pairs);
    }

    public static function computeHash(string $botToken, string $dataCheckString): string
    {
        $secretKey = hash_hmac('sha256', $botToken, 'WebAppData', true);

        return hash_hmac('sha256', $dataCheckString, $secretKey);
    }

    /**
     * @return array{ok:bool, reason:?string, auth_date:?int, user:?array<string, mixed>}
     */
    public static function verify(
        string $initData,
        string $botToken,
        int $maxAgeSeconds = self::DEFAULT_MAX_AGE_SECONDS,
        ?int $now = null,
    ): array {
        $botToken = trim($botToken);
        if ($botToken === '') {
            return ['ok' => false, 'reason' => 'empty_bot_token', 'auth_date' => null, 'user' => null];
        }

        $initData = trim($initData);
        if ($initData === '' || strlen($initData) > 8192) {
            return ['ok' => false, 'reason' => 'malformed', 'auth_date' => null, 'user' => null];
        }

        $params = [];
        parse_str($initData, $params);
        /** @var array<string, string> $params */
        foreach ($params as $key => $value) {
            if (!is_string($value)) {
                return ['ok' => false, 'reason' => 'malformed', 'auth_date' => null, 'user' => null];
            }
        }

        if (!isset($params['hash']) || $params['hash'] === '') {
            return ['ok' => false, 'reason' => 'missing_hash', 'auth_date' => null, 'user' => null];
        }

        if (!isset($params['auth_date']) || preg_match('/^\d{1,12}$/', $params['auth_date']) !== 1) {
            return ['ok' => false, 'reason' => 'missing_auth_date', 'auth_date' => null, 'user' => null];
        }

        $authDate = (int) $params['auth_date'];
        $expected = self::computeHash($botToken, self::dataCheckString($params));
        if (!hash_equals($expected, strtolower($params['hash']))) {
            return ['ok' => false, 'reason' => 'bad_signature', 'auth_date' => $authDate, 'user' => null];
        }

        $now ??= time();
        if ($now - $authDate > $maxAgeSeconds) {
            return ['ok' => false, 'reason' => 'expired', 'auth_date' => $authDate, 'user' => null];
        }

        $user = null;
        if (isset($params['user'])) {
            $decoded = json_decode($params['user'], true);
            if (is_array($decoded)) {
                $user = $decoded;
            }
        }

        return ['ok' => true, 'reason' => null, 'auth_date' => $authDate, 'user' => $user];
    }
}
