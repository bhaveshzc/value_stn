<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$id = request_int('id');

if ($id === null || $id < 1) {
    json_error('A valid product ID is required.', 422);
}

$pdo = require_db(['products']);
$product = fetch_product_detail($id);
$source = data_source_label(['products']);
$databaseName = current_database_name();

api_log('product.fetch', [
    'source' => $source,
    'database' => $databaseName ?? 'unknown',
    'id' => $id,
    'found' => (bool) $product,
    'name' => $product['name'] ?? null,
    'images' => count($product['images'] ?? []),
    'variants' => count($product['variants'] ?? []),
    'connected' => (bool) $pdo,
]);

if (!$product) {
    json_error('Product not found.', 404);
}

json_success($product, 200, [
    'demo_mode' => is_demo_mode(['products']),
    'source' => $source,
    'database' => $databaseName,
    'db_connected' => (bool) $pdo,
    'generated_at' => gmdate(DATE_ATOM),
]);
