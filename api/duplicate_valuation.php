<?php
/**
 * API: Duplicate Valuation
 *
 * Method: POST
 * Body:   id=<int>
 *
 * Copies a valuation row (all fields except id/created_at/updated_at),
 * logs the action, and returns JSON with the new record's id.
 *
 * Returns:
 *   { "success": true,  "message": "...", "new_id": 42 }
 *   { "success": false, "message": "..." }
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

function jsonResponse(bool $success, string $message, int $httpCode = 200, array $extra = []): never
{
    http_response_code($httpCode);
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $extra), JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Auth ──────────────────────────────────────────────────────
$userId = currentUserId();
if ($userId === null) jsonResponse(false, __('login'), 401);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(false, 'Method not allowed.', 405);

// ── Input ─────────────────────────────────────────────────────
$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) jsonResponse(false, __('valuation_not_found'), 400);

// ── Fetch original (ownership check) ─────────────────────────
$pdo  = getDB();
$stmt = $pdo->prepare('SELECT * FROM valuations WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$id, $userId]);
$original = $stmt->fetch();

if (!$original) jsonResponse(false, __('valuation_not_found'), 404);

// ── Insert copy ───────────────────────────────────────────────
$insert = $pdo->prepare('
    INSERT INTO valuations (user_id, client_name, client_address, purpose, value_basis, value_premise, first_viewing)
    VALUES (?, ?, ?, ?, ?, ?, ?)
');
$insert->execute([
    $userId,
    $original['client_name'],
    $original['client_address'],
    $original['purpose'],
    $original['value_basis'],
    $original['value_premise'],
    $original['first_viewing'],
]);

$newId = (int) $pdo->lastInsertId();

// ── Log ───────────────────────────────────────────────────────
logActivity('duplicated', $original['client_name'], $newId);

jsonResponse(true, __('duplicated'), 200, ['new_id' => $newId]);
