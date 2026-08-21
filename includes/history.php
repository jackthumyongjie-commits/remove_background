<?php
/**
 * ClearCut — History helpers (JSON file, no database)
 *
 * Each browser gets a visitor cookie so history stays personal
 * without requiring user accounts.
 */

declare(strict_types=1);

/**
 * Get or create a visitor ID stored in a cookie.
 */
function history_visitor_id(): string
{
    $existing = $_COOKIE[VISITOR_COOKIE] ?? '';
    if (is_string($existing) && preg_match('/^[a-f0-9]{32}$/', $existing) === 1) {
        return $existing;
    }

    $id = bin2hex(random_bytes(16));
    $expires = time() + (VISITOR_COOKIE_DAYS * 24 * 3600);
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    setcookie(VISITOR_COOKIE, $id, [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    $_COOKIE[VISITOR_COOKIE] = $id;

    return $id;
}

/**
 * Load full history array from disk.
 *
 * @return list<array<string, mixed>>
 */
function history_load_all(): array
{
    if (!is_file(HISTORY_FILE)) {
        return [];
    }

    $raw = file_get_contents(HISTORY_FILE);
    if ($raw === false || $raw === '') {
        return [];
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        return [];
    }

    $items = [];
    foreach ($data as $row) {
        if (!is_array($row)) {
            continue;
        }
        $items[] = $row;
    }

    return $items;
}

/**
 * Persist history array.
 *
 * @param list<array<string, mixed>> $items
 */
function history_save_all(array $items): bool
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0755, true);
    }

    $json = json_encode(array_values($items), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if ($json === false) {
        return false;
    }

    return file_put_contents(HISTORY_FILE, $json, LOCK_EX) !== false;
}

/**
 * Add a history entry for the current visitor.
 */
function history_add(string $resultId, string $originalName, string $visitorId): void
{
    $safeName = basename($originalName);
    if ($safeName === '' || $safeName === '.' || $safeName === '..') {
        $safeName = 'image';
    }
    // Limit stored filename length
    if (strlen($safeName) > 180) {
        $safeName = substr($safeName, 0, 180);
    }

    $items = history_load_all();
    $items[] = [
        'id'            => $resultId,
        'visitor'       => $visitorId,
        'original_name' => $safeName,
        'created_at'    => time(),
    ];

    // Keep only HISTORY_MAX_ITEMS per visitor (newest kept)
    $byVisitor = [];
    $others = [];
    foreach ($items as $item) {
        $vid = (string) ($item['visitor'] ?? '');
        if ($vid === $visitorId) {
            $byVisitor[] = $item;
        } else {
            $others[] = $item;
        }
    }

    usort($byVisitor, static function (array $a, array $b): int {
        return ((int) ($b['created_at'] ?? 0)) <=> ((int) ($a['created_at'] ?? 0));
    });

    if (count($byVisitor) > HISTORY_MAX_ITEMS) {
        $removed = array_slice($byVisitor, HISTORY_MAX_ITEMS);
        $byVisitor = array_slice($byVisitor, 0, HISTORY_MAX_ITEMS);
        foreach ($removed as $old) {
            $oid = (string) ($old['id'] ?? '');
            if ($oid !== '' && is_valid_result_id($oid)) {
                safe_unlink(OUTPUT_DIR . DIRECTORY_SEPARATOR . $oid . '.png');
            }
        }
    }

    history_save_all(array_merge($others, $byVisitor));
}

/**
 * List history for one visitor (newest first). Drops missing/expired files.
 *
 * @return list<array{id:string,original_name:string,created_at:int,preview:string,download:string}>
 */
function history_list_for_visitor(string $visitorId): array
{
    $now = time();
    $items = history_load_all();
    $keptAll = [];
    $mine = [];

    foreach ($items as $item) {
        $id = (string) ($item['id'] ?? '');
        $vid = (string) ($item['visitor'] ?? '');
        $created = (int) ($item['created_at'] ?? 0);
        $name = (string) ($item['original_name'] ?? 'image');

        if ($id === '' || !is_valid_result_id($id)) {
            continue;
        }

        $path = OUTPUT_DIR . DIRECTORY_SEPARATOR . $id . '.png';
        $expired = ($created > 0) && (($now - $created) > HISTORY_MAX_AGE);

        if ($expired || !is_file($path)) {
            if (is_file($path)) {
                safe_unlink($path);
            }
            continue;
        }

        $keptAll[] = $item;

        if ($vid === $visitorId) {
            $mine[] = [
                'id'            => $id,
                'original_name' => $name,
                'created_at'    => $created,
                'preview'       => 'api/download.php?id=' . rawurlencode($id) . '&inline=1',
                'download'      => 'api/download.php?id=' . rawurlencode($id),
            ];
        }
    }

    // Persist pruned list if anything was dropped
    if (count($keptAll) !== count($items)) {
        history_save_all($keptAll);
    }

    usort($mine, static function (array $a, array $b): int {
        return $b['created_at'] <=> $a['created_at'];
    });

    return $mine;
}

/**
 * Delete one history item belonging to the visitor.
 */
function history_delete(string $resultId, string $visitorId): bool
{
    if (!is_valid_result_id($resultId)) {
        return false;
    }

    $items = history_load_all();
    $found = false;
    $kept = [];

    foreach ($items as $item) {
        $id = (string) ($item['id'] ?? '');
        $vid = (string) ($item['visitor'] ?? '');
        if ($id === $resultId && $vid === $visitorId) {
            $found = true;
            continue;
        }
        $kept[] = $item;
    }

    if (!$found) {
        return false;
    }

    history_save_all($kept);
    safe_unlink(OUTPUT_DIR . DIRECTORY_SEPARATOR . $resultId . '.png');

    return true;
}

/**
 * Clear all history for the current visitor.
 */
function history_clear_visitor(string $visitorId): int
{
    $items = history_load_all();
    $kept = [];
    $removed = 0;

    foreach ($items as $item) {
        $vid = (string) ($item['visitor'] ?? '');
        $id = (string) ($item['id'] ?? '');
        if ($vid === $visitorId) {
            if ($id !== '' && is_valid_result_id($id)) {
                safe_unlink(OUTPUT_DIR . DIRECTORY_SEPARATOR . $id . '.png');
            }
            $removed++;
            continue;
        }
        $kept[] = $item;
    }

    history_save_all($kept);

    return $removed;
}

/**
 * Cleanup output PNGs older than HISTORY_MAX_AGE (and orphan uploads).
 */
function history_cleanup_outputs(): void
{
    cleanup_old_files(UPLOAD_DIR, FILE_MAX_AGE);

    if (!is_dir(OUTPUT_DIR)) {
        return;
    }

    $protected = [];
    foreach (history_load_all() as $item) {
        $id = (string) ($item['id'] ?? '');
        $created = (int) ($item['created_at'] ?? 0);
        if ($id !== '' && is_valid_result_id($id) && (time() - $created) <= HISTORY_MAX_AGE) {
            $protected[$id . '.png'] = true;
        }
    }

    $now = time();
    $entries = scandir(OUTPUT_DIR);
    if ($entries === false) {
        return;
    }

    foreach ($entries as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === '.htaccess' || $entry === 'index.html') {
            continue;
        }
        $path = OUTPUT_DIR . DIRECTORY_SEPARATOR . $entry;
        if (!is_file($path)) {
            continue;
        }
        if (isset($protected[$entry])) {
            continue;
        }
        $mtime = filemtime($path);
        if ($mtime !== false && ($now - $mtime) > HISTORY_MAX_AGE) {
            @unlink($path);
        }
    }
}
