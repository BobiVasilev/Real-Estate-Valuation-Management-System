<?php
/**
 * Language switcher
 *
 * Sets $_SESSION['lang'] and redirects back.
 * URL: /lang_switch.php?lang=en&return=/dashboard.php
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$allowed  = ['sl', 'en'];
$requested = trim($_GET['lang'] ?? 'sl');

if (in_array($requested, $allowed, true)) {
    $_SESSION['lang'] = $requested;
}

// Redirect back — validate the return URL to prevent open redirect
$return = $_GET['return'] ?? '/';
$parsed = parse_url($return);

// Only allow relative paths (no host, no scheme)
if (!empty($parsed['host']) || !empty($parsed['scheme'])) {
    $return = '/';
}

header('Location: ' . $return);
exit;
