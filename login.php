<?php
/**
 * Login page
 *
 * GET  → show form
 * POST → validate credentials → start session → redirect to dashboard
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

requireGuest(); // redirect if already logged in

$errors = [];
$oldEmail = '';

// ── POST: process login ───────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = post('email');
    $password = post('password');
    $oldEmail = $email;

    // Basic presence checks
    if ($email === '')    $errors['email']    = __('field_required');
    if ($password === '') $errors['password'] = __('field_required');

    if (empty($errors)) {
        $pdo  = getDB();
        $stmt = $pdo->prepare('
            SELECT id, first_name, last_name, email, password
            FROM   users
            WHERE  email = ?
            LIMIT  1
        ');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Successful login
            loginUser(
                (int) $user['id'],
                $user['first_name'],
                $user['last_name'],
                $user['email']
            );

            setFlash('success', __('login_success'));
            header('Location: /dashboard.php');
            exit;
        } else {
            // Deliberately vague — don't reveal which field is wrong
            $errors['general'] = __('login_invalid');
        }
    }
}

// ── View ──────────────────────────────────────────────────────
$pageTitle = __('login');
require_once __DIR__ . '/includes/partials/head.php';
?>

<main class="auth-page">

    <!-- ── Form panel ── -->
    <div class="auth-panel auth-panel--form">
        <div class="auth-form-wrap">

            <!-- Brand mark + controls -->
            <div class="auth-brand">
                <div class="auth-brand__icon" aria-hidden="true">CN</div>
                <span class="auth-brand__name"><?= e(__('app_name')) ?></span>

                <div style="margin-left:auto; display:flex; gap:.5rem; align-items:center;">
                    <?php
                    $lang    = currentLang();
                    $altLang = $lang === 'sl' ? 'en' : 'sl';
                    $altLabel = $lang === 'sl' ? 'EN' : 'SL';
                    ?>
                    <a href="/lang_switch.php?lang=<?= e($altLang) ?>&amp;return=/login.php"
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
            <h1 class="auth-title"><?= e(__('login_title')) ?></h1>
            <p class="auth-subtitle"><?= e(__('login_subtitle')) ?></p>

            <!-- Flash (e.g. "Registration successful") -->
            <?php renderFlash(); ?>

            <!-- General auth error -->
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert--error" role="alert">
                    <?= e($errors['general']) ?>
                </div>
            <?php endif; ?>

            <!-- Login form -->
            <form method="POST" action="/login.php" data-validate novalidate>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">
                        <?= e(__('login_email')) ?>
                        <span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                        value="<?= e($oldEmail) ?>"
                        required
                        autocomplete="email"
                        autofocus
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
                        <?= e(__('login_password')) ?>
                        <span class="required" aria-hidden="true">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        required
                        autocomplete="current-password"
                        data-error-required="<?= e(__('field_required')) ?>"
                    >
                    <?php if (isset($errors['password'])): ?>
                        <div class="form-error"><?= e($errors['password']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn--primary btn--full">
                        <?= e(__('login_btn')) ?>
                    </button>
                </div>

            </form>

            <p class="auth-switch">
                <?= e(__('login_no_account')) ?>
                <a href="/register.php"><?= e(__('register')) ?></a>
            </p>

        </div><!-- /.auth-form-wrap -->
    </div><!-- /.auth-panel--form -->

    <!-- ── Hero panel ── -->
    <div class="auth-panel auth-panel--hero" aria-hidden="true">
        <div class="auth-hero__content">
            <p class="auth-hero__label">Cenitve nepremičnin · Real Estate</p>
            <h2 class="auth-hero__title">Vaše cenitve na enem mestu</h2>
            <p class="auth-hero__text">
                Upravljajte vse postopke ocenjevanja vrednosti nepremičnin pregledno in učinkovito.
            </p>
            <ul class="auth-hero__features">
                <li>Namen in podlaga vrednosti</li>
                <li>Premisa vrednosti po standardih</li>
                <li>Sledenje prvim ogledom</li>
                <li>Varni osebni podatki naročnikov</li>
            </ul>
        </div>
    </div>

</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
