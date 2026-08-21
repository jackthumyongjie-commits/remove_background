<?php
/**
 * ClearCut — Processing history page
 */
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/history.php';

// Ensure visitor cookie exists before rendering
history_visitor_id();
$activeNav = 'history';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ClearCut history — view your previously removed background images.">
    <title>History — <?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Noto+Sans+SC:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/history.css">
</head>
<body data-page="history">
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main" class="site-main">
        <div class="container">
            <section class="hero history-hero" aria-labelledby="history-title">
                <p class="hero-eyebrow" data-i18n="history_eyebrow">Your library</p>
                <h1 id="history-title" data-i18n="history_title">History</h1>
                <p class="hero-lead" data-i18n="history_lead">Browse background-removed images from this browser. Items are kept for 7 days.</p>
            </section>

            <section class="panel history-toolbar" aria-label="History actions">
                <p id="history-count" class="history-count" data-i18n="history_loading">Loading history...</p>
                <div class="history-toolbar-actions">
                    <button type="button" id="refresh-history-btn" class="btn btn-secondary" data-i18n="history_refresh">Refresh</button>
                    <button type="button" id="clear-history-btn" class="btn btn-ghost" data-i18n="history_clear_all" disabled>Clear All</button>
                </div>
            </section>

            <div id="history-error" class="alert alert-error" role="alert" hidden></div>

            <section id="history-empty" class="panel history-empty" hidden>
                <p data-i18n="history_empty_title">No history yet</p>
                <p class="panel-subtitle" data-i18n="history_empty_text">Remove a background on the home page, and it will appear here.</p>
                <a class="btn btn-primary" href="index.php" data-i18n="history_go_home">Go to Home</a>
            </section>

            <section id="history-grid" class="history-grid" aria-live="polite"></section>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/i18n.js"></script>
    <script src="assets/js/history.js" defer></script>
</body>
</html>
