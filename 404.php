<?php
/**
 * 404 — Page Not Found
 *
 * Configure your web server to serve this file on 404s:
 *
 * Apache (.htaccess):
 *   ErrorDocument 404 /404.php
 *
 * Nginx:
 *   error_page 404 /404.php;
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

http_response_code(404);

$pageTitle = __('404_title');
require_once __DIR__ . '/includes/partials/head.php';
?>

<?php if (!empty($_SESSION['user_id'])): ?>
    <?php require_once __DIR__ . '/includes/partials/nav.php'; ?>
<?php endif; ?>

<main style="min-height:80vh; display:flex; align-items:center; justify-content:center; padding:3rem 1rem;">
<div style="text-align:center; max-width:480px;">

    <!-- Large 404 -->
    <div style="font-family:var(--font-display); font-size:clamp(6rem,20vw,10rem); line-height:1; color:var(--color-border); user-select:none; margin-bottom:-.5rem;">
        404
    </div>

    <div style="width:48px; height:48px; background:var(--color-accent-light); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem;">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="var(--color-accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
    </div>

    <h1 style="font-size:1.5rem; margin-bottom:.625rem;"><?= e(__('404_heading')) ?></h1>
    <p style="color:var(--color-text-muted); margin-bottom:2rem; line-height:1.7;">
        <?= e(__('404_text')) ?>
    </p>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <a href="/dashboard.php" class="btn btn--primary"><?= e(__('404_cta')) ?></a>
    <?php else: ?>
        <a href="/login.php" class="btn btn--primary"><?= e(__('login')) ?></a>
    <?php endif; ?>

</div>
</main>

<?php require_once __DIR__ . '/includes/partials/footer.php'; ?>
