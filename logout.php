<?php
/**
 * Logout
 *
 * Destroys the session and redirects to the login page
 * with a confirmation flash message.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logoutUser();

// Start a fresh session just to store the flash message
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);

setFlash('success', __('logout_success'));

header('Location: /login.php');
exit;
