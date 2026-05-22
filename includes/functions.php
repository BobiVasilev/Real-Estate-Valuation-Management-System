<?php
/**
 * Shared Utility Functions
 *
 * General-purpose helpers used across the application.
 */

declare(strict_types=1);

// ── Output escaping ──────────────────────────────────────────

/**
 * Escape a value for safe HTML output.
 * Always use this when rendering user-supplied data.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// ── Flash messages ───────────────────────────────────────────

/**
 * Store a one-time flash message in the session.
 *
 * @param string $type  'success' | 'error' | 'info'
 */
function setFlash(string $type, string $message): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear the stored flash message.
 * Returns null if there is no pending message.
 *
 * @return array{type: string, message: string}|null
 */
function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Render the flash message as HTML and clear it.
 * Call once near the top of <main> on every page.
 */
function renderFlash(): void
{
    $flash = getFlash();
    if ($flash === null) {
        return;
    }
    $type    = e($flash['type']);
    $message = e($flash['message']);
    echo <<<HTML
        <div class="alert alert--{$type}" role="alert">
            {$message}
        </div>
    HTML;
}

// ── i18n ─────────────────────────────────────────────────────

/**
 * Load and cache the active language strings.
 * Falls back to Slovenian if the requested file doesn't exist.
 */
function loadLang(): array
{
    static $strings = null;

    if ($strings === null) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $lang = $_SESSION['lang'] ?? 'sl';
        $file = __DIR__ . '/../lang/' . $lang . '.php';

        if (!file_exists($file)) {
            $file = __DIR__ . '/../lang/sl.php';
        }

        $strings = require $file;
    }

    return $strings;
}

/**
 * Translate a key. Returns the key itself if no translation is found.
 *
 * Usage: echo __('login_title');
 */
function __(string $key): string
{
    $strings = loadLang();
    return $strings[$key] ?? $key;
}

/**
 * Return the currently active language code ('sl' or 'en').
 */
function currentLang(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    return $_SESSION['lang'] ?? 'sl';
}

// ── ENUM label maps ──────────────────────────────────────────
// These use the translation system so labels switch with the language.

/** Labels for the `purpose` column */
function purposeLabels(): array
{
    return [
        'zavarovano_posojanje'   => __('purpose_zavarovano_posojanje'),
        'sodni_postopek'         => __('purpose_sodni_postopek'),
        'stecajni_postopek'      => __('purpose_stecajni_postopek'),
        'racunovodsko_porocanje' => __('purpose_racunovodsko_porocanje'),
        'davcni_postopek'        => __('purpose_davcni_postopek'),
        'poslovna_odlocitev'     => __('purpose_poslovna_odlocitev'),
    ];
}

/** Labels for the `value_basis` column */
function valueBasisLabels(): array
{
    return [
        'trzna_vrednost'         => __('basis_trzna_vrednost'),
        'likvidacijska_vrednost' => __('basis_likvidacijska_vrednost'),
        'trzna_najemnina'        => __('basis_trzna_najemnina'),
        'pravicna_vrednost'      => __('basis_pravicna_vrednost'),
    ];
}

/** Labels for the `value_premise` column */
function valuePremiseLabels(): array
{
    return [
        'sedanja_uporaba'          => __('premise_sedanja_uporaba'),
        'najgospodarnejsa_uporaba' => __('premise_najgospodarnejsa_uporaba'),
        'redna_likvidacija'        => __('premise_redna_likvidacija'),
    ];
}

/**
 * Resolve an ENUM key to its human-readable label.
 * Returns the raw key (escaped) if the key isn't in the map.
 */
function resolveLabel(string $key, array $map): string
{
    return e($map[$key] ?? $key);
}

// ── Input helpers ────────────────────────────────────────────

/**
 * Return a trimmed POST value, or an empty string if not set.
 */
function post(string $key): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : '';
}

/**
 * Return a trimmed GET value, or an empty string if not set.
 */
function get(string $key): string
{
    return isset($_GET[$key]) ? trim((string) $_GET[$key]) : '';
}

// ── Validation helpers ───────────────────────────────────────

/**
 * Validate that a value exists in a list of allowed ENUM keys.
 */
function isValidEnum(string $value, array $allowedKeys): bool
{
    return in_array($value, $allowedKeys, true);
}

/**
 * Validate a datetime string in Y-m-d\TH:i (HTML datetime-local) format.
 */
function isValidDatetime(string $value): bool
{
    $d = DateTime::createFromFormat('Y-m-d\TH:i', $value);
    return $d !== false && $d->format('Y-m-d\TH:i') === $value;
}

/**
 * Convert an HTML datetime-local string (Y-m-d\TH:i) to MySQL DATETIME.
 */
function toMysqlDatetime(string $value): string
{
    $d = DateTime::createFromFormat('Y-m-d\TH:i', $value);
    return $d ? $d->format('Y-m-d H:i:s') : '';
}

/**
 * Convert a MySQL DATETIME string to HTML datetime-local format.
 */
function toHtmlDatetime(string $value): string
{
    $d = DateTime::createFromFormat('Y-m-d H:i:s', $value);
    return $d ? $d->format('Y-m-d\TH:i') : '';
}

// ── Activity logging ─────────────────────────────────────────

/**
 * Write one row to activity_log.
 *
 * @param string   $action       'added' | 'updated' | 'deleted' | 'duplicated'
 * @param string   $clientName   Human-readable label for the log entry
 * @param int|null $valuationId  NULL when the record has been deleted
 */
function logActivity(string $action, string $clientName, ?int $valuationId = null): void
{
    $userId = currentUserId();
    if ($userId === null) return;

    try {
        $pdo  = getDB();
        $stmt = $pdo->prepare('
            INSERT INTO activity_log (user_id, action, client_name, valuation_id)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute([$userId, $action, $clientName, $valuationId]);
    } catch (\PDOException $e) {
        error_log('[Activity] Failed to log: ' . $e->getMessage());
        // Non-fatal — never interrupt the main flow
    }
}

// ── Pagination ───────────────────────────────────────────────

/**
 * Calculate pagination metadata.
 *
 * @return array{total:int, per_page:int, current:int, last:int, offset:int}
 */
function paginate(int $total, int $perPage = 10, int $currentPage = 1): array
{
    $last    = max(1, (int) ceil($total / $perPage));
    $current = max(1, min($currentPage, $last));
    $offset  = ($current - 1) * $perPage;

    return [
        'total'    => $total,
        'per_page' => $perPage,
        'current'  => $current,
        'last'     => $last,
        'offset'   => $offset,
    ];
}

/**
 * Render pagination controls as HTML.
 * Preserves existing GET params (search, filters, sort).
 */
function renderPagination(array $pag, string $baseUrl = ''): void
{
    if ($pag['last'] <= 1) return;

    $params = $_GET;
    unset($params['page']);

    $buildUrl = function(int $p) use ($params, $baseUrl): string {
        $q = http_build_query(array_merge($params, ['page' => $p]));
        return ($baseUrl ?: strtok($_SERVER['REQUEST_URI'], '?')) . '?' . $q;
    };

    $current = $pag['current'];
    $last    = $pag['last'];

    echo '<nav class="pagination" aria-label="Pagination">';
    echo '<div class="pagination__info">' . e(sprintf(__('page_of'), $current, $last)) . '</div>';
    echo '<div class="pagination__controls">';

    // Previous
    if ($current > 1) {
        echo '<a href="' . e($buildUrl($current - 1)) . '" class="btn btn--secondary btn--sm">' . e(__('page_prev')) . '</a>';
    } else {
        echo '<span class="btn btn--secondary btn--sm" style="opacity:.4;cursor:default;">' . e(__('page_prev')) . '</span>';
    }

    // Page numbers — show window of 5 around current
    $start = max(1, $current - 2);
    $end   = min($last, $current + 2);

    if ($start > 1) {
        echo '<a href="' . e($buildUrl(1)) . '" class="pagination__num">1</a>';
        if ($start > 2) echo '<span class="pagination__ellipsis">…</span>';
    }

    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $current ? ' pagination__num--active' : '';
        echo '<a href="' . e($buildUrl($i)) . '" class="pagination__num' . $active . '">' . $i . '</a>';
    }

    if ($end < $last) {
        if ($end < $last - 1) echo '<span class="pagination__ellipsis">…</span>';
        echo '<a href="' . e($buildUrl($last)) . '" class="pagination__num">' . $last . '</a>';
    }

    // Next
    if ($current < $last) {
        echo '<a href="' . e($buildUrl($current + 1)) . '" class="btn btn--secondary btn--sm">' . e(__('page_next')) . '</a>';
    } else {
        echo '<span class="btn btn--secondary btn--sm" style="opacity:.4;cursor:default;">' . e(__('page_next')) . '</span>';
    }

    echo '</div></nav>';
}
