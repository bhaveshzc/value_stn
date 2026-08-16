<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/bootstrap.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method !== 'POST') {
    json_error('Method not allowed. Use POST to upload images.', 405);
}

<<<<<<< HEAD
require_admin_auth();

$pdo = require_db(['products', 'product_images']);
$data = request_data();
=======
$pdo = require_db(['product_images']);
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
=======
$data = request_data();
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
$uploadedImages = [];

try {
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
        $successCount = 0;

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
                // Insert image record
                $imageStmt = $pdo->prepare('
                    INSERT INTO product_images (product_id, image_url, is_primary, sort_order, created_at)
                    VALUES (:product_id, :image_url, :is_primary, :sort_order, NOW())
                ');

                $isPrimary = (isset($data['set_primary']) && $data['set_primary'] && $successCount === 0) ? 1 : 0;

                $imageStmt->execute([
                    'product_id' => $productId,
<<<<<<< HEAD
                    'image_url' => product_upload_public_path($uniqueName),
=======
                    'image_url' => '/value_S/assets/uploads/products/' . $uniqueName,
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
                    'is_primary' => $isPrimary,
                    'sort_order' => $maxSort + $successCount + 1,
                ]);

                $uploadedImages[] = [
                    'id' => (int) $pdo->lastInsertId(),
<<<<<<< HEAD
                    'image_url' => product_upload_public_path($uniqueName),
=======
                    'image_url' => '/value_S/assets/uploads/products/' . $uniqueName,
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
                    'is_primary' => $isPrimary,
                    'sort_order' => $maxSort + $successCount + 1,
                ];

                $successCount++;
            }
        }

        api_log('product.images_upload', [
            'product_id' => $productId,
            'images_uploaded' => $successCount,
            'total_attempted' => $imageCount,
        ]);

        json_success([
            'message' => sprintf('%d image(s) uploaded successfully', $successCount),
            'uploaded_images' => $uploadedImages,
        ], 200, [
            'demo_mode' => false,
        ]);

    } else {
        json_error('No images provided for upload.', 422);
    }

} catch (Throwable $exception) {
    api_log('product.images_upload_error', [
        'error' => $exception->getMessage(),
        'product_id' => $productId,
    ]);

<<<<<<< HEAD
    json_error('Failed to upload images.', 500);
}
=======
    json_error('Failed to upload images: ' . $exception->getMessage(), 500);
}
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8
