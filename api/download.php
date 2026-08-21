<?php
/**
 * ClearCut — Secure PNG download / inline preview endpoint
 *
 * Usage:
 *   api/download.php?id=RESULT_ID          → force download as no-bg.png
 *   api/download.php?id=RESULT_ID&inline=1 → display inline (for <img>)
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/lang.php';
require_once dirname(__DIR__) . '/includes/history.php';

cleanup_old_files(UPLOAD_DIR, FILE_MAX_AGE);
history_cleanup_outputs();

$id = isset($_GET['id']) ? (string) $_GET['id'] : '';
$inline = isset($_GET['inline']) && (string) $_GET['inline'] === '1';
$lang = resolve_lang();

if ($id === '' || !is_valid_result_id($id)) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo __('download_not_found', $lang);
    exit;
}

// Prevent directory traversal — only basename, only inside OUTPUT_DIR
$filename = $id . '.png';
$path = OUTPUT_DIR . DIRECTORY_SEPARATOR . $filename;
$realOutput = realpath(OUTPUT_DIR);
$realFile = realpath($path);

if ($realOutput === false || $realFile === false || !str_starts_with($realFile, $realOutput)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo __('download_not_found', $lang);
    exit;
}

if (!is_file($realFile)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo __('download_not_found', $lang);
    exit;
}

// Confirm PNG magic bytes
$handle = fopen($realFile, 'rb');
if ($handle === false) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo __('download_not_found', $lang);
    exit;
}
$magic = fread($handle, 8);
fclose($handle);

if ($magic !== "\x89PNG\r\n\x1a\n") {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo __('download_not_found', $lang);
    exit;
}

clearstatcache(true, $realFile);
$fileSize = filesize($realFile);

header('Content-Type: image/png');
header('X-Content-Type-Options: nosniff');
header('Content-Length: ' . (string) $fileSize);

if ($inline) {
    header('Content-Disposition: inline; filename="no-bg.png"');
    header('Cache-Control: private, max-age=300');
} else {
    header('Content-Disposition: attachment; filename="no-bg.png"');
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
}

readfile($realFile);
exit;
