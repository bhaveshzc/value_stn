<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'POST') {
    json_error('Method not allowed. Use POST to update products.', 405);
}

<<<<<<< HEAD
require_admin_auth();

$pdo = require_db(['products', 'product_images', 'product_variants']);

$data = request_data();
$variants = request_array_field($data, 'variants');
$hasVariants = array_key_exists('variants', $data);

=======
$pdo = require_db(['products', 'product_images', 'product_variants']);

>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
// Get product ID from request
$productId = (int) ($data['product_id'] ?? request_int('product_id') ?? 0);
if ($productId < 1) {
    json_error('A valid product_id is required for updates.', 422);
}

<<<<<<< HEAD
try {
    $pdo->beginTransaction();

=======
// Start transaction
$pdo->beginTransaction();

try {
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
    // Check if product exists
    $checkStmt = $pdo->prepare('SELECT id FROM products WHERE id = :id');
    $checkStmt->execute(['id' => $productId]);
    if (!$checkStmt->fetch()) {
        json_error('Product not found.', 404);
    }

<<<<<<< HEAD
=======
    $data = request_data();

>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
    // Update product details if provided
    $updateFields = [];
    $updateParams = ['id' => $productId];

    if (isset($data['product_name']) && trim_or_empty($data['product_name']) !== '') {
        $updateFields[] = 'name = :name';
        $updateParams['name'] = trim_or_empty($data['product_name']);
    }

    if (isset($data['description']) && trim_or_empty($data['description']) !== '') {
        $updateFields[] = 'description = :description';
        $updateParams['description'] = trim_or_empty($data['description']);
    }

    if (isset($data['price']) && (float) $data['price'] > 0) {
        $updateFields[] = 'price = :price';
        $updateParams['price'] = (float) $data['price'];
    }

    if (isset($data['category']) && trim_or_empty($data['category']) !== '') {
        $updateFields[] = 'category = :category';
        $updateParams['category'] = trim_or_empty($data['category']);
    }

    if (!empty($updateFields)) {
        $updateSql = 'UPDATE products SET ' . implode(', ', $updateFields) . ' WHERE id = :id';
        $updateStmt = $pdo->prepare($updateSql);
        $updateStmt->execute($updateParams);
    }

    // Handle new image uploads (append, don't replace)
    if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
<<<<<<< HEAD
        $uploadDir = product_upload_directory();
=======
        $uploadDir = dirname(__DIR__, 2) . '/assets/uploads/products/';
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Get current max sort order for this product
        $sortStmt = $pdo->prepare('SELECT COALESCE(MAX(sort_order), 0) as max_sort FROM product_images WHERE product_id = :product_id');
        $sortStmt->execute(['product_id' => $productId]);
        $maxSort = (int) $sortStmt->fetch()['max_sort'];

        $imageCount = count($_FILES['images']['name']);
<<<<<<< HEAD
        $successCount = 0;
=======
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
        for ($i = 0; $i < $imageCount; $i++) {
            if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

<<<<<<< HEAD
=======
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = $_FILES['images']['type'][$i];
            if (!in_array($fileType, $allowedTypes)) {
                continue;
            }

>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            // Validate file size (max 5MB)
            if ($_FILES['images']['size'][$i] > 5 * 1024 * 1024) {
                continue;
            }

<<<<<<< HEAD
            $extension = uploaded_image_extension((string) $_FILES['images']['tmp_name'][$i]);
            if ($extension === null) {
                continue;
            }

=======
            // Generate unique filename
            $extension = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            $uniqueName = uniqid('product_' . $productId . '_', true) . '.' . $extension;
            $filePath = $uploadDir . $uniqueName;

            if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $filePath)) {
                // Insert new image record
                $imageStmt = $pdo->prepare('
                    INSERT INTO product_images (product_id, image_url, is_primary, sort_order, created_at)
                    VALUES (:product_id, :image_url, :is_primary, :sort_order, NOW())
                ');

                $imageStmt->execute([
                    'product_id' => $productId,
<<<<<<< HEAD
                    'image_url' => product_upload_public_path($uniqueName),
                    'is_primary' => 0, // New images are not primary by default
                    'sort_order' => $maxSort + $successCount + 1,
                ]);

                $successCount++;
=======
                    'image_url' => '/value_S/assets/uploads/products/' . $uniqueName,
                    'is_primary' => 0, // New images are not primary by default
                    'sort_order' => $maxSort + $i + 1,
                ]);
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            }
        }
    }

    // Handle variants update
<<<<<<< HEAD
    if ($hasVariants) {
=======
    if (isset($data['variants']) && is_array($data['variants'])) {
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
        // Delete existing variants
        $deleteStmt = $pdo->prepare('DELETE FROM product_variants WHERE product_id = :product_id');
        $deleteStmt->execute(['product_id' => $productId]);

        // Insert new variants
<<<<<<< HEAD
        if (!empty($variants)) {
=======
        if (!empty($data['variants'])) {
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
            $variantStmt = $pdo->prepare('
                INSERT INTO product_variants (product_id, size, color, stock, created_at)
                VALUES (:product_id, :size, :color, :stock, NOW())
            ');

<<<<<<< HEAD
            foreach ($variants as $variant) {
=======
            foreach ($data['variants'] as $variant) {
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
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
                }
            }
        }
    }

    // Commit transaction
    $pdo->commit();

    api_log('product.update', [
        'product_id' => $productId,
        'fields_updated' => count($updateFields),
        'images_added' => isset($_FILES['images']) ? count($_FILES['images']['name']) : 0,
<<<<<<< HEAD
        'variants_updated' => $hasVariants ? count($variants) : 0,
=======
        'variants_updated' => isset($data['variants']) ? count($data['variants']) : 0,
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
    ]);

    json_success([
        'product_id' => $productId,
        'message' => 'Product updated successfully',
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

    api_log('product.update_error', [
        'error' => $exception->getMessage(),
        'product_id' => $productId,
    ]);

<<<<<<< HEAD
    json_error('Failed to update product.', 500);
}
=======
    json_error('Failed to update product: ' . $exception->getMessage(), 500);
}
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
