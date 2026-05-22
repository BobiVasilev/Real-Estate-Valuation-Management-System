<?php
/**
 * Dashboard — Phase 5
 *
 * Left column : filter toolbar + paginated valuations table
 * Right column: upcoming viewings widget + donut chart
 * Footer strip: activity log (last 8 entries)
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$pdo    = getDB();

// ── Search / filter / sort / page params ──────────────────────
$search        = get('q');
$filterPurpose = get('purpose');
$filterBasis   = get('basis');
$sort          = get('sort');
$page          = max(1, (int) ($_GET['page'] ?? 1));
$perPage       = 10;

$allowedSorts = ['date_desc','date_asc','name_asc','name_desc'];
if (!in_array($sort, $allowedSorts, true)) $sort = 'date_desc';

$orderBy = match($sort) {
    'date_asc'  => 'first_viewing ASC',
    'name_asc'  => 'client_name ASC',
    'name_desc' => 'client_name DESC',
    default     => 'created_at DESC',
};

// ── Build filtered query ───────────────────────────────────────
$where  = ['user_id = ?'];
$params = [$userId];

if ($search !== '') {
    $where[]  = '(client_name LIKE ? OR client_address LIKE ?)';
    $like     = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}

$allowedPurposeKeys = array_keys(purposeLabels());
if ($filterPurpose !== '' && in_array($filterPurpose, $allowedPurposeKeys, true)) {
    $where[]  = 'purpose = ?';
    $params[] = $filterPurpose;
}

$allowedBasisKeys = array_keys(valueBasisLabels());
if ($filterBasis !== '' && in_array($filterBasis, $allowedBasisKeys, true)) {
    $where[]  = 'value_basis = ?';
    $params[] = $filterBasis;
}

$whereSQL = implode(' AND ', $where);

// Count for pagination
$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM valuations WHERE $whereSQL");
$stmtCount->execute($params);
$filteredTotal = (int) $stmtCount->fetchColumn();

$pag = paginate($filteredTotal, $perPage, $page);

// Fetch page
$stmtRows = $pdo->prepare("
    SELECT id, client_name, client_address, purpose, value_basis, value_premise,
           first_viewing, created_at
    FROM   valuations
    WHERE  $whereSQL
    ORDER BY $orderBy
    LIMIT  {$pag['per_page']} OFFSET {$pag['offset']}
");
$stmtRows->execute($params);
$valuations = $stmtRows->fetchAll();

// ── Stats (full dataset) ───────────────────────────────────────
$stmtTotal = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ?');
$stmtTotal->execute([$userId]);
$total = (int) $stmtTotal->fetchColumn();

$stmtUp = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ? AND first_viewing >= NOW()');
$stmtUp->execute([$userId]);
$upcomingCount = (int) $stmtUp->fetchColumn();

$stmtRecent = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)');
$stmtRecent->execute([$userId]);
$recentCount = (int) $stmtRecent->fetchColumn();

// ── Upcoming viewings (next 5) ────────────────────────────────
$stmtUpList = $pdo->prepare('
    SELECT id, client_name, client_address, purpose, first_viewing
    FROM   valuations
    WHERE  user_id = ? AND first_viewing >= NOW()
    ORDER BY first_viewing ASC
    LIMIT  5
');
$stmtUpList->execute([$userId]);
$upcomingList = $stmtUpList->fetchAll();

// ── Purpose breakdown for chart ───────────────────────────────
$stmtChart = $pdo->prepare('
    SELECT purpose, COUNT(*) AS cnt
    FROM   valuations
    WHERE  user_id = ?
    GROUP BY purpose
    ORDER BY cnt DESC
');
$stmtChart->execute([$userId]);
$chartData = $stmtChart->fetchAll();

// ── Recent activity (last 8) ──────────────────────────────────
$stmtLog = $pdo->prepare('
    SELECT action, client_name, valuation_id, created_at
    FROM   activity_log
    WHERE  user_id = ?
    ORDER BY created_at DESC
    LIMIT  8
');
$stmtLog->execute([$userId]);
$activityLog = $stmtLog->fetchAll();

// ── Label maps ────────────────────────────────────────────────
$purposeLabels = purposeLabels();
$basisLabels   = valueBasisLabels();
$premiseLabels = valuePremiseLabels();

$sortLabels = [
    'date_desc' => __('sort_date_desc'),
    'date_asc'  => __('sort_date_asc'),
    'name_asc'  => __('sort_name_asc'),
    'name_desc' => __('sort_name_desc'),
];

$isFiltering = ($search !== '' || $filterPurpose !== '' || $filterBasis !== '');

// ── CSV export ────────────────────────────────────────────────
if (get('export') === 'csv') {
    // Re-fetch without pagination
    $stmtAll = $pdo->prepare("SELECT * FROM valuations WHERE $whereSQL ORDER BY $orderBy");
    $stmtAll->execute($params);
    $allRows = $stmtAll->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="cenitve-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
    fputcsv($out, [__('client_name'), __('client_address'), __('purpose'), __('value_basis'), __('value_premise'), __('first_viewing'), __('created_at')], ';');
    foreach ($allRows as $v) {
        $dt = DateTime::createFromFormat('Y-m-d H:i:s', $v['first_viewing']);
        $cr = DateTime::createFromFormat('Y-m-d H:i:s', $v['created_at']);
        fputcsv($out, [
            $v['client_name'], $v['client_address'],
            $purposeLabels[$v['purpose']] ?? $v['purpose'],
            $basisLabels[$v['value_basis']] ?? $v['value_basis'],
            $premiseLabels[$v['value_premise']] ?? $v['value_premise'],
            $dt ? $dt->format('d. m. Y H:i') : '',
            $cr ? $cr->format('d. m. Y') : '',
        ], ';');
    }
    fclose($out);
    exit;
}

// ── Chart colours ─────────────────────────────────────────────
$chartColours = ['#8B6F47','#C4975A','#D4B896','#6B5337','#E8D5BC','#A0845C'];

// Build donut SVG data
$chartTotal = array_sum(array_column($chartData, 'cnt'));
$donutPaths = '';
$donutLegend = [];
if ($chartTotal > 0) {
    $offset = 0;
    $cx = 60; $cy = 60; $r = 48; $stroke = 22;
    $circumference = 2 * M_PI * $r;
    foreach ($chartData as $i => $row) {
        $pct   = $row['cnt'] / $chartTotal;
        $dash  = $pct * $circumference;
        $gap   = $circumference - $dash;
        $rot   = ($offset / $chartTotal) * 360 - 90;
        $colour = $chartColours[$i % count($chartColours)];
        $donutPaths .= sprintf(
            '<circle cx="%d" cy="%d" r="%d" fill="none" stroke="%s" stroke-width="%d"
                stroke-dasharray="%.4f %.4f"
                transform="rotate(%.4f %d %d)"
                style="transition:stroke-dasharray .5s ease"/>',
            $cx, $cy, $r, $colour, $stroke, $dash, $gap, $rot, $cx, $cy
        );
        $donutLegend[] = ['label' => $purposeLabels[$row['purpose']] ?? $row['purpose'], 'count' => $row['cnt'], 'colour' => $colour];
        $offset += $row['cnt'];
    }
}

// ── View ──────────────────────────────────────────────────────
$pageTitle = __('dashboard_title');
require_once __DIR__ . '/includes/partials/head.php';
?>

<?php require_once __DIR__ . '/includes/partials/nav.php'; ?>

<main style="padding-bottom:3rem;">
<div class="container">

    <!-- Page header -->
    <div class="page-header">
        <div>
            <h1 class="page-header__title"><?= e(__('dashboard_title')) ?></h1>
            <p class="page-header__sub"><?= e(currentUserName()) ?></p>
        </div>
        <a href="/valuation_add.php" class="btn btn--primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            <?= e(__('add_valuation')) ?>
        </a>
    </div>

    <!-- Flash -->
    <?php renderFlash(); ?>

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('dashboard_total')) ?></div>
            <div class="stat-card__value" id="stat-total"><?= $total ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('dashboard_upcoming')) ?></div>
            <div class="stat-card__value stat-card__value--accent"><?= $upcomingCount ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('dashboard_recent')) ?></div>
            <div class="stat-card__value"><?= $recentCount ?></div>
        </div>
    </div>

    <?php if ($total === 0): ?>
    <!-- Empty state -->
    <div class="card">
        <div class="empty-state">
            <div class="empty-state__icon">
                <svg viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><line x1="9" y1="15" x2="15" y2="15"/></svg>
            </div>
            <h2 class="empty-state__title"><?= e(__('dashboard_empty')) ?></h2>
            <p class="empty-state__text text-muted"><?= e(__('dashboard_empty_cta')) ?></p>
            <a href="/valuation_add.php" class="btn btn--primary">+ <?= e(__('add_valuation')) ?></a>
        </div>
    </div>

    <?php else: ?>
    <!-- Two-column layout -->
    <div class="dashboard-cols">

        <!-- ══ LEFT: table + filter ══ -->
        <div>
            <!-- Filter toolbar -->
            <div class="card" style="margin-bottom:1rem;">
                <div class="card__body" style="padding:1rem 1.25rem;">
                    <form method="GET" action="/dashboard.php" id="filter-form">
                        <div style="display:flex; gap:.75rem; flex-wrap:wrap; align-items:flex-end;">
                            <!-- Search -->
                            <div style="flex:1; min-width:160px;">
                                <label class="form-label" for="q" style="margin-bottom:.25rem;"><?= e(__('client_name')) ?></label>
                                <div style="position:relative;">
                                    <svg style="position:absolute;left:.65rem;top:50%;transform:translateY(-50%);pointer-events:none;color:var(--color-text-muted);" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    <input type="text" id="q" name="q" class="form-input" style="padding-left:2rem;" value="<?= e($search) ?>" placeholder="<?= e(__('search_placeholder')) ?>">
                                </div>
                            </div>
                            <!-- Purpose -->
                            <div style="min-width:140px;">
                                <label class="form-label" for="f-purpose" style="margin-bottom:.25rem;"><?= e(__('purpose')) ?></label>
                                <select id="f-purpose" name="purpose" class="form-select">
                                    <option value=""><?= e(__('filter_purpose')) ?></option>
                                    <?php foreach ($purposeLabels as $k => $l): ?>
                                    <option value="<?= e($k) ?>" <?= $filterPurpose === $k ? 'selected' : '' ?>><?= e($l) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Basis -->
                            <div style="min-width:140px;">
                                <label class="form-label" for="f-basis" style="margin-bottom:.25rem;"><?= e(__('value_basis')) ?></label>
                                <select id="f-basis" name="basis" class="form-select">
                                    <option value=""><?= e(__('filter_basis')) ?></option>
                                    <?php foreach ($basisLabels as $k => $l): ?>
                                    <option value="<?= e($k) ?>" <?= $filterBasis === $k ? 'selected' : '' ?>><?= e($l) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Sort -->
                            <div style="min-width:120px;">
                                <label class="form-label" for="f-sort" style="margin-bottom:.25rem;"><?= e(__('sort_by')) ?></label>
                                <select id="f-sort" name="sort" class="form-select">
                                    <?php foreach ($sortLabels as $k => $l): ?>
                                    <option value="<?= e($k) ?>" <?= $sort === $k ? 'selected' : '' ?>><?= e($l) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Buttons -->
                            <div style="display:flex; gap:.4rem; padding-bottom:1px;">
                                <button type="submit" class="btn btn--primary btn--sm">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                </button>
                                <?php if ($isFiltering): ?>
                                <a href="/dashboard.php" class="btn btn--secondary btn--sm" title="<?= e(__('filter_clear')) ?>">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Result count + export -->
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:.625rem; flex-wrap:wrap; gap:.5rem;">
                <p style="font-size:.8125rem; color:var(--color-text-muted); margin:0;">
                    <?php if ($isFiltering): ?>
                        <?= e(sprintf(__('showing_results'), $filteredTotal, $total)) ?>
                    <?php else: ?>
                        <?= $total ?> <?= e(__('valuations')) ?>
                    <?php endif; ?>
                </p>
                <div style="display:flex; gap:.4rem;">
                    <?php
                    $exportParams = array_filter(['q' => $search, 'purpose' => $filterPurpose, 'basis' => $filterBasis, 'sort' => $sort, 'export' => 'csv']);
                    ?>
                    <a href="/dashboard.php?<?= e(http_build_query($exportParams)) ?>" class="btn btn--secondary btn--sm">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <?= e(__('export_csv')) ?>
                    </a>
                    <a href="/valuation_print.php" target="_blank" class="btn btn--secondary btn--sm">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        <?= e(__('print_all')) ?>
                    </a>
                </div>
            </div>

            <!-- Table -->
            <?php if (empty($valuations)): ?>
            <div class="card">
                <div class="empty-state" style="padding:3rem 2rem;">
                    <div class="empty-state__icon">
                        <svg viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                    <h2 class="empty-state__title" style="font-size:1.1rem;"><?= e(__('search_no_results')) ?></h2>
                    <a href="/dashboard.php" class="btn btn--secondary"><?= e(__('filter_clear')) ?></a>
                </div>
            </div>
            <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th><?= e(__('client_name')) ?></th>
                            <th><?= e(__('purpose')) ?></th>
                            <th><?= e(__('value_basis')) ?></th>
                            <th><?= e(__('first_viewing')) ?></th>
                            <th><?= e(__('actions')) ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($valuations as $v): ?>
                        <tr data-valuation-row data-id="<?= (int) $v['id'] ?>">

                            <td>
                                <div style="font-weight:500;"><?= e($v['client_name']) ?></div>
                                <div class="td-muted" style="font-size:.8rem;"><?= e($v['client_address']) ?></div>
                            </td>

                            <td><span class="badge"><?= resolveLabel($v['purpose'], $purposeLabels) ?></span></td>

                            <td class="td-muted"><?= resolveLabel($v['value_basis'], $basisLabels) ?></td>

                            <td>
                                <?php
                                $dt = DateTime::createFromFormat('Y-m-d H:i:s', $v['first_viewing']);
                                $isUpcoming = $dt && $dt > new DateTime();
                                ?>
                                <span style="<?= $isUpcoming ? 'color:var(--color-accent);font-weight:500;' : '' ?>">
                                    <?= $dt ? e($dt->format('d. m. Y')) : '—' ?>
                                </span>
                                <?php if ($dt): ?><div class="td-muted" style="font-size:.8rem;"><?= e($dt->format('H:i')) ?></div><?php endif; ?>
                            </td>

                            <td>
                                <div style="display:flex; gap:.3rem; flex-wrap:wrap;">
                                    <a href="/valuation_detail.php?id=<?= (int) $v['id'] ?>" class="btn btn--secondary btn--sm" title="<?= e(__('view_detail')) ?>">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    </a>
                                    <a href="/valuation_edit.php?id=<?= (int) $v['id'] ?>" class="btn btn--secondary btn--sm" title="<?= e(__('edit')) ?>">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    </a>
                                    <button class="btn btn--secondary btn--sm" data-duplicate-id="<?= (int) $v['id'] ?>" title="<?= e(__('duplicate')) ?>">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
                                    </button>
                                    <button class="btn btn--danger btn--sm" data-delete-id="<?= (int) $v['id'] ?>" title="<?= e(__('delete')) ?>">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                                    </button>
                                </div>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                        <tr id="empty-row" style="display:none;">
                            <td colspan="5">
                                <div class="empty-state" style="padding:2rem;"><p class="text-muted"><?= e(__('dashboard_empty')) ?></p></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <!-- Pagination -->
                <?php renderPagination($pag); ?>
            </div>
            <?php endif; ?>
        </div><!-- /left col -->

        <!-- ══ RIGHT: widgets ══ -->
        <div style="display:flex; flex-direction:column; gap:1.25rem;">

            <!-- Upcoming viewings -->
            <div class="card">
                <div class="card__header">
                    <span class="card__title"><?= e(__('upcoming_title')) ?></span>
                    <span class="badge"><?= $upcomingCount ?></span>
                </div>
                <?php if (empty($upcomingList)): ?>
                <div style="padding:1.5rem; text-align:center; color:var(--color-text-muted); font-size:.875rem;">
                    <?= e(__('upcoming_empty')) ?>
                </div>
                <?php else: ?>
                <ul class="upcoming-list">
                    <?php
                    $now      = new DateTime();
                    $tomorrow = (new DateTime())->modify('+1 day')->setTime(0,0,0);
                    $dayAfter = (new DateTime())->modify('+2 days')->setTime(0,0,0);
                    foreach ($upcomingList as $uv):
                        $uDt = DateTime::createFromFormat('Y-m-d H:i:s', $uv['first_viewing']);
                        if (!$uDt) continue;
                        $diff = (int) $now->diff($uDt)->days;
                        $isToday    = $uDt < $tomorrow;
                        $isTomorrow = !$isToday && $uDt < $dayAfter;
                    ?>
                    <li class="upcoming-item">
                        <div class="upcoming-date-badge">
                            <div class="upcoming-date-badge__day"><?= e($uDt->format('j')) ?></div>
                            <div class="upcoming-date-badge__month"><?= e($uDt->format('M')) ?></div>
                        </div>
                        <div class="upcoming-info">
                            <div class="upcoming-client">
                                <a href="/valuation_detail.php?id=<?= (int) $uv['id'] ?>" style="color:inherit; text-decoration:none;">
                                    <?= e($uv['client_name']) ?>
                                </a>
                            </div>
                            <div class="upcoming-meta"><?= e($uDt->format('H:i')) ?> · <span class="badge" style="font-size:.65rem;"><?= resolveLabel($uv['purpose'], $purposeLabels) ?></span></div>
                        </div>
                        <?php if ($isToday): ?>
                            <span class="upcoming-tag upcoming-tag--today"><?= e(__('upcoming_today')) ?></span>
                        <?php elseif ($isTomorrow): ?>
                            <span class="upcoming-tag upcoming-tag--tomorrow"><?= e(__('upcoming_tomorrow')) ?></span>
                        <?php elseif ($diff <= 7): ?>
                            <span class="upcoming-tag upcoming-tag--soon"><?= e(sprintf(__('upcoming_days'), $diff)) ?></span>
                        <?php endif; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>

            <!-- Donut chart -->
            <?php if ($chartTotal > 0): ?>
            <div class="card">
                <div class="card__header">
                    <span class="card__title"><?= e(__('chart_title')) ?></span>
                </div>
                <div class="chart-wrap">
                    <!-- SVG donut -->
                    <svg width="120" height="120" viewBox="0 0 120 120" style="flex-shrink:0; overflow:visible;" aria-hidden="true">
                        <?= $donutPaths ?>
                        <text x="60" y="56" text-anchor="middle" font-family="DM Serif Display,serif"
                              font-size="22" fill="var(--color-text)"><?= $chartTotal ?></text>
                        <text x="60" y="71" text-anchor="middle" font-family="DM Sans,sans-serif"
                              font-size="9" fill="var(--color-text-muted)" letter-spacing="0.5"><?= strtoupper(e(__('valuations'))) ?></text>
                    </svg>
                    <!-- Legend -->
                    <div class="chart-legend">
                        <?php foreach ($donutLegend as $item): ?>
                        <div class="chart-legend__item">
                            <div class="chart-legend__dot" style="background:<?= e($item['colour']) ?>;"></div>
                            <span class="chart-legend__label"><?= e($item['label']) ?></span>
                            <span class="chart-legend__count"><?= (int) $item['count'] ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

        </div><!-- /right col -->
    </div><!-- /.dashboard-cols -->

    <!-- ── Activity log ───────────────────────────────────────── -->
    <div class="card" style="margin-top:1.5rem;">
        <div class="card__header">
            <span class="card__title"><?= e(__('activity_title')) ?></span>
        </div>
        <?php if (empty($activityLog)): ?>
        <div style="padding:1.5rem; text-align:center; color:var(--color-text-muted); font-size:.875rem;">
            <?= e(__('activity_empty')) ?>
        </div>
        <?php else: ?>
        <ul class="activity-list">
            <?php
            $actionIcons = [
                'added'      => '<svg viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
                'updated'    => '<svg viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
                'deleted'    => '<svg viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/></svg>',
                'duplicated' => '<svg viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>',
            ];
            $actionLabels = [
                'added'      => __('activity_added'),
                'updated'    => __('activity_updated'),
                'deleted'    => __('activity_deleted'),
                'duplicated' => __('activity_duplicated'),
            ];
            foreach ($activityLog as $log):
                $logDt = DateTime::createFromFormat('Y-m-d H:i:s', $log['created_at']);
                $ago   = $logDt ? $logDt->format('d. m. Y, H:i') : '—';
            ?>
            <li class="activity-item">
                <div class="activity-icon activity-icon--<?= e($log['action']) ?>">
                    <?= $actionIcons[$log['action']] ?? '' ?>
                </div>
                <div class="activity-body">
                    <div class="activity-action"><?= e($actionLabels[$log['action']] ?? $log['action']) ?></div>
                    <div class="activity-client">
                        <?php if ($log['valuation_id']): ?>
                            <a href="/valuation_detail.php?id=<?= (int) $log['valuation_id'] ?>"
                               style="color:var(--color-text-muted); text-decoration:none;">
                                <?= e($log['client_name']) ?>
                            </a>
                        <?php else: ?>
                            <?= e($log['client_name']) ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="activity-time"><?= e($ago) ?></div>
            </li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

    <?php endif; // total === 0 ?>

</div><!-- /.container -->
</main>

<?php require_once __DIR__ . '/includes/partials/delete_modal.php'; ?>
<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
