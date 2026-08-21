<?php
/**
 * ClearCut — Application Configuration
 *
 * Configure your Pixelcut API key here or via the PIXELCUT_API_KEY
 * environment variable. Never expose the API key in frontend code.
 */

declare(strict_types=1);

// ---------------------------------------------------------------------------
// Application
// ---------------------------------------------------------------------------
define('APP_NAME', 'ClearCut');
define('APP_VERSION', '1.0.0');

// ---------------------------------------------------------------------------
// Pixelcut API
// Prefer the environment variable when available (safer for shared hosting).
// Fallback: set the key below for simple student setups.
// ---------------------------------------------------------------------------
$envApiKey = getenv('PIXELCUT_API_KEY');
if ($envApiKey === false || $envApiKey === '') {
    // Replace with your own Pixelcut API key for local / shared hosting setups.
    $envApiKey = 'sk_82d477f86e904272a9f77a197eddf813';
}
define('PIXELCUT_API_KEY', $envApiKey);
define('PIXELCUT_API_URL', 'https://api.developer.pixelcut.ai/v1/remove-background');

/**
 * Optional public base URL for image_url mode (no trailing slash).
 * Example: https://your-domain.com/clearcut
 *
 * Leave empty to auto-detect. For XAMPP localhost, ClearCut uses multipart
 * file upload so Pixelcut does not need to fetch a public URL.
 */
define('APP_PUBLIC_URL', '');

// ---------------------------------------------------------------------------
// Directories (absolute paths)
// ---------------------------------------------------------------------------
define('ROOT_DIR', __DIR__);
define('UPLOAD_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'uploads');
define('OUTPUT_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'outputs');
define('DATA_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'data');
define('HISTORY_FILE', DATA_DIR . DIRECTORY_SEPARATOR . 'history.json');

// ---------------------------------------------------------------------------
// Upload limits and allowed types
// ---------------------------------------------------------------------------
define('MAX_FILE_SIZE', 8 * 1024 * 1024); // 8 MB

define('ALLOWED_MIME_TYPES', [
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif',
]);

define('ALLOWED_EXTENSIONS', [
    'jpg',
    'jpeg',
    'png',
    'webp',
    'gif',
]);

// ---------------------------------------------------------------------------
// Cleanup / history retention
// ---------------------------------------------------------------------------
define('FILE_MAX_AGE', 3600);              // temporary uploads: 1 hour
define('HISTORY_MAX_AGE', 7 * 24 * 3600);  // history results: 7 days
define('HISTORY_MAX_ITEMS', 50);           // per visitor
define('VISITOR_COOKIE', 'clearcut_vid');
define('VISITOR_COOKIE_DAYS', 30);

// ---------------------------------------------------------------------------
// Error reporting — hide details from end users
// ---------------------------------------------------------------------------
ini_set('display_errors', '0');
error_reporting(E_ALL);

// Ensure required directories exist
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}
if (!is_dir(OUTPUT_DIR)) {
    mkdir(OUTPUT_DIR, 0755, true);
}
if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0755, true);
}
