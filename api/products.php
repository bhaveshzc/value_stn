<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$category = isset($_GET['category']) ? trim((string) $_GET['category']) : null;
$limit = request_int('limit');

if ($limit !== null && $limit < 1) {
    $limit = null;
}

$pdo = require_db(['products']);
$data = fetch_products($category, $limit);
$source = data_source_label(['products']);
$databaseName = current_database_name();

api_log('products.fetch', [
    'source' => $source,
    'database' => $databaseName ?? 'unknown',
    'category' => $category ?? 'all',
    'limit' => $limit ?? 'none',
    'count' => count($data['products'] ?? []),
    'latest_product_id' => $data['products'][0]['id'] ?? null,
    'latest_product_name' => $data['products'][0]['name'] ?? null,
    'connected' => (bool) $pdo,
]);

json_success($data, 200, [
    'demo_mode' => is_demo_mode(['products']),
    'source' => $source,
    'database' => $databaseName,
    'db_connected' => (bool) $pdo,
    'generated_at' => gmdate(DATE_ATOM),
]);
