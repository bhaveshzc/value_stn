<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'POST') {
    json_error('Method not allowed. Use POST to create products.', 405);
}

$pdo = require_db(['products', 'product_images', 'product_variants']);

// Start transaction
$pdo->beginTransaction();

try {
    // Validate required fields
    $data = request_data();
    $productName = trim_or_empty($data['product_name'] ?? '');
    $description = trim_or_empty($data['description'] ?? '');
    $price = (float) ($data['price'] ?? 0);
    $category = trim_or_empty($data['category'] ?? '');
    $variants = $data['variants'] ?? [];

    if ($productName === '' || $description === '' || $price <= 0 || $category === '') {
        json_error('Missing required fields: product_name, description, price, and category are required.', 422);
    }

    // Insert product
    $stmt = $pdo->prepare('
        INSERT INTO products (name, price, description, category, created_at)
        VALUES (:name, :price, :description, :category, NOW())
    ');

    $stmt->execute([
        'name' => $productName,
        'price' => $price,
        'description' => $description,
        'category' => $category,
    ]);

    $productId = (int) $pdo->lastInsertId();

    // Handle image uploads
    if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
        $uploadDir = dirname(__DIR__, 2) . '/assets/uploads/products/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $imageCount = count($_FILES['images']['name']);
        for ($i = 0; $i < $imageCount; $i++) {
            if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }

            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            $fileType = $_FILES['images']['type'][$i];
            if (!in_array($fileType, $allowedTypes)) {
                continue;
            }

            // Validate file size (max 5MB)
            if ($_FILES['images']['size'][$i] > 5 * 1024 * 1024) {
                continue;
            }

            // Generate unique filename
            $extension = pathinfo($_FILES['images']['name'][$i], PATHINFO_EXTENSION);
            $uniqueName = uniqid('product_' . $productId . '_', true) . '.' . $extension;
            $filePath = $uploadDir . $uniqueName;

            if (move_uploaded_file($_FILES['images']['tmp_name'][$i], $filePath)) {
                // Insert image record
                $imageStmt = $pdo->prepare('
                    INSERT INTO product_images (product_id, image_url, is_primary, sort_order, created_at)
                    VALUES (:product_id, :image_url, :is_primary, :sort_order, NOW())
                ');

                $imageStmt->execute([
                    'product_id' => $productId,
                    'image_url' => '/value_S/assets/uploads/products/' . $uniqueName,
                    'is_primary' => $i === 0 ? 1 : 0, // First image is primary
                    'sort_order' => $i + 1,
                ]);
            }
        }
    }

    // Handle variants
    if (is_array($variants) && !empty($variants)) {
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
            }
        }
    }

    // Commit transaction
    $pdo->commit();

    api_log('product.create', [
        'product_id' => $productId,
        'name' => $productName,
        'price' => $price,
        'category' => $category,
        'images_uploaded' => isset($_FILES['images']) ? count($_FILES['images']['name']) : 0,
        'variants_count' => count($variants),
    ]);

    json_success([
        'product_id' => $productId,
        'message' => 'Product created successfully',
    ], 201, [
        'demo_mode' => false,
    ]);

} catch (Throwable $exception) {
    // Rollback transaction on error
    $pdo->rollBack();

    api_log('product.create_error', [
        'error' => $exception->getMessage(),
        'product_name' => $productName ?? 'unknown',
    ]);

    json_error('Failed to create product: ' . $exception->getMessage(), 500);
}