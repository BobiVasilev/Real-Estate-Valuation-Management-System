<?php
/**
 * API: Delete Valuation (AJAX endpoint)
 *
 * Method: POST
 * Body:   id=<int>
 *
 * Returns JSON:
 *   { "success": true,  "message": "..." }
 *   { "success": false, "message": "..." }
 *
 * Always sets Content-Type: application/json.
 * Session auth is required — returns 401 if not logged in.
 * Ownership is verified — returns 403 if the record belongs to another user.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// ── Enforce JSON response on all exit paths ───────────────────
header('Content-Type: application/json; charset=utf-8');

function jsonResponse(bool $success, string $message, int $httpCode = 200): never
{
    http_response_code($httpCode);
    echo json_encode(['success' => $success, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Auth check ────────────────────────────────────────────────
$userId = currentUserId();
if ($userId === null) {
    jsonResponse(false, __('login'), 401);
}

// ── Method check ─────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(false, 'Method not allowed.', 405);
}

// ── Input ─────────────────────────────────────────────────────
$id = (int) ($_POST['id'] ?? 0);

if ($id <= 0) {
    jsonResponse(false, __('valuation_not_found'), 400);
}

// ── Ownership check + delete (single query — atomic) ─────────
$pdo  = getDB();

// First verify the record exists and belongs to this user
$stmtCheck = $pdo->prepare('
    SELECT id, client_name FROM valuations WHERE id = ? AND user_id = ? LIMIT 1
');
$stmtCheck->execute([$id, $userId]);

$original = $stmtCheck->fetch();
if (!$original) {
    // Either doesn't exist or belongs to another user — same response for both
    jsonResponse(false, __('valuation_not_found'), 404);
}

// Grab client name for the log before deleting
$clientName = $original['client_name'] ?? '—';

// Delete
$stmtDel = $pdo->prepare('
    DELETE FROM valuations WHERE id = ? AND user_id = ?
');
$stmtDel->execute([$id, $userId]);

if ($stmtDel->rowCount() > 0) {
    logActivity('deleted', $clientName, null);
    jsonResponse(true, __('valuation_deleted'));
} else {
    jsonResponse(false, __('valuation_not_found'), 404);
}
