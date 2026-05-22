<?php
/**
 * Valuation Detail
 *
 * Displays a single valuation in a clean, print-ready layout.
 * Accessible from the dashboard via the eye icon.
 * Includes a print stylesheet trigger in the header.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$pdo    = getDB();

$id = (int) get('id');

if ($id <= 0) {
    setFlash('error', __('valuation_not_found'));
    header('Location: /dashboard.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM valuations WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$id, $userId]);
$v = $stmt->fetch();

if (!$v) {
    setFlash('error', __('valuation_not_found'));
    header('Location: /dashboard.php');
    exit;
}

$purposeLabels = purposeLabels();
$basisLabels   = valueBasisLabels();
$premiseLabels = valuePremiseLabels();

$dtViewing = DateTime::createFromFormat('Y-m-d H:i:s', $v['first_viewing']);
$dtCreated = DateTime::createFromFormat('Y-m-d H:i:s', $v['created_at']);
$dtUpdated = DateTime::createFromFormat('Y-m-d H:i:s', $v['updated_at']);

$pageTitle = __('valuation_detail') . ' — ' . $v['client_name'];
require_once __DIR__ . '/includes/partials/head.php';
?>
<style>
/* ── Detail page layout ──────────────────────────────────── */
.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--color-border);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-md);
    overflow: hidden;
}
.detail-cell {
    background: var(--color-surface);
    padding: 1rem 1.25rem;
}
.detail-cell--full { grid-column: 1 / -1; }
.detail-cell__label {
    font-size: .7rem;
    font-weight: 600;
    letter-spacing: .7px;
    text-transform: uppercase;
    color: var(--color-text-muted);
    margin-bottom: .35rem;
}
.detail-cell__value {
    font-size: .9375rem;
    color: var(--color-text);
    font-weight: 500;
}
.detail-cell__value--accent {
    color: var(--color-accent);
    font-weight: 600;
}

/* ── Print styles ────────────────────────────────────────── */
@media print {
    .nav, .no-print, footer { display: none !important; }
    body { background: white; color: black; }
    .detail-grid { border: 1px solid #ccc; }
    .detail-cell { background: white; }
    .card { box-shadow: none; border: 1px solid #ccc; }
    .print-header { display: block !important; }
}
.print-header { display: none; }
</style>

<?php require_once __DIR__ . '/includes/partials/nav.php'; ?>

<main style="padding-bottom:3rem;">
<div class="container" style="max-width:800px;">

    <!-- Page header -->
    <div class="page-header">
        <div>
            <a href="/dashboard.php" class="btn btn--secondary btn--sm no-print" style="margin-bottom:.75rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                <?= e(__('back')) ?>
            </a>
            <h1 class="page-header__title"><?= e(__('valuation_detail')) ?></h1>
            <p class="page-header__sub"><?= e($v['client_name']) ?></p>
        </div>
        <div style="display:flex; gap:.5rem;" class="no-print">
            <a href="/valuation_edit.php?id=<?= $id ?>" class="btn btn--secondary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                <?= e(__('edit')) ?>
            </a>
            <button onclick="window.print()" class="btn btn--primary">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <?= e(__('print_valuation')) ?>
            </button>
        </div>
    </div>

    <!-- Print-only header -->
    <div class="print-header" style="margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px solid #000;">
        <h1 style="font-size:1.5rem; margin-bottom:.25rem;"><?= e(__('app_name')) ?></h1>
        <p style="font-size:.875rem; color:#555;">
            <?= e(__('print_prepared_by')) ?>: <?= e(currentUserName()) ?> &nbsp;|&nbsp;
            <?= e(__('print_date')) ?>: <?= date('d. m. Y') ?> &nbsp;|&nbsp;
            <?= e(__('print_ref')) ?>: #<?= $id ?>
        </p>
    </div>

    <!-- Detail card -->
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card__header">
            <span class="card__title"><?= e(__('client_name')) ?> / <?= e(__('client_address')) ?></span>
            <span class="badge">#<?= $id ?></span>
        </div>
        <div class="card__body" style="padding:0;">
            <div class="detail-grid">

                <div class="detail-cell detail-cell--full">
                    <div class="detail-cell__label"><?= e(__('client_name')) ?></div>
                    <div class="detail-cell__value"><?= e($v['client_name']) ?></div>
                </div>

                <div class="detail-cell detail-cell--full">
                    <div class="detail-cell__label"><?= e(__('client_address')) ?></div>
                    <div class="detail-cell__value"><?= e($v['client_address']) ?></div>
                </div>

                <div class="detail-cell detail-cell--full">
                    <div class="detail-cell__label"><?= e(__('purpose')) ?></div>
                    <div class="detail-cell__value detail-cell__value--accent">
                        <?= resolveLabel($v['purpose'], $purposeLabels) ?>
                    </div>
                </div>

                <div class="detail-cell">
                    <div class="detail-cell__label"><?= e(__('value_basis')) ?></div>
                    <div class="detail-cell__value"><?= resolveLabel($v['value_basis'], $basisLabels) ?></div>
                </div>

                <div class="detail-cell">
                    <div class="detail-cell__label"><?= e(__('value_premise')) ?></div>
                    <div class="detail-cell__value"><?= resolveLabel($v['value_premise'], $premiseLabels) ?></div>
                </div>

                <div class="detail-cell detail-cell--full">
                    <div class="detail-cell__label"><?= e(__('first_viewing')) ?></div>
                    <div class="detail-cell__value detail-cell__value--accent" style="font-size:1.1rem;">
                        <?= $dtViewing ? e($dtViewing->format('d. m. Y')) : '—' ?>
                        <?php if ($dtViewing): ?>
                        <span style="font-size:.9rem; font-weight:400; color:var(--color-text-muted); margin-left:.5rem;">
                            <?= e($dtViewing->format('H:i')) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Timestamps -->
    <div class="card">
        <div class="card__body">
            <div style="display:flex; gap:2rem; flex-wrap:wrap; font-size:.8125rem; color:var(--color-text-muted);">
                <span>
                    <strong style="color:var(--color-text);"><?= e(__('created_at')) ?>:</strong>
                    <?= $dtCreated ? e($dtCreated->format('d. m. Y, H:i')) : '—' ?>
                </span>
                <span>
                    <strong style="color:var(--color-text);"><?= e(__('updated_at')) ?>:</strong>
                    <?= $dtUpdated ? e($dtUpdated->format('d. m. Y, H:i')) : '—' ?>
                </span>
            </div>
        </div>
    </div>

</div>
</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
