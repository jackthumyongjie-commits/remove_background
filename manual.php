<?php
/**
 * ClearCut — User Manual (English / Chinese)
 */
declare(strict_types=1);
require_once __DIR__ . '/config.php';
$activeNav = 'manual';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ClearCut user manual — how to remove image backgrounds with Pixelcut AI.">
    <title>User Manual — <?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=Noto+Sans+SC:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;9..144,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/manual.css">
</head>
<body data-page="manual">
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main id="main" class="site-main manual-main">
        <div class="container manual-layout">
            <aside class="manual-toc" data-i18n-aria-label="manual_toc_label" aria-label="Manual sections">
                <p class="toc-label" data-i18n="manual_toc_label">On this page</p>
                <nav>
                    <ol>
                        <li><a href="#overview" data-i18n="toc_overview">Overview</a></li>
                        <li><a href="#how-to-use" data-i18n="toc_howto">How to Use</a></li>
                        <li><a href="#interface" data-i18n="toc_interface">Interface Explanation</a></li>
                        <li><a href="#formats" data-i18n="toc_formats">Supported Formats</a></li>
                        <li><a href="#tips" data-i18n="toc_tips">Tips</a></li>
                        <li><a href="#faq" data-i18n="toc_faq">FAQ</a></li>
                    </ol>
                </nav>
            </aside>

            <article class="manual-content">
                <header class="manual-header">
                    <p class="hero-eyebrow" data-i18n="manual_eyebrow">Documentation</p>
                    <h1 data-i18n="manual_title">User Manual</h1>
                    <p class="hero-lead" data-i18n="manual_lead">Learn how to use ClearCut to remove image backgrounds with Pixelcut AI.</p>
                </header>

                <section id="overview" class="manual-section">
                    <h2 data-i18n="overview_title">Overview</h2>
                    <p data-i18n="overview_p1">
                        ClearCut is an AI-powered image background removal web application. You upload an image, the PHP backend securely sends it to the Pixelcut Background Removal API, and you receive a transparent PNG that you can preview and download.
                    </p>
                    <p>
                        <a href="https://www.pixelcut.ai/api/background-remover" rel="noopener noreferrer" target="_blank" data-i18n="pixelcut_link_label">Pixelcut Background Removal API</a>
                    </p>
                    <p data-i18n="overview_p2">
                        Your Pixelcut API key stays on the server. It is never exposed in HTML, CSS, or JavaScript.
                    </p>
                </section>

                <section id="how-to-use" class="manual-section">
                    <h2 data-i18n="howto_title">How to Use</h2>
                    <ol class="steps-list">
                        <li data-i18n="howto_1">Open ClearCut in your browser.</li>
                        <li data-i18n="howto_2">Select an image by dragging it into the upload area, clicking the area, or using Choose Image.</li>
                        <li data-i18n="howto_3">Preview the selected image, including file name and size.</li>
                        <li data-i18n="howto_4">Click Remove Background.</li>
                        <li data-i18n="howto_5">Wait while the image is uploaded and sent to Pixelcut.</li>
                        <li data-i18n="howto_6">Wait for AI background removal to finish.</li>
                        <li data-i18n="howto_7">Preview the original image next to the transparent result.</li>
                        <li data-i18n="howto_8">Download the transparent PNG as no-bg.png.</li>
                    </ol>
                </section>

                <section id="interface" class="manual-section">
                    <h2 data-i18n="interface_title">Interface Explanation</h2>
                    <dl class="interface-list">
                        <div>
                            <dt data-i18n="if_upload_dt">Upload area</dt>
                            <dd data-i18n="if_upload_dd">Large drop zone for selecting an image by drag-and-drop or click.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_preview_dt">Image preview</dt>
                            <dd data-i18n="if_preview_dd">Shows the selected image, file name, and file size before processing.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_remove_dt">Remove Background button</dt>
                            <dd data-i18n="if_remove_dd">Starts processing. Enabled only when a valid image is selected.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_status_dt">Processing status</dt>
                            <dd data-i18n="if_status_dd">Shows honest status stages such as uploading, sending to Pixelcut, and preparing the result.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_original_dt">Original image</dt>
                            <dd data-i18n="if_original_dd">Displays the image you uploaded for comparison.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_result_dt">Result image</dt>
                            <dd data-i18n="if_result_dd">Shows the background-removed PNG on a checkerboard so transparency is visible.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_download_dt">Download button</dt>
                            <dd data-i18n="if_download_dd">Downloads the result as no-bg.png.</dd>
                        </div>
                        <div>
                            <dt data-i18n="if_another_dt">Upload Another button</dt>
                            <dd data-i18n="if_another_dd">Resets the page so you can process a new image.</dd>
                        </div>
                    </dl>
                </section>

                <section id="formats" class="manual-section">
                    <h2 data-i18n="formats_title">Supported Formats</h2>
                    <ul>
                        <li>JPG / JPEG</li>
                        <li>PNG</li>
                        <li>WEBP</li>
                        <li>GIF</li>
                    </ul>
                    <p data-i18n="formats_max">Maximum file size: <strong>8 MB</strong>.</p>
                </section>

                <section id="tips" class="manual-section">
                    <h2 data-i18n="tips_title">Tips</h2>
                    <ul>
                        <li data-i18n="tip_1">Use a clear, well-lit image.</li>
                        <li data-i18n="tip_2">Keep the main subject visible and reasonably centered.</li>
                        <li data-i18n="tip_3">Avoid extremely blurry images.</li>
                        <li data-i18n="tip_4">Images with clear subject/background separation generally produce better results.</li>
                    </ul>
                </section>

                <section id="faq" class="manual-section">
                    <h2 data-i18n="faq_title">FAQ</h2>
                    <div class="faq-list">
                        <details>
                            <summary data-i18n="faq_q1">Which image formats are supported?</summary>
                            <p data-i18n="faq_a1">JPG, JPEG, PNG, WEBP, and GIF.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q2">What is the maximum file size?</summary>
                            <p data-i18n="faq_a2">8 MB per image.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q3">Why does processing take time?</summary>
                            <p data-i18n="faq_a3">The image is uploaded to your server and then processed by the remote Pixelcut API. Network speed and API load affect duration.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q4">Why does the first request take longer?</summary>
                            <p data-i18n="faq_a4">The first request may include connection setup and cold-start latency on the API side.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q5">What happens if Pixelcut API fails?</summary>
                            <p data-i18n="faq_a5">ClearCut shows a friendly error message. Temporary files are cleaned up. You can try again with the same or another image.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q6">Why is the result transparent?</summary>
                            <p data-i18n="faq_a6">Pixelcut returns a PNG with an alpha channel so the background is removed and the subject keeps clean edges.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q7">How do I download the result?</summary>
                            <p data-i18n="faq_a7">Click Download PNG. The file is saved as no-bg.png.</p>
                        </details>
                        <details>
                            <summary data-i18n="faq_q8">Is my Pixelcut API key visible to users?</summary>
                            <p data-i18n="faq_a8">No. The API key is stored only on the server in config.php or an environment variable. It is never sent to the browser.</p>
                        </details>
                    </div>
                </section>

                <p class="manual-back">
                    <a class="btn btn-primary" href="index.php" data-i18n="back_to_app">Back to ClearCut</a>
                </p>
            </article>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="assets/js/i18n.js"></script>
    <script src="assets/js/manual.js" defer></script>
</body>
</html>
