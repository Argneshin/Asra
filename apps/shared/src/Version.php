<?php

declare(strict_types=1);

namespace Asra\Shared;

/**
 * Reports the version from /VERSION at the repository root, falling back to the
 * same literal as packages/core/src/version.ts.
 */
final class Version
{
    public const FALLBACK = '0.1.0';

    public static function current(): string
    {
        $versionFile = dirname(__DIR__, 3) . '/VERSION';
        if (is_file($versionFile)) {
            $contents = file_get_contents($versionFile);
            if ($contents !== false) {
                $version = trim($contents);
                if ($version !== '') {
                    return $version;
                }
            }
        }

        return self::FALLBACK;
    }
}
