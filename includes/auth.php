<?php
/**
 * Auth Helpers
 *
 * Session management and access control utilities.
 * Include this file on every page that needs authentication.
 */

declare(strict_types=1);

// Start session once, safely.
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,   // JS cannot read the session cookie
        'cookie_samesite' => 'Lax',  // CSRF mitigation
        'use_strict_mode' => true,   // reject uninitialized session IDs
    ]);
}

/**
 * Redirect to login page if the user is not authenticated.
 * Call this at the top of every protected page.
 */
function requireLogin(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Redirect to dashboard if the user is already logged in.
 * Call this on login / register pages to avoid showing them again.
 */
function requireGuest(): void
{
    if (!empty($_SESSION['user_id'])) {
        header('Location: /dashboard.php');
        exit;
    }
}

/**
 * Log the current user in by writing their data into the session.
 */
function loginUser(int $id, string $firstName, string $lastName, string $email): void
{
    // Regenerate ID to prevent session fixation attacks.
    session_regenerate_id(true);

    $_SESSION['user_id']         = $id;
    $_SESSION['user_first_name'] = $firstName;
    $_SESSION['user_last_name']  = $lastName;
    $_SESSION['user_email']      = $email;
}

/**
 * Destroy the session and log the user out.
 */
function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

/**
 * Return the logged-in user's ID, or null if not logged in.
 */
function currentUserId(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

/**
 * Return a display-friendly name for the current user.
 */
function currentUserName(): string
{
    return htmlspecialchars(
        ($_SESSION['user_first_name'] ?? '') . ' ' . ($_SESSION['user_last_name'] ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}
