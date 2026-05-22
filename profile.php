<?php
/**
 * Profile Page
 *
 * Two sections:
 *   1. Personal info (first name, last name, email)
 *   2. Change password
 *
 * Both are separate POST forms on the same page, distinguished
 * by a hidden `_action` field.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$pdo    = getDB();

// Fetch current user data
$stmtUser = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$stmtUser->execute([$userId]);
$user = $stmtUser->fetch();

// Valuation count for the profile stats
$stmtCount = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ?');
$stmtCount->execute([$userId]);
$valuationCount = (int) $stmtCount->fetchColumn();

$errorsInfo = [];
$errorsPw   = [];

// ── POST ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('_action');

    // ── Update profile info ────────────────────────────────────
    if ($action === 'info') {
        $firstName = post('first_name');
        $lastName  = post('last_name');
        $email     = post('email');

        if ($firstName === '') $errorsInfo['first_name'] = __('field_required');
        if ($lastName  === '') $errorsInfo['last_name']  = __('field_required');

        if ($email === '') {
            $errorsInfo['email'] = __('field_required');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorsInfo['email'] = __('invalid_email');
        }

        // Check email uniqueness (excluding current user)
        if (empty($errorsInfo)) {
            $stmtCheck = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
            $stmtCheck->execute([$email, $userId]);
            if ($stmtCheck->fetch()) {
                $errorsInfo['email'] = __('register_email_taken');
            }
        }

        if (empty($errorsInfo)) {
            $pdo->prepare('UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?')
                ->execute([$firstName, $lastName, $email, $userId]);

            // Update session so the nav name refreshes immediately
            $_SESSION['user_first_name'] = $firstName;
            $_SESSION['user_last_name']  = $lastName;
            $_SESSION['user_email']      = $email;

            // Refresh $user for the view
            $user['first_name'] = $firstName;
            $user['last_name']  = $lastName;
            $user['email']      = $email;

            setFlash('success', __('profile_updated'));
            header('Location: /profile.php');
            exit;
        }
    }

    // ── Change password ────────────────────────────────────────
    if ($action === 'password') {
        $currentPw  = post('current_password');
        $newPw      = post('new_password');
        $confirmPw  = post('confirm_password');

        if ($currentPw === '') $errorsPw['current_password'] = __('field_required');
        if ($newPw     === '') $errorsPw['new_password']     = __('field_required');
        elseif (strlen($newPw) < 8) $errorsPw['new_password'] = __('password_min');
        if ($confirmPw === '') $errorsPw['confirm_password'] = __('field_required');

        if (empty($errorsPw)) {
            if (!password_verify($currentPw, $user['password'])) {
                $errorsPw['current_password'] = __('profile_pw_wrong');
            } elseif ($newPw !== $confirmPw) {
                $errorsPw['confirm_password'] = __('profile_pw_mismatch');
            } else {
                $hash = password_hash($newPw, PASSWORD_BCRYPT, ['cost' => 12]);
                $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')
                    ->execute([$hash, $userId]);

                setFlash('success', __('profile_pw_updated'));
                header('Location: /profile.php');
                exit;
            }
        }
    }
}

$pageTitle = __('profile_title');
require_once __DIR__ . '/includes/partials/head.php';
?>

<?php require_once __DIR__ . '/includes/partials/nav.php'; ?>

<main style="padding-bottom:3rem;">
<div class="container" style="max-width:760px;">

    <div class="page-header">
        <div>
            <h1 class="page-header__title"><?= e(__('profile_title')) ?></h1>
            <p class="page-header__sub"><?= e($user['email']) ?></p>
        </div>
    </div>

    <?php renderFlash(); ?>

    <!-- Stats strip -->
    <div class="stats-row" style="margin-bottom:1.5rem;">
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('total_valuations')) ?></div>
            <div class="stat-card__value"><?= $valuationCount ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('member_since')) ?></div>
            <div class="stat-card__value" style="font-size:1.25rem;">
                <?php
                $since = DateTime::createFromFormat('Y-m-d H:i:s', $user['created_at']);
                echo $since ? e($since->format('m / Y')) : '—';
                ?>
            </div>
        </div>
    </div>

    <!-- ── Personal info form ── -->
    <div class="card" style="margin-bottom:1.25rem;">
        <div class="card__header">
            <span class="card__title"><?= e(__('profile_info')) ?></span>
        </div>
        <div class="card__body">
            <form method="POST" action="/profile.php" data-validate novalidate>
                <input type="hidden" name="_action" value="info">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="first_name">
                            <?= e(__('first_name')) ?><span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="text" id="first_name" name="first_name"
                            class="form-input <?= isset($errorsInfo['first_name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($_POST['first_name'] ?? $user['first_name']) ?>"
                            required autocomplete="given-name"
                            data-error-required="<?= e(__('field_required')) ?>">
                        <?php if (isset($errorsInfo['first_name'])): ?>
                            <div class="form-error"><?= e($errorsInfo['first_name']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="last_name">
                            <?= e(__('last_name')) ?><span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="text" id="last_name" name="last_name"
                            class="form-input <?= isset($errorsInfo['last_name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($_POST['last_name'] ?? $user['last_name']) ?>"
                            required autocomplete="family-name"
                            data-error-required="<?= e(__('field_required')) ?>">
                        <?php if (isset($errorsInfo['last_name'])): ?>
                            <div class="form-error"><?= e($errorsInfo['last_name']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">
                        <?= e(__('email')) ?><span class="required" aria-hidden="true">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        class="form-input <?= isset($errorsInfo['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e($_POST['email'] ?? $user['email']) ?>"
                        required autocomplete="email"
                        data-error-required="<?= e(__('field_required')) ?>"
                        data-error-email="<?= e(__('invalid_email')) ?>">
                    <?php if (isset($errorsInfo['email'])): ?>
                        <div class="form-error"><?= e($errorsInfo['email']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                        <?= e(__('save')) ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ── Change password form ── -->
    <div class="card">
        <div class="card__header">
            <span class="card__title"><?= e(__('profile_security')) ?></span>
        </div>
        <div class="card__body">
            <form method="POST" action="/profile.php" data-validate novalidate>
                <input type="hidden" name="_action" value="password">

                <div class="form-group">
                    <label class="form-label" for="current_password">
                        <?= e(__('current_password')) ?><span class="required" aria-hidden="true">*</span>
                    </label>
                    <input type="password" id="current_password" name="current_password"
                        class="form-input <?= isset($errorsPw['current_password']) ? 'is-invalid' : '' ?>"
                        required autocomplete="current-password"
                        data-error-required="<?= e(__('field_required')) ?>">
                    <?php if (isset($errorsPw['current_password'])): ?>
                        <div class="form-error"><?= e($errorsPw['current_password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="new_password">
                            <?= e(__('new_password')) ?><span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="password" id="new_password" name="new_password"
                            class="form-input <?= isset($errorsPw['new_password']) ? 'is-invalid' : '' ?>"
                            required autocomplete="new-password"
                            data-min-length="8"
                            data-error-required="<?= e(__('field_required')) ?>"
                            data-error-length="<?= e(__('password_min')) ?>">
                        <div class="form-hint"><?= e(__('password_min')) ?></div>
                        <?php if (isset($errorsPw['new_password'])): ?>
                            <div class="form-error"><?= e($errorsPw['new_password']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">
                            <?= e(__('confirm_password')) ?><span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password"
                            class="form-input <?= isset($errorsPw['confirm_password']) ? 'is-invalid' : '' ?>"
                            required autocomplete="new-password"
                            data-error-required="<?= e(__('field_required')) ?>">
                        <?php if (isset($errorsPw['confirm_password'])): ?>
                            <div class="form-error"><?= e($errorsPw['confirm_password']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary">
                        <?= e(__('save')) ?>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
