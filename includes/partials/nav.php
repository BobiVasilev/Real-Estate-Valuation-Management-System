<?php
/**
 * Partial: Main navigation bar
 * Requires auth.php and functions.php to be loaded before including.
 */
$lang    = currentLang();
$altLang = $lang === 'sl' ? 'en' : 'sl';
$altLabel = $lang === 'sl' ? 'EN' : 'SL';

// Detect current page for active link highlight
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="nav" role="navigation" aria-label="Main navigation">
    <div class="container">
        <div class="nav__inner">

            <!-- Brand -->
            <a href="/dashboard.php" class="nav__brand" aria-label="<?= e(__('app_name')) ?>">
                <div class="nav__brand-icon" aria-hidden="true">CN</div>
                <span class="nav__brand-name"><?= e(__('app_name')) ?></span>
            </a>

            <!-- Page links -->
            <div class="nav__links" role="list">
                <a href="/dashboard.php"
                   class="nav__link <?= $currentPage === 'dashboard.php' ? 'nav__link--active' : '' ?>"
                   role="listitem">
                    <?= e(__('nav_dashboard')) ?>
                </a>
                <a href="/valuation_add.php"
                   class="nav__link nav__link--cta <?= $currentPage === 'valuation_add.php' ? 'nav__link--active' : '' ?>"
                   role="listitem">
                    + <?= e(__('nav_add_valuation')) ?>
                </a>
                <a href="/profile.php"
                   class="nav__link <?= $currentPage === 'profile.php' ? 'nav__link--active' : '' ?>"
                   role="listitem">
                    <?= e(__('nav_profile')) ?>
                </a>
            </div>

            <!-- Controls: lang, theme, logout -->
            <div class="nav__controls">

                <!-- Language switcher -->
                <a href="/lang_switch.php?lang=<?= e($altLang) ?>&amp;return=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                   class="icon-btn lang-btn"
                   aria-label="Switch language to <?= $altLabel ?>"
                   title="Switch to <?= $altLabel ?>">
                    <?= $altLabel ?>
                </a>

                <div class="nav__divider" aria-hidden="true"></div>

                <!-- Theme toggle -->
                <button id="theme-toggle"
                        class="icon-btn"
                        aria-label="Toggle dark mode"
                        title="Toggle dark mode">
                    <!-- Icon injected by app.js -->
                    <svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" fill="none" stroke="currentColor">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
                    </svg>
                </button>

                <div class="nav__divider" aria-hidden="true"></div>

                <!-- User info + logout -->
                <span class="nav__link text-muted" style="font-size:.8125rem; padding-inline:.5rem;">
                    <?= currentUserName() ?>
                </span>
                <a href="/logout.php" class="nav__link" style="font-size:.875rem;">
                    <?= e(__('nav_logout')) ?>
                </a>
            </div>

        </div><!-- /.nav__inner -->
    </div><!-- /.container -->
</nav>
