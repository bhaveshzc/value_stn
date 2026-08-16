<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'POST') {
    json_error('Method not allowed. Use POST to save variants.', 405);
}

<<<<<<< HEAD
require_admin_auth();

$pdo = require_db(['products', 'product_variants']);
$data = request_data();
=======
$pdo = require_db(['product_variants']);
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8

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

<<<<<<< HEAD
$hasVariants = array_key_exists('variants', $data);
$variants = request_array_field($data, 'variants');

if (!$hasVariants) {
    json_error('Variants must be provided.', 422);
=======
$data = request_data();
$variants = $data['variants'] ?? [];

if (!is_array($variants)) {
    json_error('Variants must be provided as an array.', 422);
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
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
<<<<<<< HEAD
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
=======
    $pdo->rollBack();
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8

    api_log('product.variants_save_error', [
        'error' => $exception->getMessage(),
        'product_id' => $productId,
    ]);

<<<<<<< HEAD
    json_error('Failed to save variants.', 500);
}
=======
    json_error('Failed to save variants: ' . $exception->getMessage(), 500);
}
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
