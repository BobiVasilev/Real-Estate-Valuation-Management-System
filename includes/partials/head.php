<?php
/**
 * Partial: <head> block
 *
 * Requires $pageTitle to be set before including.
 * Optionally accepts $bodyClass for page-specific body classes.
 *
 * The inline <script> before <body> reads localStorage and sets
 * data-theme BEFORE the page renders — eliminating flash of wrong theme.
 */
if (!isset($pageTitle)) $pageTitle = __('app_name');
$lang = currentLang();
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e(__('app_tagline')) ?>">
    <title><?= e($pageTitle) ?> — <?= e(__('app_name')) ?></title>

    <!-- Anti-FOUC: apply saved theme before first paint -->
    <script>
        (function () {
            var t = localStorage.getItem('rev_theme');
            if (t === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
        })();
    </script>

    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='6' fill='%238B6F47'/><text x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' font-size='16' fill='white' font-family='serif'>CN</text></svg>">
</head>
<body class="<?= e($bodyClass ?? '') ?>">

<!-- Anti-FOUC safety net (covers direct navigation) -->
<script>
    (function () {
        var t = localStorage.getItem('rev_theme');
        document.documentElement.setAttribute('data-theme', t === 'dark' ? 'dark' : 'light');
    })();
</script>
