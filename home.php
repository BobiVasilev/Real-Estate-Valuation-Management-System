<?php
/**
 * Home — public landing page
 *
 * Shown to guests. Logged-in users are sent to dashboard.
 * index.php routes here instead of directly to login.
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Already logged in? Go straight to dashboard
if (!empty($_SESSION['user_id'])) {
    header('Location: /dashboard.php');
    exit;
}

$lang     = currentLang();
$altLang  = $lang === 'sl' ? 'en' : 'sl';
$altLabel = $lang === 'sl' ? 'EN' : 'SL';

$pageTitle = __('app_name');
$bodyClass = 'home-page';
require_once __DIR__ . '/includes/partials/head.php';
?>
<style>
/* ── Home-page-specific styles ─────────────────────────────── */

.home-nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    height: 64px;
    display: flex;
    align-items: center;
    padding: 0 2rem;
    background: rgba(255,255,255,.85);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(0,0,0,.07);
    transition: background var(--transition);
}

[data-theme="dark"] .home-nav {
    background: rgba(20,18,16,.85);
    border-bottom-color: rgba(255,255,255,.07);
}

.home-nav__brand {
    display: flex;
    align-items: center;
    gap: .625rem;
    text-decoration: none;
    flex: 1;
}

.home-nav__icon {
    width: 34px; height: 34px;
    background: var(--color-accent);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: .75rem; font-weight: 700;
    font-family: var(--font-body);
}

.home-nav__name {
    font-family: var(--font-display);
    font-size: 1.1rem;
    color: var(--color-text);
}

.home-nav__actions {
    display: flex;
    align-items: center;
    gap: .5rem;
}

/* ── Hero ───────────────────────────────────────────────────── */

.hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 7rem 1.5rem 5rem;
    position: relative;
    overflow: hidden;
}

.hero__bg {
    position: absolute;
    inset: 0;
    background:
        radial-gradient(ellipse 80% 60% at 50% 0%, rgba(139,111,71,.12) 0%, transparent 70%);
    pointer-events: none;
}

[data-theme="dark"] .hero__bg {
    background:
        radial-gradient(ellipse 80% 60% at 50% 0%, rgba(196,151,90,.10) 0%, transparent 70%);
}

/* Subtle grid pattern */
.hero__grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(var(--color-border) 1px, transparent 1px),
        linear-gradient(90deg, var(--color-border) 1px, transparent 1px);
    background-size: 48px 48px;
    opacity: .4;
    pointer-events: none;
    mask-image: radial-gradient(ellipse 80% 70% at 50% 0%, black 30%, transparent 100%);
}

.hero__content {
    position: relative;
    z-index: 1;
    max-width: 680px;
}

.hero__label {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    font-size: .75rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--color-accent);
    background: var(--color-accent-light);
    border: 1px solid rgba(139,111,71,.2);
    padding: .35rem .875rem;
    border-radius: 99px;
    margin-bottom: 1.5rem;
}

.hero__title {
    font-family: var(--font-display);
    font-size: clamp(2.5rem, 7vw, 4.5rem);
    line-height: 1.08;
    color: var(--color-text);
    margin-bottom: 1.25rem;
    letter-spacing: -.01em;
}

.hero__title span { color: var(--color-accent); }

.hero__subtitle {
    font-size: clamp(1rem, 2.5vw, 1.2rem);
    color: var(--color-text-muted);
    line-height: 1.7;
    max-width: 520px;
    margin: 0 auto 2.5rem;
}

.hero__cta {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 1.5rem;
}

.btn--hero {
    padding: .875rem 2rem;
    font-size: 1rem;
    border-radius: var(--radius-md);
    box-shadow: 0 4px 20px rgba(139,111,71,.35);
}

.btn--hero:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(139,111,71,.4);
}

.hero__already {
    font-size: .875rem;
    color: var(--color-text-muted);
}

.hero__already a { font-weight: 500; }

/* Floating cards decoration */
.hero__cards {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
}

.hero__card-float {
    position: absolute;
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-md);
    padding: .875rem 1.125rem;
    box-shadow: var(--shadow-md);
    font-size: .8125rem;
    white-space: nowrap;
    animation: float 6s ease-in-out infinite;
}

.hero__card-float--1 {
    top: 22%; left: 6%;
    animation-delay: 0s;
    transform: rotate(-4deg);
}

.hero__card-float--2 {
    top: 30%; right: 7%;
    animation-delay: -2s;
    transform: rotate(3deg);
}

.hero__card-float--3 {
    bottom: 22%; left: 10%;
    animation-delay: -4s;
    transform: rotate(2deg);
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(var(--rot, 0deg)); }
    50%       { transform: translateY(-10px) rotate(var(--rot, 0deg)); }
}

.float-label {
    font-size: .65rem;
    font-weight: 600;
    letter-spacing: .6px;
    text-transform: uppercase;
    color: var(--color-text-muted);
    margin-bottom: .3rem;
}

.float-value {
    font-weight: 600;
    color: var(--color-text);
}

.float-badge {
    display: inline-block;
    padding: .1rem .5rem;
    background: var(--color-accent-light);
    color: var(--color-accent);
    border-radius: 99px;
    font-size: .7rem;
    font-weight: 600;
}

@media (max-width: 768px) {
    .hero__card-float { display: none; }
}

/* ── Stats bar ───────────────────────────────────────────────── */

.stats-bar {
    background: var(--color-surface);
    border-top: 1px solid var(--color-border);
    border-bottom: 1px solid var(--color-border);
    padding: 2rem 1.5rem;
}

.stats-bar__inner {
    max-width: 900px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1rem;
    text-align: center;
}

.stats-bar__number {
    font-family: var(--font-display);
    font-size: 2.5rem;
    color: var(--color-accent);
    line-height: 1;
    margin-bottom: .375rem;
}

.stats-bar__label {
    font-size: .875rem;
    color: var(--color-text-muted);
}

/* ── Features grid ────────────────────────────────────────────── */

.features {
    padding: 5rem 1.5rem;
    background: var(--color-bg);
}

.features__inner {
    max-width: 1000px;
    margin: 0 auto;
}

.features__header {
    text-align: center;
    margin-bottom: 3rem;
}

.features__grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
}

.feature-card {
    background: var(--color-surface);
    border: 1px solid var(--color-border);
    border-radius: var(--radius-md);
    padding: 1.75rem 1.5rem;
    transition: border-color var(--transition), box-shadow var(--transition), transform var(--transition);
}

.feature-card:hover {
    border-color: var(--color-accent);
    box-shadow: var(--shadow-md);
    transform: translateY(-3px);
}

.feature-card__icon {
    width: 44px; height: 44px;
    background: var(--color-accent-light);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    color: var(--color-accent);
    margin-bottom: 1rem;
}

.feature-card__icon svg { width: 22px; height: 22px; stroke: currentColor; fill: none; }

.feature-card__title {
    font-size: 1rem;
    font-weight: 600;
    color: var(--color-text);
    margin-bottom: .5rem;
    font-family: var(--font-body);
}

.feature-card__text {
    font-size: .875rem;
    color: var(--color-text-muted);
    line-height: 1.6;
}

/* ── CTA bottom ──────────────────────────────────────────────── */

.home-cta-bottom {
    padding: 5rem 1.5rem;
    text-align: center;
    background: var(--color-accent);
    position: relative;
    overflow: hidden;
}

.home-cta-bottom::before {
    content: '';
    position: absolute; inset: 0;
    background: repeating-linear-gradient(
        -45deg,
        transparent, transparent 40px,
        rgba(255,255,255,.04) 40px, rgba(255,255,255,.04) 41px
    );
}

.home-cta-bottom__content { position: relative; z-index: 1; }

.home-cta-bottom h2 {
    font-family: var(--font-display);
    font-size: clamp(1.75rem, 4vw, 2.75rem);
    color: #fff;
    margin-bottom: 1rem;
}

.home-cta-bottom p {
    color: rgba(255,255,255,.8);
    font-size: 1.0625rem;
    margin-bottom: 2rem;
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
}

.btn--white {
    background: #fff;
    color: var(--color-accent);
    border-color: #fff;
    font-weight: 600;
}

.btn--white:hover {
    background: rgba(255,255,255,.92);
    color: var(--color-accent-dark);
    border-color: transparent;
}

/* ── Home footer ──────────────────────────────────────────────── */

.home-footer {
    background: var(--color-surface);
    border-top: 1px solid var(--color-border);
    padding: 1.5rem;
    text-align: center;
    font-size: .8125rem;
    color: var(--color-text-muted);
}

@media (max-width: 600px) {
    .stats-bar__inner { grid-template-columns: 1fr; }
    .hero { padding-top: 8rem; }
}
</style>

<!-- ── Navbar ── -->
<header class="home-nav" role="banner">
    <a href="/home.php" class="home-nav__brand">
        <div class="home-nav__icon" aria-hidden="true">CN</div>
        <span class="home-nav__name"><?= e(__('app_name')) ?></span>
    </a>
    <nav class="home-nav__actions" aria-label="Main actions">
        <!-- Lang switcher -->
        <a href="/lang_switch.php?lang=<?= e($altLang) ?>&amp;return=/home.php"
           class="icon-btn lang-btn" aria-label="Switch language"><?= $altLabel ?></a>
        <!-- Theme toggle -->
        <button id="theme-toggle" class="icon-btn" aria-label="Toggle dark mode" title="Toggle dark mode">
            <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none" stroke="currentColor">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
            </svg>
        </button>
        <div style="width:1px;height:20px;background:var(--color-border);"></div>
        <a href="/login.php"    class="btn btn--secondary btn--sm"><?= e(__('home_cta_login')) ?></a>
        <a href="/register.php" class="btn btn--primary  btn--sm"><?= e(__('home_cta_register')) ?></a>
    </nav>
</header>

<main>

<!-- ── Hero ── -->
<section class="hero" aria-labelledby="hero-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="hero__grid" aria-hidden="true"></div>

    <!-- Floating decoration cards -->
    <div class="hero__cards" aria-hidden="true">
        <div class="hero__card-float hero__card-float--1" style="--rot:-4deg;">
            <div class="float-label"><?= e(__('purpose')) ?></div>
            <div class="float-value"><span class="float-badge"><?= e(__('purpose_sodni_postopek')) ?></span></div>
        </div>
        <div class="hero__card-float hero__card-float--2" style="--rot:3deg;">
            <div class="float-label"><?= e(__('first_viewing')) ?></div>
            <div class="float-value">14. 06. 2025, 10:00</div>
        </div>
        <div class="hero__card-float hero__card-float--3" style="--rot:2deg;">
            <div class="float-label"><?= e(__('value_basis')) ?></div>
            <div class="float-value"><span class="float-badge"><?= e(__('basis_trzna_vrednost')) ?></span></div>
        </div>
    </div>

    <div class="hero__content">
        <div class="hero__label">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <?= e(__('home_hero_label')) ?>
        </div>
        <h1 class="hero__title" id="hero-title">
            <?= e(__('home_hero_title')) ?>
        </h1>
        <p class="hero__subtitle"><?= e(__('home_hero_subtitle')) ?></p>

        <div class="hero__cta">
            <a href="/register.php" class="btn btn--primary btn--hero">
                <?= e(__('home_cta_join')) ?>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
        <p class="hero__already">
            <?= e(__('home_already')) ?>
            <a href="/login.php"><?= e(__('home_cta_login')) ?></a>
        </p>
    </div>
</section>

<!-- ── Stats bar ── -->
<div class="stats-bar">
    <div class="stats-bar__inner">
        <div>
            <div class="stats-bar__number">500+</div>
            <div class="stats-bar__label"><?= e(__('home_stats_users')) ?></div>
        </div>
        <div>
            <div class="stats-bar__number">12 000+</div>
            <div class="stats-bar__label"><?= e(__('home_stats_vals')) ?></div>
        </div>
        <div>
            <div class="stats-bar__number">99.9%</div>
            <div class="stats-bar__label"><?= e(__('home_stats_uptime')) ?></div>
        </div>
    </div>
</div>

<!-- ── Features ── -->
<section class="features" aria-labelledby="features-title">
    <div class="features__inner">
        <div class="features__header">
            <h2 id="features-title"><?= e(__('home_hero_title')) ?></h2>
            <p style="color:var(--color-text-muted); margin-top:.5rem;"><?= e(__('home_hero_subtitle')) ?></p>
        </div>
        <div class="features__grid">

            <div class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                </div>
                <div class="feature-card__title"><?= e(__('home_feature1_title')) ?></div>
                <p class="feature-card__text"><?= e(__('home_feature1_text')) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <div class="feature-card__title"><?= e(__('home_feature2_title')) ?></div>
                <p class="feature-card__text"><?= e(__('home_feature2_text')) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                </div>
                <div class="feature-card__title"><?= e(__('home_feature3_title')) ?></div>
                <p class="feature-card__text"><?= e(__('home_feature3_text')) ?></p>
            </div>

            <div class="feature-card">
                <div class="feature-card__icon">
                    <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <div class="feature-card__title"><?= e(__('home_feature4_title')) ?></div>
                <p class="feature-card__text"><?= e(__('home_feature4_text')) ?></p>
            </div>

        </div>
    </div>
</section>

<!-- ── Bottom CTA ── -->
<section class="home-cta-bottom" aria-labelledby="cta-title">
    <div class="home-cta-bottom__content">
        <h2 id="cta-title"><?= e(__('home_cta_join')) ?></h2>
        <p><?= e(__('home_hero_subtitle')) ?></p>
        <a href="/register.php" class="btn btn--white btn--hero">
            <?= e(__('home_cta_join')) ?>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
    </div>
</section>

</main>

<footer class="home-footer">
    <p>&copy; <?= date('Y') ?> <?= e(__('app_name')) ?>. <?= e(__('app_tagline')) ?>.</p>
</footer>

<script src="/assets/js/app.js"></script>
</body>
</html>
