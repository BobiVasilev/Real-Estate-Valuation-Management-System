<?php
/**
 * Database Connection
 *
 * Returns a singleton PDO instance.
 * All queries in the app must use prepared statements — never
 * interpolate user input directly into SQL strings.
 *
 * Usage:
 *   require_once __DIR__ . '/db.php';
 *   $pdo = getDB();
 */

declare(strict_types=1);

// ── Configuration ────────────────────────────────────────────
// In production, load these from environment variables or a
// file that lives outside the web root and is in .gitignore.
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'real_estate_valuations');
define('DB_USER', 'root');       // ← change for production
define('DB_PASS', '');           // ← change for production
define('DB_CHARSET', 'utf8mb4');

// ── Singleton instance ───────────────────────────────────────
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw on error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // arrays by default
            PDO::ATTR_EMULATE_PREPARES   => false,                    // real prepared stmts
            PDO::MYSQL_ATTR_FOUND_ROWS   => true,                     // UPDATE returns matched rows
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log the real error server-side; show a generic message to the user.
            error_log('[DB] Connection failed: ' . $e->getMessage());
            http_response_code(503);
            die('Napaka: Povezava z bazo podatkov ni uspela. Poskusite znova.');
        }
    }

    return $pdo;
}
