<?php
/**
 * ClearCut — Shared site header (with EN/ZH switcher)
 *
 * Required before include:
 *   $activeNav = 'home' | 'manual' | 'history'
 */
declare(strict_types=1);

if (!isset($activeNav)) {
    $activeNav = 'home';
}
?>
<a class="skip-link" href="#main" data-i18n="skip_link">Skip to content</a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php" data-i18n-aria-label="brand_home_aria">
            <span class="brand-mark" aria-hidden="true"></span>
            <span class="brand-name"><?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?></span>
        </a>
        <div class="header-actions">
            <nav class="site-nav" data-i18n-aria-label="nav_primary" aria-label="Primary">
                <a class="nav-link<?php echo $activeNav === 'home' ? ' is-active' : ''; ?>" href="index.php" data-i18n="nav_home">Home</a>
                <a class="nav-link<?php echo $activeNav === 'history' ? ' is-active' : ''; ?>" href="history.php" data-i18n="nav_history">History</a>
                <a class="nav-link<?php echo $activeNav === 'manual' ? ' is-active' : ''; ?>" href="manual.php" data-i18n="nav_manual">User Manual</a>
            </nav>
            <div class="lang-switch" role="group" data-i18n-aria-label="lang_switch_aria" aria-label="Language">
                <button type="button" class="lang-btn" data-lang="en" aria-pressed="true">EN</button>
                <button type="button" class="lang-btn" data-lang="zh" aria-pressed="false">中文</button>
            </div>
        </div>
    </div>
</header>
