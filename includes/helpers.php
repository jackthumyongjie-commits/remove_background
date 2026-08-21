<?php
/**
 * ClearCut — Shared helper functions
 */

declare(strict_types=1);

/**
 * Send a JSON response and exit.
 */
function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Generate a secure random hex token.
 */
function random_token(int $bytes = 16): string
{
    return bin2hex(random_bytes($bytes));
}

/**
 * Map MIME type to a safe file extension.
 */
function extension_from_mime(string $mime): ?string
{
    $map = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    return $map[$mime] ?? null;
}

/**
 * Detect whether a host is local / not publicly reachable by Pixelcut.
 */
function is_local_host(string $host): bool
{
    $host = strtolower($host);

    if ($host === 'localhost' || $host === '127.0.0.1' || $host === '::1') {
        return true;
    }

    if (str_starts_with($host, '192.168.') || str_starts_with($host, '10.')) {
        return true;
    }

    // 172.16.0.0 – 172.31.255.255
    if (preg_match('/^172\.(1[6-9]|2\d|3[0-1])\./', $host) === 1) {
        return true;
    }

    return false;
}

/**
 * Build the public base URL for this application (no trailing slash).
 */
function app_base_url(): string
{
    if (APP_PUBLIC_URL !== '') {
        return rtrim(APP_PUBLIC_URL, '/');
    }

    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (string) $_SERVER['SERVER_PORT'] === '443');

    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Script is typically /clearcut/api/process.php → base is /clearcut
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    $dir = str_replace('\\', '/', dirname($script)); // /clearcut/api
    $basePath = rtrim(dirname($dir), '/'); // /clearcut

    if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
        $basePath = '';
    }

    return $scheme . '://' . $host . $basePath;
}

/**
 * Delete files older than FILE_MAX_AGE inside a directory.
 */
function cleanup_old_files(string $directory, int $maxAge = FILE_MAX_AGE): void
{
    if (!is_dir($directory)) {
        return;
    }

    $now = time();
    $entries = scandir($directory);

    if ($entries === false) {
        return;
    }

    foreach ($entries as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === '.htaccess' || $entry === 'index.html') {
            continue;
        }

        $path = $directory . DIRECTORY_SEPARATOR . $entry;

        if (!is_file($path)) {
            continue;
        }

        $mtime = filemtime($path);
        if ($mtime !== false && ($now - $mtime) > $maxAge) {
            @unlink($path);
        }
    }
}

/**
 * Safely delete a file if it exists.
 */
function safe_unlink(?string $path): void
{
    if ($path !== null && $path !== '' && is_file($path)) {
        @unlink($path);
    }
}

/**
 * Validate a result identifier (hex token only).
 */
function is_valid_result_id(string $id): bool
{
    return (bool) preg_match('/^[a-f0-9]{16,64}$/', $id);
}

/**
 * Download a remote image from an HTTPS URL and return binary content.
 * Only allows https and validates the response looks like a PNG.
 */
function download_remote_png(string $url): ?string
{
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return null;
    }

    $parts = parse_url($url);
    if ($parts === false || ($parts['scheme'] ?? '') !== 'https') {
        return null;
    }

    $host = strtolower($parts['host'] ?? '');
    // Only accept Pixelcut / known CDN hosts for result URLs
    $allowedHosts = [
        'assets.pixelcut.app',
        'cdn.pixelcut.app',
        'cdn3.pixelcut.app',
        'pixelcut.app',
    ];

    $hostAllowed = false;
    foreach ($allowedHosts as $allowed) {
        if ($host === $allowed || str_ends_with($host, '.' . $allowed)) {
            $hostAllowed = true;
            break;
        }
    }

    // Also allow any subdomain under pixelcut.app / pixelcut.ai
    if (!$hostAllowed && (str_ends_with($host, '.pixelcut.app') || str_ends_with($host, '.pixelcut.ai') || $host === 'pixelcut.ai')) {
        $hostAllowed = true;
    }

    if (!$hostAllowed) {
        return null;
    }

    $ch = curl_init($url);
    if ($ch === false) {
        return null;
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS      => 3,
        CURLOPT_TIMEOUT        => 60,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_PROTOCOLS      => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_USERAGENT      => 'ClearCut/' . APP_VERSION,
    ]);

    $body = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);

    if ($body === false || $httpCode < 200 || $httpCode >= 300) {
        return null;
    }

    // PNG magic bytes
    if (strlen($body) < 8 || substr($body, 0, 8) !== "\x89PNG\r\n\x1a\n") {
        // Some CDNs may still return PNG without matching content-type; reject non-PNG magic
        return null;
    }

    // Soft content-type check (do not require exact match if magic bytes are valid)
    if ($contentType !== '' && stripos($contentType, 'image/') === false && stripos($contentType, 'octet-stream') === false) {
        return null;
    }

    return $body;
}
