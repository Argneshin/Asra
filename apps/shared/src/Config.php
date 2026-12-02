<?php

declare(strict_types=1);

namespace Asra\Shared;

/**
 * Reads /config/.env (written by the web installer) without requiring Composer.
 * Values are never echoed; missing keys fall back to the supplied default.
 */
final class Config
{
    /** @var array<string, string>|null */
    private static ?array $values = null;

    private static ?string $path = null;

    public static function path(): string
    {
        return self::$path ?? dirname(__DIR__) . '/config/.env';
    }

    public static function load(?string $path = null): void
    {
        self::$path = $path ?? self::path();
        $values = [];

        if (is_file(self::$path)) {
            $lines = file(self::$path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines === false ? [] : $lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                    continue;
                }
                $separator = strpos($trimmed, '=');
                if ($separator === false) {
                    continue;
                }
                $key = trim(substr($trimmed, 0, $separator));
                $value = trim(substr($trimmed, $separator + 1));
                if (strlen($value) >= 2) {
                    $first = $value[0];
                    $last = $value[strlen($value) - 1];
                    if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                        $value = substr($value, 1, -1);
                    }
                }
                $values[$key] = $value;
            }
        }

        self::$values = $values;
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        if (self::$values === null) {
            self::load();
        }

        return self::$values[$key] ?? $default;
    }

    public static function has(string $key): bool
    {
        return self::get($key) !== null && self::get($key) !== '';
    }

    /** @throws \RuntimeException when the key is missing or empty. */
    public static function requireKey(string $key): string
    {
        $value = self::get($key);
        if ($value === null || $value === '') {
            throw new \RuntimeException(sprintf('Missing required config key: %s', $key));
        }

        return $value;
    }

    /** @return array<string, string> */
    public static function all(): array
    {
        if (self::$values === null) {
            self::load();
        }

        return self::$values ?? [];
    }

    public static function reset(): void
    {
        self::$values = null;
        self::$path = null;
    }
}
