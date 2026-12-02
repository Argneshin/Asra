<?php

declare(strict_types=1);

/** One session CSRF token, rotated per install session. */

function asra_csrf_token(): string
{
    $existing = $_SESSION['asra_installer']['csrf'] ?? null;
    if (! is_string($existing) || $existing === '') {
        $existing = bin2hex(random_bytes(32));
        $_SESSION['asra_installer']['csrf'] = $existing;
    }

    return $existing;
}

function asra_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . asra_e(asra_csrf_token()) . '">';
}

function asra_csrf_valid(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token) && $token !== '' && hash_equals(asra_csrf_token(), $token);
}
