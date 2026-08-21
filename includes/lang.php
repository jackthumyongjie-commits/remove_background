<?php
/**
 * ClearCut — Server-side language helpers (en / zh)
 */

declare(strict_types=1);

/**
 * Resolve requested language: en | zh
 */
function resolve_lang(?string $lang = null): string
{
    if ($lang === null) {
        $lang = $_POST['lang'] ?? $_GET['lang'] ?? '';
    }

    $lang = strtolower(trim((string) $lang));

    if (str_starts_with($lang, 'zh')) {
        return 'zh';
    }

    return 'en';
}

/**
 * Translated API / download messages.
 */
function __(string $key, ?string $lang = null): string
{
    static $messages = [
        'en' => [
            'invalid_method'       => 'Invalid request method.',
            'api_key_missing'      => 'Pixelcut API key is not configured. Please set PIXELCUT_API_KEY in config.php.',
            'no_file'              => 'No file is selected.',
            'upload_failed'        => 'The image upload failed.',
            'file_too_large'       => 'File exceeds the 8 MB limit.',
            'image_unreadable'     => 'The image could not be read.',
            'invalid_format'       => 'Invalid image format.',
            'pixelcut_connect'     => 'Unable to connect to Pixelcut.',
            'pixelcut_auth'        => 'Pixelcut API request failed. Check your API key and account credits.',
            'pixelcut_failed'      => 'Pixelcut API request failed.',
            'bg_failed'            => 'Background removal failed. Please try again.',
            'result_failed'        => 'The result could not be generated.',
            'download_not_found'   => 'The download file could not be found.',
            'history_not_found'    => 'History item not found.',
            'history_deleted'      => 'Removed from history.',
            'history_cleared'      => 'History cleared.',
        ],
        'zh' => [
            'invalid_method'       => '无效的请求方法。',
            'api_key_missing'      => '未配置 Pixelcut API 密钥。请在 config.php 中设置 PIXELCUT_API_KEY。',
            'no_file'              => '未选择文件。',
            'upload_failed'        => '图片上传失败。',
            'file_too_large'       => '文件超过 8 MB 限制。',
            'image_unreadable'     => '无法读取该图片。',
            'invalid_format'       => '无效的图片格式。',
            'pixelcut_connect'     => '无法连接到 Pixelcut。',
            'pixelcut_auth'        => 'Pixelcut API 请求失败。请检查 API 密钥与账户额度。',
            'pixelcut_failed'      => 'Pixelcut API 请求失败。',
            'bg_failed'            => '背景移除失败，请重试。',
            'result_failed'        => '无法生成结果。',
            'download_not_found'   => '找不到可下载的文件。',
            'history_not_found'    => '找不到该历史记录。',
            'history_deleted'      => '已从历史记录中删除。',
            'history_cleared'      => '历史记录已清空。',
        ],
    ];

    $lang = resolve_lang($lang);
    return $messages[$lang][$key] ?? $messages['en'][$key] ?? $key;
}
