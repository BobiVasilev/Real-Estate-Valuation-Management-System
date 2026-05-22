<?php
/**
 * Root entry point.
 * Redirects logged-in users to the dashboard,
 * everyone else to the login page.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
} else {
    header('Location: /login.php');
}
exit;
