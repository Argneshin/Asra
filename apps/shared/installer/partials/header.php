<?php

declare(strict_types=1);

/** @var array<string, mixed> $vars */
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>نصب <?= asra_e(\Asra\Shared\Branding::NAME_FA) ?> — گام <?= (int) $step ?></title>
    <link rel="stylesheet" href="<?= asra_e(asra_assets('installer.css')) ?>">
</head>
<body>
<header class="asra-top">
    <p class="asra-brand">
        <?= asra_e(\Asra\Shared\Branding::NAME_FA) ?>
        <span dir="ltr"><?= asra_e(\Asra\Shared\Branding::NAME) ?></span>
    </p>
    <p class="asra-version">نسخهٔ <?= asra_e(\Asra\Shared\Version::current()) ?></p>
</header>

<main class="asra-shell">
    <ol class="asra-progress" aria-label="مراحل نصب">
        <?php foreach (ASRA_STEPS as $number => $meta): ?>
            <?php
            $class = 'asra-progress__item';
            if (asra_step_done($number)) {
                $class .= ' is-done';
            }
            if ($number === $step) {
                $class .= ' is-current';
            }
            ?>
            <li class="<?= $class ?>">
                <span class="asra-progress__number"><?= (int) $number ?></span>
                <span class="asra-progress__title"><?= asra_e($meta['title']) ?></span>
            </li>
        <?php endforeach; ?>
    </ol>

    <section class="asra-card">
        <h1 class="asra-card__title"><?= asra_e(ASRA_STEPS[$step]['title']) ?></h1>
        <?php $flash = asra_flash(); ?>
        <?php if ($flash !== null): ?>
            <p class="asra-alert asra-alert--info"><?= asra_e($flash) ?></p>
        <?php endif; ?>
