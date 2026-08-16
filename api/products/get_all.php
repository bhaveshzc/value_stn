<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$pdo = require_db(['products']);
$result = fetch_products();
$products = $result['products'] ?? [];
$databaseName = current_database_name();

api_log('products.get_all', [
    'database' => $databaseName ?? 'unknown',
    'count' => count($products),
    'connected' => (bool) $pdo,
    'first_product_id' => $products[0]['id'] ?? null,
    'first_product_name' => $products[0]['name'] ?? null,
]);

json_success($products, 200, [
    'message' => count($products) ? 'Products loaded successfully.' : 'No products found.',
    'database' => $databaseName,
    'db_connected' => (bool) $pdo,
    'generated_at' => gmdate(DATE_ATOM),
]);
