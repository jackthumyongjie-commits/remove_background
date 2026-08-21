<?php
/**
 * ClearCut — Background removal processing endpoint
 *
 * Accepts an uploaded image, validates it, calls the Pixelcut API,
 * saves a transparent PNG result, and returns a safe result ID.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/helpers.php';
require_once dirname(__DIR__) . '/includes/lang.php';
require_once dirname(__DIR__) . '/includes/history.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$lang = resolve_lang();
$visitorId = history_visitor_id();

// Only allow POST
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_response(['success' => false, 'message' => __('invalid_method', $lang)], 405);
}

history_cleanup_outputs();
cleanup_old_files(UPLOAD_DIR, FILE_MAX_AGE);

// API key must be configured
if (PIXELCUT_API_KEY === '' || PIXELCUT_API_KEY === 'YOUR_API_KEY_HERE') {
    json_response([
        'success' => false,
        'message' => __('api_key_missing', $lang),
    ], 500);
}

if (!isset($_FILES['image'])) {
    json_response(['success' => false, 'message' => __('no_file', $lang)], 400);
}

$file = $_FILES['image'];

// 1) Upload error status
if (!isset($file['error']) || is_array($file['error'])) {
    json_response(['success' => false, 'message' => __('upload_failed', $lang)], 400);
}

switch ($file['error']) {
    case UPLOAD_ERR_OK:
        break;
    case UPLOAD_ERR_INI_SIZE:
    case UPLOAD_ERR_FORM_SIZE:
        json_response(['success' => false, 'message' => __('file_too_large', $lang)], 400);
    case UPLOAD_ERR_NO_FILE:
        json_response(['success' => false, 'message' => __('no_file', $lang)], 400);
    default:
        json_response(['success' => false, 'message' => __('upload_failed', $lang)], 400);
}

// 2) File size
$size = (int) ($file['size'] ?? 0);
if ($size <= 0) {
    json_response(['success' => false, 'message' => __('image_unreadable', $lang)], 400);
}
if ($size > MAX_FILE_SIZE) {
    json_response(['success' => false, 'message' => __('file_too_large', $lang)], 400);
}

$tmpPath = $file['tmp_name'] ?? '';
if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
    json_response(['success' => false, 'message' => __('upload_failed', $lang)], 400);
}

// 3) MIME type via finfo
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($tmpPath);
if ($mime === false || !in_array($mime, ALLOWED_MIME_TYPES, true)) {
    json_response(['success' => false, 'message' => __('invalid_format', $lang)], 400);
}

// 4) Extension from original name (informational) + mapped from MIME
$originalName = (string) ($file['name'] ?? 'image');
$originalExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
if ($originalExt !== '' && !in_array($originalExt, ALLOWED_EXTENSIONS, true)) {
    json_response(['success' => false, 'message' => __('invalid_format', $lang)], 400);
}

$safeExt = extension_from_mime($mime);
if ($safeExt === null) {
    json_response(['success' => false, 'message' => __('invalid_format', $lang)], 400);
}

// 5) Actual image validity
$imageInfo = @getimagesize($tmpPath);
if ($imageInfo === false) {
    json_response(['success' => false, 'message' => __('image_unreadable', $lang)], 400);
}

$width = (int) ($imageInfo[0] ?? 0);
$height = (int) ($imageInfo[1] ?? 0);
if ($width < 1 || $height < 1) {
    json_response(['success' => false, 'message' => __('image_unreadable', $lang)], 400);
}

// Store temporary upload with a secure random filename
$token = random_token(16);
$uploadFilename = $token . '_upload.' . $safeExt;
$uploadPath = UPLOAD_DIR . DIRECTORY_SEPARATOR . $uploadFilename;

if (!move_uploaded_file($tmpPath, $uploadPath)) {
    json_response(['success' => false, 'message' => __('upload_failed', $lang)], 500);
}

/**
 * Call Pixelcut remove-background API.
 *
 * Uses multipart file upload by default (works on localhost / XAMPP).
 * Uses JSON image_url when APP_PUBLIC_URL is a public domain.
 *
 * Prefer Accept: image/* so Pixelcut returns PNG bytes directly.
 *
 * @return array{ok:bool, http:int, body:?string, content_type:string, error:?string}
 */
function call_pixelcut(string $uploadPath, string $uploadFilename, string $mime): array
{
    $baseUrl = app_base_url();
    $useMultipart = true;

    if (APP_PUBLIC_URL !== '') {
        $publicHost = parse_url(APP_PUBLIC_URL, PHP_URL_HOST);
        if (is_string($publicHost) && $publicHost !== '' && !is_local_host($publicHost)) {
            $useMultipart = false;
        }
    }

    $ch = curl_init(PIXELCUT_API_URL);
    if ($ch === false) {
        return ['ok' => false, 'http' => 0, 'body' => null, 'content_type' => '', 'error' => 'curl_init'];
    }

    // Request binary PNG when possible; fall back to JSON result_url handling.
    $headers = [
        'Accept: image/png, application/json',
        'X-API-KEY: ' . PIXELCUT_API_KEY,
    ];

    $options = [
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 120,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_SSL_VERIFYPEER => true,
        // Do NOT set CURLOPT_POST separately after multipart fields —
        // on some PHP/cURL builds that resets Content-Type and Pixelcut
        // returns unsupported_content_type (HTTP 400).
    ];

    if ($useMultipart) {
        $options[CURLOPT_POSTFIELDS] = [
            'image'  => new CURLFile($uploadPath, $mime, $uploadFilename),
            'format' => 'png',
        ];
    } else {
        $imageUrl = rtrim($baseUrl, '/') . '/uploads/' . rawurlencode($uploadFilename);
        $headers[] = 'Content-Type: application/json';
        $options[CURLOPT_HTTPHEADER] = $headers;
        $options[CURLOPT_POSTFIELDS] = json_encode([
            'image_url' => $imageUrl,
            'format'    => 'png',
        ]);
    }

    curl_setopt_array($ch, $options);

    $body = curl_exec($ch);
    $errno = curl_errno($ch);
    $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);

    if ($errno !== 0 || $body === false) {
        return ['ok' => false, 'http' => $http, 'body' => null, 'content_type' => $contentType, 'error' => 'curl'];
    }

    return ['ok' => true, 'http' => $http, 'body' => $body, 'content_type' => $contentType, 'error' => null];
}

/**
 * Map Pixelcut error_code values to local translation keys.
 */
function pixelcut_error_key(?string $errorCode): string
{
    return match ($errorCode) {
        'invalid_auth_token' => 'pixelcut_auth',
        'insufficient_api_credits' => 'pixelcut_auth',
        'rate_limit_exceeded' => 'bg_failed',
        'malformed_image', 'unsupported_image_format', 'unsupported_content_type' => 'invalid_format',
        'file_size_too_large' => 'file_too_large',
        'unknown_foreground' => 'bg_failed',
        default => 'pixelcut_failed',
    };
}

$api = call_pixelcut($uploadPath, $uploadFilename, $mime);

if (!$api['ok']) {
    safe_unlink($uploadPath);
    json_response([
        'success' => false,
        'message' => __('pixelcut_connect', $lang),
    ], 502);
}

$http = $api['http'];
$rawBody = $api['body'] ?? '';
$contentType = strtolower($api['content_type'] ?? '');

if ($http === 401 || $http === 403) {
    safe_unlink($uploadPath);
    json_response([
        'success' => false,
        'message' => __('pixelcut_auth', $lang),
    ], 502);
}

if ($http === 429) {
    safe_unlink($uploadPath);
    json_response([
        'success' => false,
        'message' => __('bg_failed', $lang),
    ], 429);
}

if ($http < 200 || $http >= 300 || $rawBody === '') {
    safe_unlink($uploadPath);
    $errKey = 'pixelcut_failed';
    $errJson = json_decode($rawBody, true);
    if (is_array($errJson) && isset($errJson['error_code']) && is_string($errJson['error_code'])) {
        $errKey = pixelcut_error_key($errJson['error_code']);
    }
    json_response([
        'success' => false,
        'message' => __($errKey, $lang),
    ], 502);
}

// Direct binary PNG response, or JSON with result_url
$pngData = null;

if (str_starts_with($rawBody, "\x89PNG\r\n\x1a\n")) {
    $pngData = $rawBody;
} else {
    // JSON response with result_url
    $data = json_decode($rawBody, true);
    if (!is_array($data)) {
        safe_unlink($uploadPath);
        json_response([
            'success' => false,
            'message' => __('bg_failed', $lang),
        ], 502);
    }

    $resultUrl = $data['result_url'] ?? null;
    if (!is_string($resultUrl) || $resultUrl === '') {
        safe_unlink($uploadPath);
        json_response([
            'success' => false,
            'message' => __('result_failed', $lang),
        ], 502);
    }

    $pngData = download_remote_png($resultUrl);
}

if ($pngData === null || !str_starts_with($pngData, "\x89PNG\r\n\x1a\n")) {
    safe_unlink($uploadPath);
    json_response([
        'success' => false,
        'message' => __('result_failed', $lang),
    ], 502);
}

$resultId = random_token(16);
$resultFilename = $resultId . '.png';
$resultPath = OUTPUT_DIR . DIRECTORY_SEPARATOR . $resultFilename;

if (file_put_contents($resultPath, $pngData) === false) {
    safe_unlink($uploadPath);
    json_response([
        'success' => false,
        'message' => __('result_failed', $lang),
    ], 500);
}

// Temporary upload is no longer needed
safe_unlink($uploadPath);

// Save to personal history (cookie-based visitor id)
history_add($resultId, $originalName, $visitorId);

json_response([
    'success' => true,
    'result'  => $resultId,
]);
