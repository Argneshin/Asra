<?php

declare(strict_types=1);

namespace Asra\Shared\Utils;

/**
 * Money is ALWAYS an integer number of Toman. 1 Toman = 10 Rial.
 * Mirrors packages/core/src/utils/money.ts.
 */
final class Money
{
    public const TOMAN_PER_RIAL = 10;

    public const TOMAN_MAX = 100_000_000_000;

    public const CURRENCY_FA = 'تومان';

    public static function assertToman(int $toman, string $field = 'amount'): int
    {
        if ($toman < 0) {
            throw new \InvalidArgumentException($field . ' must not be negative');
        }
        if ($toman > self::TOMAN_MAX) {
            throw new \InvalidArgumentException($field . ' must not exceed ' . self::TOMAN_MAX . ' Toman');
        }

        return $toman;
    }

    public static function tomanToRial(int $toman): int
    {
        self::assertToman($toman);

        return $toman * self::TOMAN_PER_RIAL;
    }

    public static function rialToToman(int $rial): int
    {
        if ($rial < 0) {
            throw new \InvalidArgumentException('rial must not be negative');
        }
        if ($rial % self::TOMAN_PER_RIAL !== 0) {
            throw new \InvalidArgumentException('rial is not a whole number of Toman');
        }

        return intdiv($rial, self::TOMAN_PER_RIAL);
    }

    /** Parses "150000.00" or "۱۵۰٬۰۰۰" into integer Toman. Fractions are refused. */
    public static function parseToman(string|int $input): int
    {
        if (is_int($input)) {
            return self::assertToman($input);
        }

        $normalized = strtr($input, [
            '۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9',
        ]);
        $normalized = str_replace(['٬', '،', ',', ' '], '', trim($normalized));

        if (!is_numeric($normalized)) {
            throw new \InvalidArgumentException('amount is not a number');
        }

        $float = (float) $normalized;
        if ($float < 0 || floor($float) !== $float) {
            throw new \InvalidArgumentException('amount must be an integer number of Toman');
        }

        return self::assertToman((int) $float);
    }

    public static function formatToman(int $toman): string
    {
        self::assertToman($toman);

        return number_format($toman) . ' ' . self::CURRENCY_FA;
    }
}
