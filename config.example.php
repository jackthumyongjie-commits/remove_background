<?php
/**
 * ClearCut — Example configuration
 *
 * Copy this file to config.php (or use the included config.php) and replace
 * YOUR_API_KEY_HERE with your Pixelcut API key.
 *
 * Never commit a real API key to GitHub.
 */

declare(strict_types=1);

define('APP_NAME', 'ClearCut');
define('APP_VERSION', '1.0.0');

// Prefer: export PIXELCUT_API_KEY=sk_your_key
// Fallback for simple student hosting:
define('PIXELCUT_API_KEY', getenv('PIXELCUT_API_KEY') ?: 'YOUR_API_KEY_HERE');

define('PIXELCUT_API_URL', 'https://api.developer.pixelcut.ai/v1/remove-background');

// Optional public URL (no trailing slash), e.g. https://example.com/clearcut
define('APP_PUBLIC_URL', '');

define('ROOT_DIR', __DIR__);
define('UPLOAD_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'uploads');
define('OUTPUT_DIR', ROOT_DIR . DIRECTORY_SEPARATOR . 'outputs');

define('MAX_FILE_SIZE', 8 * 1024 * 1024);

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

define('FILE_MAX_AGE', 3600);
