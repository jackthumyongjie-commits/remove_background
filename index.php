<?php
/**
 * ClearCut — Main application page
 */
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/history.php';
history_visitor_id();
$activeNav = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ClearCut — AI-powered image background removal using Pixelcut.">
    <title><?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?> — AI Background Remover</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Noto+Sans+SC:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body data-page="home">
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main" class="site-main">
        <div class="container">
            <section class="hero" aria-labelledby="hero-title">
                <p class="hero-eyebrow" data-i18n="hero_eyebrow">AI Background Removal</p>
                <h1 id="hero-title"><?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?></h1>
                <p class="hero-lead" data-i18n="hero_lead">Upload an image, remove the background with Pixelcut AI, and download a transparent PNG.</p>
            </section>

            <section id="upload-section" class="panel" aria-labelledby="upload-heading">
                <h2 id="upload-heading" class="panel-title" data-i18n="upload_heading">Upload Image</h2>
                <p class="panel-subtitle" data-i18n="upload_subtitle">JPG, JPEG, PNG, WEBP, or GIF — up to 8 MB</p>

                <div
                    id="drop-zone"
                    class="drop-zone"
                    role="button"
                    tabindex="0"
                    aria-controls="file-input"
                    aria-describedby="drop-hint"
                >
                    <input
                        type="file"
                        id="file-input"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                        hidden
                    >
                    <div class="drop-zone-inner">
                        <span class="drop-icon" aria-hidden="true">
                            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="6" y="10" width="36" height="28" rx="4" stroke="currentColor" stroke-width="2"/>
                                <circle cx="17" cy="20" r="3" stroke="currentColor" stroke-width="2"/>
                                <path d="M6 32L16 24L24 30L32 22L42 32" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <p class="drop-title" data-i18n="drop_title">Drag &amp; drop an image here</p>
                        <p id="drop-hint" class="drop-hint" data-i18n="drop_hint">or click to browse your files</p>
                        <button type="button" id="choose-btn" class="btn btn-secondary" data-i18n="choose_image">Choose Image</button>
                    </div>
                </div>

                <div id="error-box" class="alert alert-error" role="alert" hidden></div>
            </section>

            <section id="preview-section" class="panel" hidden aria-labelledby="preview-heading">
                <h2 id="preview-heading" class="panel-title" data-i18n="preview_heading">Image Preview</h2>

                <div class="preview-card">
                    <div class="preview-media">
                        <img id="preview-image" src="" alt="Selected image preview" data-i18n-alt="preview_alt">
                    </div>
                    <div class="preview-meta">
                        <dl class="meta-list">
                            <div>
                                <dt data-i18n="file_name">File name</dt>
                                <dd id="preview-name">—</dd>
                            </div>
                            <div>
                                <dt data-i18n="file_size">File size</dt>
                                <dd id="preview-size">—</dd>
                            </div>
                        </dl>
                        <div class="preview-actions">
                            <button type="button" id="clear-btn" class="btn btn-ghost" data-i18n="clear">Clear</button>
                            <button type="button" id="process-btn" class="btn btn-primary" disabled data-i18n="remove_bg">Remove Background</button>
                        </div>
                    </div>
                </div>
            </section>

            <section id="processing-section" class="panel processing-panel" hidden aria-labelledby="processing-heading" aria-live="polite" aria-busy="true">
                <h2 id="processing-heading" class="panel-title" data-i18n="processing_heading">Processing</h2>
                <div class="processing-body">
                    <div class="spinner" aria-hidden="true"></div>
                    <p id="status-message" class="status-message" data-i18n="status_upload">Uploading image...</p>
                    <ul class="status-steps" aria-hidden="true">
                        <li data-step="upload">Uploading image...</li>
                        <li data-step="send">Sending image to Pixelcut...</li>
                        <li data-step="remove">Removing background...</li>
                        <li data-step="prepare">Preparing result...</li>
                        <li data-step="done">Complete</li>
                    </ul>
                </div>
            </section>

            <section id="result-section" class="panel" hidden aria-labelledby="result-heading">
                <h2 id="result-heading" class="panel-title" data-i18n="result_heading">Result</h2>
                <p class="panel-subtitle" data-i18n="result_subtitle">Compare the original with the transparent PNG</p>

                <div class="result-grid">
                    <figure class="result-figure">
                        <figcaption data-i18n="original_image">Original Image</figcaption>
                        <div class="result-frame">
                            <img id="original-image" src="" alt="Original uploaded image">
                        </div>
                    </figure>
                    <figure class="result-figure">
                        <figcaption data-i18n="bg_removed">Background Removed</figcaption>
                        <div class="result-frame checkerboard">
                            <img id="result-image" src="" alt="Image with background removed" data-i18n-alt="result_alt">
                        </div>
                    </figure>
                </div>

                <div class="result-actions">
                    <button type="button" id="another-btn" class="btn btn-secondary" data-i18n="upload_another">Upload Another</button>
                    <a id="history-link-btn" class="btn btn-secondary" href="history.php" data-i18n="nav_history">History</a>
                    <a id="download-btn" class="btn btn-primary" href="#" download="no-bg.png" data-i18n="download_png">Download PNG</a>
                </div>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/i18n.js"></script>
    <script src="assets/js/app.js" defer></script>
</body>
</html>
