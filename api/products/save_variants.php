<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'POST') {
    json_error('Method not allowed. Use POST to save variants.', 405);
}

require_admin_auth();

$pdo = require_db(['products', 'product_variants']);
$data = request_data();

// Get product ID
$productId = (int) ($data['product_id'] ?? request_int('product_id') ?? 0);
if ($productId < 1) {
    json_error('A valid product_id is required.', 422);
}

// Check if product exists
$checkStmt = $pdo->prepare('SELECT id FROM products WHERE id = :id');
$checkStmt->execute(['id' => $productId]);
if (!$checkStmt->fetch()) {
    json_error('Product not found.', 404);
}

$hasVariants = array_key_exists('variants', $data);
$variants = request_array_field($data, 'variants');

if (!$hasVariants) {
    json_error('Variants must be provided.', 422);
}

try {
    // Start transaction
    $pdo->beginTransaction();

    // Delete existing variants
    $deleteStmt = $pdo->prepare('DELETE FROM product_variants WHERE product_id = :product_id');
    $deleteStmt->execute(['product_id' => $productId]);

    $savedVariants = [];

    // Insert new variants
    if (!empty($variants)) {
        $variantStmt = $pdo->prepare('
            INSERT INTO product_variants (product_id, size, color, stock, created_at)
            VALUES (:product_id, :size, :color, :stock, NOW())
        ');

        foreach ($variants as $variant) {
            $size = trim_or_empty($variant['size'] ?? '');
            $color = trim_or_empty($variant['color'] ?? '');
            $stock = (int) ($variant['stock'] ?? 0);

            if ($size !== '' && $stock >= 0) {
                $variantStmt->execute([
                    'product_id' => $productId,
                    'size' => $size,
                    'color' => $color,
                    'stock' => $stock,
                ]);

                $savedVariants[] = [
                    'id' => (int) $pdo->lastInsertId(),
                    'product_id' => $productId,
                    'size' => $size,
                    'color' => $color,
                    'stock' => $stock,
                ];
            }
        }
    }

    // Commit transaction
    $pdo->commit();

    api_log('product.variants_save', [
        'product_id' => $productId,
        'variants_saved' => count($savedVariants),
    ]);

    json_success([
        'message' => sprintf('%d variant(s) saved successfully', count($savedVariants)),
        'saved_variants' => $savedVariants,
    ], 200, [
        'demo_mode' => false,
    ]);

} catch (Throwable $exception) {
    // Rollback transaction on error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    api_log('product.variants_save_error', [
        'error' => $exception->getMessage(),
        'product_id' => $productId,
    ]);

    json_error('Failed to save variants.', 500);
}
