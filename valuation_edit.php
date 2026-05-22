<?php
/**
 * Edit Valuation
 *
 * GET  ?id=N → load record, pre-fill form
 * POST ?id=N → validate → UPDATE → redirect to dashboard
 *
 * Ownership is verified on every request — users can only
 * edit their own valuations.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$pdo    = getDB();

// ── Resolve and authorise the record ─────────────────────────
$id = (int) get('id');

if ($id <= 0) {
    setFlash('error', __('valuation_not_found'));
    header('Location: /dashboard.php');
    exit;
}

$stmtFetch = $pdo->prepare('
    SELECT * FROM valuations WHERE id = ? AND user_id = ? LIMIT 1
');
$stmtFetch->execute([$id, $userId]);
$row = $stmtFetch->fetch();

if (!$row) {
    setFlash('error', __('valuation_not_found'));
    header('Location: /dashboard.php');
    exit;
}

// ── Allowed ENUM values ───────────────────────────────────────
$allowedPurpose  = array_keys(purposeLabels());
$allowedBasis    = array_keys(valueBasisLabels());
$allowedPremise  = array_keys(valuePremiseLabels());

$errors = [];

// ── POST: process update ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $v = [
        'client_name'    => post('client_name'),
        'client_address' => post('client_address'),
        'purpose'        => post('purpose'),
        'value_basis'    => post('value_basis'),
        'value_premise'  => post('value_premise'),
        'first_viewing'  => post('first_viewing'),
    ];

    // Validate
    if ($v['client_name'] === '')
        $errors['client_name'] = __('field_required');

    if ($v['client_address'] === '')
        $errors['client_address'] = __('field_required');

    if (!isValidEnum($v['purpose'], $allowedPurpose))
        $errors['purpose'] = __('invalid_option');

    if (!isValidEnum($v['value_basis'], $allowedBasis))
        $errors['value_basis'] = __('invalid_option');

    if (!isValidEnum($v['value_premise'], $allowedPremise))
        $errors['value_premise'] = __('invalid_option');

    if ($v['first_viewing'] === '') {
        $errors['first_viewing'] = __('field_required');
    } elseif (!isValidDatetime($v['first_viewing'])) {
        $errors['first_viewing'] = __('invalid_datetime');
    }

    // Update — re-check ownership in the WHERE clause as a second safety net
    if (empty($errors)) {
        $stmtUp = $pdo->prepare('
            UPDATE valuations
            SET
                client_name    = ?,
                client_address = ?,
                purpose        = ?,
                value_basis    = ?,
                value_premise  = ?,
                first_viewing  = ?
            WHERE id = ? AND user_id = ?
        ');
        $stmtUp->execute([
            $v['client_name'],
            $v['client_address'],
            $v['purpose'],
            $v['value_basis'],
            $v['value_premise'],
            toMysqlDatetime($v['first_viewing']),
            $id,
            $userId,
        ]);

        logActivity('updated', $v['client_name'], $id);
        setFlash('success', __('valuation_updated'));
        header('Location: /dashboard.php');
        exit;
    }

    // On error: keep the submitted values in $v so the form repopulates
} else {
    // GET: populate from DB row, convert datetime to HTML format
    $v = [
        'client_name'    => $row['client_name'],
        'client_address' => $row['client_address'],
        'purpose'        => $row['purpose'],
        'value_basis'    => $row['value_basis'],
        'value_premise'  => $row['value_premise'],
        'first_viewing'  => toHtmlDatetime($row['first_viewing']),
    ];
}

// ── View ──────────────────────────────────────────────────────
$pageTitle = __('edit_valuation');
require_once __DIR__ . '/includes/partials/head.php';
?>

<?php require_once __DIR__ . '/includes/partials/nav.php'; ?>

<main style="padding-bottom:3rem;">
<div class="container" style="max-width:760px;">

    <!-- Page header -->
    <div class="page-header">
        <div>
            <a href="/dashboard.php" class="btn btn--secondary btn--sm" style="margin-bottom:.75rem;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                <?= e(__('back')) ?>
            </a>
            <h1 class="page-header__title"><?= e(__('edit_valuation')) ?></h1>
            <p class="page-header__sub"><?= e($row['client_name']) ?></p>
        </div>
    </div>

    <?php renderFlash(); ?>

    <!-- Metadata strip -->
    <div style="display:flex; gap:1.5rem; margin-bottom:1.5rem; font-size:.8125rem; color:var(--color-text-muted); flex-wrap:wrap;">
        <span>
            <strong style="color:var(--color-text);"><?= e(__('created_at')) ?>:</strong>
            <?php
            $created = DateTime::createFromFormat('Y-m-d H:i:s', $row['created_at']);
            echo $created ? e($created->format('d. m. Y, H:i')) : '—';
            ?>
        </span>
        <span>
            <strong style="color:var(--color-text);"><?= e(__('updated_at')) ?>:</strong>
            <?php
            $updated = DateTime::createFromFormat('Y-m-d H:i:s', $row['updated_at']);
            echo $updated ? e($updated->format('d. m. Y, H:i')) : '—';
            ?>
        </span>
    </div>

    <!-- Form card -->
    <div class="card">
        <div class="card__header">
            <span class="card__title"><?= e(__('valuation')) ?> #<?= $id ?></span>
            <span class="badge"><?= e(__('edit')) ?></span>
        </div>
        <div class="card__body">

            <form method="POST" action="/valuation_edit.php?id=<?= $id ?>" data-validate novalidate>

                <?php require __DIR__ . '/includes/partials/valuation_form.php'; ?>

                <div class="form-actions" style="margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--color-border);">
                    <button type="submit" class="btn btn--primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= e(__('save')) ?>
                    </button>
                    <a href="/dashboard.php" class="btn btn--secondary">
                        <?= e(__('cancel')) ?>
                    </a>
                    <!-- Quick delete from edit page -->
                    <button type="button"
                            class="btn btn--danger btn--sm"
                            data-delete-id="<?= $id ?>"
                            style="margin-left:auto;">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4h6v2"/></svg>
                        <?= e(__('delete')) ?>
                    </button>
                </div>

            </form>

        </div><!-- /.card__body -->
    </div><!-- /.card -->

</div><!-- /.container -->
</main>

<?php require_once __DIR__ . '/includes/partials/delete_modal.php'; ?>
<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>

<script>
// After AJAX delete from the edit page, redirect to dashboard
document.addEventListener('DOMContentLoaded', () => {
    const confirmBtn = document.getElementById('delete-confirm-btn');
    if (!confirmBtn) return;

    // Patch: after successful delete on edit page, navigate away
    const origClick = confirmBtn.onclick;
    confirmBtn.addEventListener('click', () => {
        // Give the fetch in app.js time to complete, then redirect
        setTimeout(() => {
            if (!document.getElementById('delete-modal')?.classList.contains('is-open')) {
                window.location.href = '/dashboard.php';
            }
        }, 600);
    });
});
</script>
