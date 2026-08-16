<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

$productId = request_int('product_id');

if ($productId === null || $productId < 1) {
    json_error('A valid product_id is required.', 422);
}

$pdo = require_db(['products']);
$productCheck = $pdo->prepare('SELECT id FROM products WHERE id = :id LIMIT 1');
$productCheck->execute(['id' => $productId]);

if (!$productCheck->fetch()) {
    json_error('Product not found.', 404);
}

$chart = fetch_size_chart_for_product($productId);

json_success([
    'product_id' => $productId,
    'rows' => $chart['rows'],
    'notes' => $chart['notes'],
    'available' => $chart['available'],
], 200, [
    'message' => ($chart['available'] && count($chart['rows']) > 0)
        ? 'Size guide loaded successfully.'
        : 'Size guide is not available for this product yet.',
    'source' => data_source_label(['products']),
]);
