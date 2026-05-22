<?php
/**
 * Add Valuation
 *
 * GET  → show blank form
 * POST → validate → INSERT → redirect to dashboard with flash
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$errors = [];
$v      = []; // form field values (repopulated on error)

// ── Allowed ENUM values for server-side validation ────────────
$allowedPurpose  = array_keys(purposeLabels());
$allowedBasis    = array_keys(valueBasisLabels());
$allowedPremise  = array_keys(valuePremiseLabels());

// ── POST: process form ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Collect & trim inputs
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

    // Insert
    if (empty($errors)) {
        $pdo  = getDB();
        $stmt = $pdo->prepare('
            INSERT INTO valuations
                (user_id, client_name, client_address, purpose, value_basis, value_premise, first_viewing)
            VALUES
                (?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute([
            $userId,
            $v['client_name'],
            $v['client_address'],
            $v['purpose'],
            $v['value_basis'],
            $v['value_premise'],
            toMysqlDatetime($v['first_viewing']),
        ]);

        logActivity('added', $v['client_name'], (int) $pdo->lastInsertId());
        setFlash('success', __('valuation_added'));
        header('Location: /dashboard.php');
        exit;
    }
}

// ── View ──────────────────────────────────────────────────────
$pageTitle = __('add_valuation');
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
            <h1 class="page-header__title"><?= e(__('add_valuation')) ?></h1>
        </div>
    </div>

    <?php renderFlash(); ?>

    <!-- Form card -->
    <div class="card">
        <div class="card__header">
            <span class="card__title"><?= e(__('valuation')) ?></span>
            <span class="badge"><?= e(__('add')) ?></span>
        </div>
        <div class="card__body">

            <form method="POST" action="/valuation_add.php" data-validate novalidate>

                <?php require __DIR__ . '/includes/partials/valuation_form.php'; ?>

                <div class="form-actions" style="margin-top:2rem; padding-top:1.5rem; border-top:1px solid var(--color-border);">
                    <button type="submit" class="btn btn--primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= e(__('save')) ?>
                    </button>
                    <a href="/dashboard.php" class="btn btn--secondary">
                        <?= e(__('cancel')) ?>
                    </a>
                </div>

            </form>

        </div><!-- /.card__body -->
    </div><!-- /.card -->

</div><!-- /.container -->
</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
