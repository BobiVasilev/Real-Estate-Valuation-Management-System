<?php
/**
 * Profile Page
 *
 * Sections:
 *   1. Avatar upload / remove
 *   2. Statistics cards
 *   3. Personal info (name, email)
 *   4. Change password
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$userId = currentUserId();
$pdo    = getDB();

// ── Fetch user ────────────────────────────────────────────────
$stmtUser = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$stmtUser->execute([$userId]);
$user = $stmtUser->fetch();

// ── Stats ─────────────────────────────────────────────────────
$stmtTotal = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ?');
$stmtTotal->execute([$userId]);
$statTotal = (int) $stmtTotal->fetchColumn();

$stmtUpcoming = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ? AND first_viewing >= NOW()');
$stmtUpcoming->execute([$userId]);
$statUpcoming = (int) $stmtUpcoming->fetchColumn();

$stmtMonth = $pdo->prepare('SELECT COUNT(*) FROM valuations WHERE user_id = ? AND MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())');
$stmtMonth->execute([$userId]);
$statMonth = (int) $stmtMonth->fetchColumn();

$stmtLastAction = $pdo->prepare('SELECT created_at FROM activity_log WHERE user_id = ? ORDER BY created_at DESC LIMIT 1');
$stmtLastAction->execute([$userId]);
$lastActionRow = $stmtLastAction->fetchColumn();
$lastAction = $lastActionRow ? DateTime::createFromFormat('Y-m-d H:i:s', $lastActionRow) : null;

$errorsInfo = [];
$errorsPw   = [];
$errorsPhoto = [];

// ── POST ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('_action');

    // ── Avatar upload ──────────────────────────────────────────
    if ($action === 'avatar') {
        $uploadDir = __DIR__ . '/uploads/avatars/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (!empty($_FILES['avatar']['tmp_name'])) {
            $file     = $_FILES['avatar'];
            $maxBytes = 2 * 1024 * 1024; // 2 MB
            $allowed  = ['image/jpeg', 'image/png'];
            $finfo    = finfo_open(FILEINFO_MIME_TYPE);
            $mime     = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errorsPhoto['avatar'] = __('profile_photo_invalid');
            } elseif ($file['size'] > $maxBytes) {
                $errorsPhoto['avatar'] = __('profile_photo_invalid');
            } elseif (!in_array($mime, $allowed, true)) {
                $errorsPhoto['avatar'] = __('profile_photo_invalid');
            } else {
                // Delete old avatar
                if (!empty($user['avatar'])) {
                    $oldPath = $uploadDir . basename($user['avatar']);
                    if (file_exists($oldPath)) @unlink($oldPath);
                }

                $ext      = $mime === 'image/png' ? 'png' : 'jpg';
                $filename = 'avatar_' . $userId . '_' . time() . '.' . $ext;
                $dest     = $uploadDir . $filename;

                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $relPath = '/uploads/avatars/' . $filename;
                    $pdo->prepare('UPDATE users SET avatar = ? WHERE id = ?')
                        ->execute([$relPath, $userId]);
                    $user['avatar'] = $relPath;
                    setFlash('success', __('profile_photo_updated'));
                    header('Location: /profile.php');
                    exit;
                }
            }
        } elseif (post('remove_avatar') === '1') {
            // Remove avatar
            if (!empty($user['avatar'])) {
                $oldPath = __DIR__ . '/uploads/avatars/' . basename($user['avatar']);
                if (file_exists($oldPath)) @unlink($oldPath);
            }
            $pdo->prepare('UPDATE users SET avatar = NULL WHERE id = ?')->execute([$userId]);
            $user['avatar'] = null;
            setFlash('success', __('profile_photo_removed'));
            header('Location: /profile.php');
            exit;
        }
    }

    // ── Update info ────────────────────────────────────────────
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

        if (empty($errorsInfo)) {
            $stmtCheck = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ? LIMIT 1');
            $stmtCheck->execute([$email, $userId]);
            if ($stmtCheck->fetch()) $errorsInfo['email'] = __('register_email_taken');
        }

        if (empty($errorsInfo)) {
            $pdo->prepare('UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?')
                ->execute([$firstName, $lastName, $email, $userId]);
            $_SESSION['user_first_name'] = $firstName;
            $_SESSION['user_last_name']  = $lastName;
            $_SESSION['user_email']      = $email;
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
        $currentPw = post('current_password');
        $newPw     = post('new_password');
        $confirmPw = post('confirm_password');

        if ($currentPw === '') $errorsPw['current_password'] = __('field_required');
        if ($newPw === '')     $errorsPw['new_password']     = __('field_required');
        elseif (strlen($newPw) < 8) $errorsPw['new_password'] = __('password_min');
        if ($confirmPw === '') $errorsPw['confirm_password'] = __('field_required');

        if (empty($errorsPw)) {
            if (!password_verify($currentPw, $user['password'])) {
                $errorsPw['current_password'] = __('profile_pw_wrong');
            } elseif ($newPw !== $confirmPw) {
                $errorsPw['confirm_password'] = __('profile_pw_mismatch');
            } else {
                $hash = password_hash($newPw, PASSWORD_BCRYPT, ['cost' => 12]);
                $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$hash, $userId]);
                setFlash('success', __('profile_pw_updated'));
                header('Location: /profile.php');
                exit;
            }
        }
    }
}

// ── Avatar HTML helper ────────────────────────────────────────
$avatarSrc  = !empty($user['avatar']) ? e($user['avatar']) : null;
$initials   = strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1));
$memberSince = DateTime::createFromFormat('Y-m-d H:i:s', $user['created_at']);

$pageTitle = __('profile_title');
require_once __DIR__ . '/includes/partials/head.php';
?>
<style>
.avatar-wrap {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.avatar-img {
    width: 96px; height: 96px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--color-border);
    flex-shrink: 0;
}

.avatar-placeholder {
    width: 96px; height: 96px;
    border-radius: 50%;
    background: var(--color-accent);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-family: var(--font-display);
    font-size: 2rem;
    flex-shrink: 0;
    border: 3px solid var(--color-border);
}

.avatar-actions { display: flex; flex-direction: column; gap: .5rem; }

.avatar-upload-label {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    padding: .5rem 1rem;
    font-size: .875rem;
    font-weight: 500;
    border: 1.5px solid var(--color-border);
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: all var(--transition);
    color: var(--color-text-muted);
    background: var(--color-surface-2);
}

.avatar-upload-label:hover {
    border-color: var(--color-accent);
    color: var(--color-accent);
}

.avatar-upload-label svg { width: 14px; height: 14px; stroke: currentColor; fill: none; }
</style>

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

    <!-- ── Stats strip ─────────────────────────────────────────── -->
    <div class="stats-row" style="margin-bottom:1.5rem;">
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('stat_total')) ?></div>
            <div class="stat-card__value"><?= $statTotal ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('stat_upcoming')) ?></div>
            <div class="stat-card__value stat-card__value--accent"><?= $statUpcoming ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('stat_this_month')) ?></div>
            <div class="stat-card__value"><?= $statMonth ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-card__label"><?= e(__('member_since')) ?></div>
            <div class="stat-card__value" style="font-size:1.25rem;">
                <?= $memberSince ? e($memberSince->format('m / Y')) : '—' ?>
            </div>
        </div>
    </div>

    <!-- ── Avatar ──────────────────────────────────────────────── -->
    <div class="card" style="margin-bottom:1.25rem;">
        <div class="card__header">
            <span class="card__title"><?= e(__('profile_photo')) ?></span>
        </div>
        <div class="card__body">

            <?php if (!empty($errorsPhoto['avatar'])): ?>
                <div class="alert alert--error"><?= e($errorsPhoto['avatar']) ?></div>
            <?php endif; ?>

            <div class="avatar-wrap">
                <!-- Current avatar or initials -->
                <?php if ($avatarSrc): ?>
                    <img src="<?= $avatarSrc ?>" alt="<?= e(currentUserName()) ?>" class="avatar-img">
                <?php else: ?>
                    <div class="avatar-placeholder" aria-hidden="true"><?= e($initials) ?></div>
                <?php endif; ?>

                <div class="avatar-actions">
                    <!-- Upload -->
                    <form method="POST" action="/profile.php" enctype="multipart/form-data" id="avatar-form">
                        <input type="hidden" name="_action" value="avatar">
                        <label class="avatar-upload-label" for="avatar-input">
                            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <?= e(__('profile_photo_change')) ?>
                        </label>
                        <input type="file" id="avatar-input" name="avatar" accept="image/jpeg,image/png"
                               style="display:none;" onchange="document.getElementById('avatar-form').submit()">
                    </form>

                    <!-- Remove (only if avatar exists) -->
                    <?php if ($avatarSrc): ?>
                    <form method="POST" action="/profile.php">
                        <input type="hidden" name="_action" value="avatar">
                        <input type="hidden" name="remove_avatar" value="1">
                        <button type="submit" class="btn btn--danger btn--sm" style="width:100%;">
                            <?= e(__('profile_photo_remove')) ?>
                        </button>
                    </form>
                    <?php endif; ?>

                    <p class="form-hint" style="margin:0;"><?= e(__('profile_photo_hint')) ?></p>
                </div>
            </div>

        </div>
    </div>

    <!-- ── Personal info ──────────────────────────────────────── -->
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
                            <?= e(__('first_name')) ?><span class="required">*</span>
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
                            <?= e(__('last_name')) ?><span class="required">*</span>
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
                        <?= e(__('email')) ?><span class="required">*</span>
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

    <!-- ── Change password ────────────────────────────────────── -->
    <div class="card">
        <div class="card__header">
            <span class="card__title"><?= e(__('profile_security')) ?></span>
        </div>
        <div class="card__body">
            <form method="POST" action="/profile.php" data-validate novalidate>
                <input type="hidden" name="_action" value="password">

                <div class="form-group">
                    <label class="form-label" for="current_password">
                        <?= e(__('current_password')) ?><span class="required">*</span>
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
                            <?= e(__('new_password')) ?><span class="required">*</span>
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
                            <?= e(__('confirm_password')) ?><span class="required">*</span>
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
                    <button type="submit" class="btn btn--primary"><?= e(__('save')) ?></button>
                </div>
            </form>
        </div>
    </div>

</div>
</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
