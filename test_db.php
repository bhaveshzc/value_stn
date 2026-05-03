<?php
require 'api/bootstrap.php';

$pdo = db();
$error = db_connection_error();

echo "=== DATABASE TEST ===" . PHP_EOL;
echo "DB Connected: " . ($pdo ? "YES" : "NO") . PHP_EOL;

if ($error) {
    echo "Connection Error: " . $error . PHP_EOL;
}

echo PHP_EOL . "=== FETCH PRODUCTS ===" . PHP_EOL;

$result = fetch_products();
$products = $result['products'] ?? [];
$categories = $result['categories'] ?? [];

echo "Products Count: " . count($products) . PHP_EOL;
echo "Categories: " . json_encode($categories) . PHP_EOL;

if (count($products) > 0) {
    echo PHP_EOL . "=== FIRST PRODUCT ===" . PHP_EOL;
    echo json_encode($products[0], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . PHP_EOL;
}

echo PHP_EOL . "=== ALL PRODUCTS ===" . PHP_EOL;
foreach ($products as $product) {
    echo "- ID: {$product['id']}, Name: {$product['name']}, Images: (checking...)" . PHP_EOL;
}
?>
