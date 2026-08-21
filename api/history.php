<?php
/**
 * ClearCut — History API
 *
 * GET    → list current visitor's history
 * DELETE → delete one item (?id=...) or clear all (?clear=1)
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
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

history_cleanup_outputs();

if ($method === 'GET') {
    $items = history_list_for_visitor($visitorId);
    json_response([
        'success' => true,
        'items'   => $items,
        'count'   => count($items),
    ]);
}

if ($method === 'DELETE' || ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'DELETE')) {
    $clear = isset($_GET['clear']) && (string) $_GET['clear'] === '1';
    if ($clear || (isset($_POST['clear']) && (string) $_POST['clear'] === '1')) {
        $removed = history_clear_visitor($visitorId);
        json_response([
            'success' => true,
            'cleared' => $removed,
            'message' => __('history_cleared', $lang),
        ]);
    }

    $id = isset($_GET['id']) ? (string) $_GET['id'] : (isset($_POST['id']) ? (string) $_POST['id'] : '');
    if ($id === '' || !is_valid_result_id($id)) {
        json_response([
            'success' => false,
            'message' => __('history_not_found', $lang),
        ], 404);
    }

    if (!history_delete($id, $visitorId)) {
        json_response([
            'success' => false,
            'message' => __('history_not_found', $lang),
        ], 404);
    }

    json_response([
        'success' => true,
        'message' => __('history_deleted', $lang),
    ]);
}

json_response([
    'success' => false,
    'message' => __('invalid_method', $lang),
], 405);
