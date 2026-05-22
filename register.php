<?php
/**
 * Registration page
 *
 * GET  → show form
 * POST → validate → insert user → redirect to login
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireGuest(); // already logged in? go to dashboard

$errors = [];
$old    = []; // repopulate form on error

// ── POST: process registration ────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $old = [
        'first_name' => post('first_name'),
        'last_name'  => post('last_name'),
        'email'      => post('email'),
    ];

    $firstName = post('first_name');
    $lastName  = post('last_name');
    $email     = post('email');
    $password  = post('password');

    // Validation
    if ($firstName === '') $errors['first_name'] = __('field_required');
    if ($lastName  === '') $errors['last_name']  = __('field_required');

    if ($email === '') {
        $errors['email'] = __('field_required');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = __('invalid_email');
    }

    if ($password === '') {
        $errors['password'] = __('field_required');
    } elseif (strlen($password) < 8) {
        $errors['password'] = __('password_min');
    }

    // Check for duplicate email
    if (empty($errors)) {
        $pdo  = getDB();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $errors['email'] = __('register_email_taken');
        }
    }

    // Insert user
    if (empty($errors)) {
        $pdo  = getDB();
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        $stmt = $pdo->prepare('
            INSERT INTO users (first_name, last_name, email, password)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute([$firstName, $lastName, $email, $hash]);

        setFlash('success', __('register_success'));
        header('Location: /login.php');
        exit;
    }
}

// ── View ──────────────────────────────────────────────────────
$pageTitle = __('register');
$bodyClass = 'auth-page-body';
require_once __DIR__ . '/includes/partials/head.php';
?>

<main class="auth-page">

    <!-- ── Form panel ── -->
    <div class="auth-panel auth-panel--form">
        <div class="auth-form-wrap">

            <!-- Brand mark -->
            <div class="auth-brand">
                <div class="auth-brand__icon" aria-hidden="true">CN</div>
                <span class="auth-brand__name"><?= e(__('app_name')) ?></span>

                <!-- Controls: lang + theme (no nav here) -->
                <div style="margin-left:auto; display:flex; gap:.5rem; align-items:center;">
                    <?php
                    $lang    = currentLang();
                    $altLang = $lang === 'sl' ? 'en' : 'sl';
                    $altLabel = $lang === 'sl' ? 'EN' : 'SL';
                    ?>
                    <a href="/lang_switch.php?lang=<?= e($altLang) ?>&amp;return=/register.php"
                       class="icon-btn lang-btn" aria-label="Switch language">
                        <?= $altLabel ?>
                    </a>
                    <button id="theme-toggle" class="icon-btn" aria-label="Toggle dark mode" title="Toggle dark mode">
                        <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none" stroke="currentColor">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Heading -->
            <h1 class="auth-title"><?= e(__('register_title')) ?></h1>
            <p class="auth-subtitle"><?= e(__('register_subtitle')) ?></p>

            <!-- Flash -->
            <?php renderFlash(); ?>

            <!-- Registration form -->
            <form method="POST" action="/register.php" data-validate novalidate>

                <div class="form-row">
                    <!-- First name -->
                    <div class="form-group">
                        <label class="form-label" for="first_name">
                            <?= e(__('first_name')) ?><span class="required" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            class="form-input <?= isset($errors['first_name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['first_name'] ?? '') ?>"
                            required
                            autocomplete="given-name"
                            data-error-required="<?= e(__('field_required')) ?>"
                        >
                        <?php if (isset($errors['first_name'])): ?>
                            <div class="form-error"><?= e($errors['first_name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <!-- Last name -->
                    <div class="form-group">
                        <label class="form-label" for="last_name">
                            <?= e(__('last_name')) ?><span class="required" aria-hidden="true">*</span>
                        </label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            class="form-input <?= isset($errors['last_name']) ? 'is-invalid' : '' ?>"
                            value="<?= e($old['last_name'] ?? '') ?>"
                            required
                            autocomplete="family-name"
                            data-error-required="<?= e(__('field_required')) ?>"
                        >
                        <?php if (isset($errors['last_name'])): ?>
                            <div class="form-error"><?= e($errors['last_name']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">
                        <?= e(__('email')) ?><span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e($old['email'] ?? '') ?>"
                        required
                        autocomplete="email"
                        data-error-required="<?= e(__('field_required')) ?>"
                        data-error-email="<?= e(__('invalid_email')) ?>"
                    >
                    <?php if (isset($errors['email'])): ?>
                        <div class="form-error"><?= e($errors['email']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label" for="password">
                        <?= e(__('password')) ?><span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        required
                        autocomplete="new-password"
                        data-min-length="8"
                        data-error-required="<?= e(__('field_required')) ?>"
                        data-error-length="<?= e(__('password_min')) ?>"
                    >
                    <div class="form-hint"><?= e(__('password_min')) ?></div>
                    <?php if (isset($errors['password'])): ?>
                        <div class="form-error"><?= e($errors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary btn--full">
                        <?= e(__('register_btn')) ?>
                    </button>
                </div>

            </form>

            <p class="auth-switch">
                <?= e(__('register_have_account')) ?>
                <a href="/login.php"><?= e(__('login')) ?></a>
            </p>

        </div><!-- /.auth-form-wrap -->
    </div><!-- /.auth-panel--form -->

    <!-- ── Hero panel ── -->
    <div class="auth-panel auth-panel--hero" aria-hidden="true">
        <div class="auth-hero__content">
            <p class="auth-hero__label">Cenitve nepremičnin · Real Estate</p>
            <h2 class="auth-hero__title">Profesionalno upravljanje cenitev</h2>
            <p class="auth-hero__text">
                Sistem za celovito upravljanje cenitev nepremičnin v skladu s strokovnimi standardi.
            </p>
            <ul class="auth-hero__features">
                <li>Dodajanje in urejanje cenitev</li>
                <li>Sledenje datumov ogledov</li>
                <li>Nameni in podlage vrednosti</li>
                <li>Varno shranjevanje podatkov</li>
            </ul>
        </div>
    </div>

</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
