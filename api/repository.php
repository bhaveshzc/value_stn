<?php
declare(strict_types=1);

function size_rank(string $size): int
{
    $ranks = [
        'XS' => 1,
        'S' => 2,
        'M' => 3,
        'L' => 4,
        'XL' => 5,
        'XXL' => 6,
    ];

    return $ranks[$size] ?? 99;
}

function group_images_by_product(array $images): array
{
    $grouped = [];

    foreach ($images as $image) {
        $productId = (int) $image['product_id'];
        $grouped[$productId][] = [
            'id' => (int) $image['id'],
            'product_id' => $productId,
            'image_url' => normalize_asset_url((string) $image['image_url']),
            'is_primary' => (int) $image['is_primary'],
            'sort_order' => (int) $image['sort_order'],
        ];
    }

    foreach ($grouped as &$collection) {
        usort($collection, static function (array $left, array $right): int {
            return [$left['sort_order'], $left['id']] <=> [$right['sort_order'], $right['id']];
        });
    }

    return $grouped;
}

function group_variants_by_product(array $variants): array
{
    $grouped = [];

    foreach ($variants as $variant) {
        $productId = (int) $variant['product_id'];
        $grouped[$productId][] = [
            'id' => (int) $variant['id'],
            'product_id' => $productId,
            'size' => (string) $variant['size'],
            'color' => (string) $variant['color'],
            'stock' => (int) $variant['stock'],
        ];
    }

    foreach ($grouped as &$collection) {
        usort($collection, static function (array $left, array $right): int {
            return [$left['color'], size_rank($left['size'])] <=> [$right['color'], size_rank($right['size'])];
        });
    }

    return $grouped;
}

function hydrate_product_summary(array $product, array $images): array
{
    $fallbackImage = trim((string) ($product['image_url'] ?? ''));
    $primaryImage = $fallbackImage;
    $secondaryImage = '';

    foreach ($images as $image) {
        if ((int) $image['is_primary'] === 1) {
            $primaryImage = (string) $image['image_url'];
            break;
        }
    }

    if ($primaryImage === '' && isset($images[0])) {
        $primaryImage = (string) $images[0]['image_url'];
    }

    foreach ($images as $image) {
        if ((string) $image['image_url'] !== $primaryImage) {
            $secondaryImage = (string) $image['image_url'];
            break;
        }
    }

    if ($secondaryImage === '') {
        $secondaryImage = $primaryImage;
    }

    return [
        'id' => (int) $product['id'],
        'name' => (string) $product['name'],
        'price' => (float) $product['price'],
        'description' => (string) $product['description'],
        'image_url' => normalize_asset_url($primaryImage),
        'category' => (string) $product['category'],
        'created_at' => (string) $product['created_at'],
        'primary_image' => normalize_asset_url($primaryImage),
        'secondary_image' => normalize_asset_url($secondaryImage),
    ];
}

function hydrate_product_detail(array $product, array $images, array $variants): array
{
    $summary = hydrate_product_summary($product, $images);
    if (!$images && $summary['image_url'] !== '') {
        $images = [[
            'id' => 0,
            'product_id' => (int) $summary['id'],
            'image_url' => (string) $summary['image_url'],
            'is_primary' => 1,
            'sort_order' => 1,
        ]];
    }
    $summary['images'] = $images;
    $summary['variants'] = $variants;

    return $summary;
}

function fetch_site_settings(): array
{
    $pdo = db();
    if ($pdo && db_has_table('site_settings')) {
        try {
            $settings = [];
            $rows = $pdo->query('SELECT key_name, value FROM site_settings ORDER BY key_name ASC')->fetchAll();

            foreach ($rows as $row) {
                $settings[(string) $row['key_name']] = (string) $row['value'];
            }

            return $settings;
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return [];
}

function fetch_active_hero_slides(): array
{
    $pdo = db();
    if ($pdo && db_has_table('hero_slides')) {
        try {
            return $pdo
                ->query('SELECT id, image_url, title, subtitle, button_text, redirect_link, is_active, created_at FROM hero_slides WHERE is_active = 1 ORDER BY created_at DESC')
                ->fetchAll();
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return [];
}

function fetch_all_hero_slides(): array
{
    $pdo = db();
    if ($pdo && db_has_table('hero_slides')) {
        try {
            $slides = $pdo
                ->query('SELECT id, image_url, title, subtitle, button_text, redirect_link, is_active, created_at FROM hero_slides ORDER BY id DESC')
                ->fetchAll();
            
            // Normalize image URLs for all slides
            foreach ($slides as &$slide) {
                $slide['image_url'] = normalize_asset_url((string) $slide['image_url']);
            }
            
            return $slides;
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return [];
}

function fetch_hero_slide_by_id(int $id): ?array
{
    $pdo = db();
    if ($pdo && db_has_table('hero_slides')) {
        try {
            $statement = $pdo->prepare('SELECT id, image_url, title, subtitle, button_text, redirect_link, is_active, created_at FROM hero_slides WHERE id = :id LIMIT 1');
            $statement->execute(['id' => $id]);
            $slide = $statement->fetch();
            
            if ($slide) {
                $slide['image_url'] = normalize_asset_url((string) $slide['image_url']);
            }
            
            return $slide ?: null;
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return null;
}

function validate_hero_slide_payload(array $payload): array
{
    $data = [
        'image_url' => trim_or_empty($payload['image_url'] ?? ''),
        'title' => trim_or_empty($payload['title'] ?? ''),
        'subtitle' => trim_or_empty($payload['subtitle'] ?? ''),
        'button_text' => trim_or_empty($payload['button_text'] ?? ''),
        'redirect_link' => trim_or_empty($payload['redirect_link'] ?? ''),
        'is_active' => as_bool_int($payload['is_active'] ?? true),
    ];

    foreach (['image_url', 'title', 'subtitle', 'button_text', 'redirect_link'] as $field) {
        if ($data[$field] === '') {
            json_error(sprintf('The %s field is required.', str_replace('_', ' ', $field)), 422);
        }
    }

    return $data;
}

function create_hero_slide(array $payload): array
{
    $pdo = require_db(['hero_slides']);
    $data = validate_hero_slide_payload($payload);

    $statement = $pdo->prepare('
        INSERT INTO hero_slides (image_url, title, subtitle, button_text, redirect_link, is_active)
        VALUES (:image_url, :title, :subtitle, :button_text, :redirect_link, :is_active)
    ');

    $statement->execute($data);

    return fetch_hero_slide_by_id((int) $pdo->lastInsertId()) ?? [];
}

function update_hero_slide(int $id, array $payload): array
{
    $pdo = require_db(['hero_slides']);
    $existing = fetch_hero_slide_by_id($id);

    if (!$existing) {
        json_error('Hero slide not found.', 404);
    }

    $data = validate_hero_slide_payload($payload);
    $data['id'] = $id;

    $statement = $pdo->prepare('
        UPDATE hero_slides
        SET image_url = :image_url,
            title = :title,
            subtitle = :subtitle,
            button_text = :button_text,
            redirect_link = :redirect_link,
            is_active = :is_active
        WHERE id = :id
    ');

    $statement->execute($data);

    return fetch_hero_slide_by_id($id) ?? [];
}

function delete_hero_slide(int $id): void
{
    $pdo = require_db(['hero_slides']);
    $statement = $pdo->prepare('DELETE FROM hero_slides WHERE id = :id');
    $statement->execute(['id' => $id]);
}

function fetch_product_rows_from_db(?string $category, ?int $limit): array
{
    $pdo = db();
    if (!$pdo || !db_has_table('products')) {
        return [];
    }

    $sql = 'SELECT id, name, price, description, image_url, category, created_at FROM products';
    $params = [];

    if ($category !== null && strtolower($category) !== 'all') {
        $sql .= ' WHERE category = :category';
        $params['category'] = $category;
    }

    $sql .= ' ORDER BY created_at DESC, id DESC';

    if ($limit !== null && $limit > 0) {
        $sql .= ' LIMIT ' . (int) $limit;
    }

    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return $statement->fetchAll();
}

function fetch_product_images_map_from_db(array $productIds): array
{
    if (!$productIds) {
        return [];
    }

    $pdo = db();
    if (!$pdo || !db_has_table('product_images')) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $statement = $pdo->prepare("
        SELECT id, product_id, image_url, is_primary, sort_order
        FROM product_images
        WHERE product_id IN ($placeholders)
        ORDER BY product_id ASC, sort_order ASC, id ASC
    ");
    $statement->execute($productIds);

    return group_images_by_product($statement->fetchAll());
}

function fetch_product_variants_map_from_db(array $productIds): array
{
    if (!$productIds) {
        return [];
    }

    $pdo = db();
    if (!$pdo || !db_has_table('product_variants')) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($productIds), '?'));
    $statement = $pdo->prepare("
        SELECT id, product_id, size, color, stock
        FROM product_variants
        WHERE product_id IN ($placeholders)
        ORDER BY product_id ASC, color ASC, size ASC
    ");
    $statement->execute($productIds);

    return group_variants_by_product($statement->fetchAll());
}

function fetch_product_categories(): array
{
    $pdo = db();
    if ($pdo && db_has_table('products')) {
        try {
            return array_map(
                static fn(array $row): string => (string) $row['category'],
                $pdo->query('SELECT DISTINCT category FROM products ORDER BY category ASC')->fetchAll()
            );
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return [];
}

function fetch_products(?string $category = null, ?int $limit = null): array
{
    $pdo = db();
    $categories = fetch_product_categories();

    if ($pdo && db_has_table('products')) {
        try {
            $rows = fetch_product_rows_from_db($category, $limit);
            $imagesMap = fetch_product_images_map_from_db(array_map(static fn(array $row): int => (int) $row['id'], $rows));
            $products = array_map(static function (array $product) use ($imagesMap): array {
                return hydrate_product_summary($product, $imagesMap[(int) $product['id']] ?? []);
            }, $rows);

            return [
                'products' => $products,
                'categories' => $categories,
            ];
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return [
        'products' => [],
        'categories' => $categories,
    ];
}

function fetch_product_detail(int $id): ?array
{
    $pdo = db();

    if ($pdo && db_has_table('products')) {
        try {
            $statement = $pdo->prepare('SELECT id, name, price, description, image_url, category, created_at FROM products WHERE id = :id LIMIT 1');
            $statement->execute(['id' => $id]);
            $product = $statement->fetch();

            if (!$product) {
                return null;
            }

            $imagesMap = fetch_product_images_map_from_db([$id]);
            $variantsMap = fetch_product_variants_map_from_db([$id]);

            return hydrate_product_detail(
                $product,
                $imagesMap[$id] ?? [],
                $variantsMap[$id] ?? []
            );
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return null;
}

function fetch_size_chart_for_product(int $productId): array
{
    $pdo = db();

    if (!$pdo || !db_has_table('size_charts')) {
        return [
            'rows' => [],
            'notes' => [],
            'available' => false,
        ];
    }

    try {
        $statement = $pdo->prepare('
            SELECT id, product_id, size_label, chest, length, shoulder, notes
            FROM size_charts
            WHERE product_id = :product_id
            ORDER BY id ASC
        ');
        $statement->execute(['product_id' => $productId]);

        $rows = array_map(static function (array $row): array {
            return [
                'id' => (int) $row['id'],
                'product_id' => (int) $row['product_id'],
                'size_label' => trim((string) ($row['size_label'] ?? '')),
                'chest' => trim((string) ($row['chest'] ?? '')),
                'length' => trim((string) ($row['length'] ?? '')),
                'shoulder' => trim((string) ($row['shoulder'] ?? '')),
                'notes' => trim((string) ($row['notes'] ?? '')),
            ];
        }, $statement->fetchAll());

        usort($rows, static function (array $left, array $right): int {
            return [size_rank($left['size_label']), $left['size_label'], $left['id']]
                <=> [size_rank($right['size_label']), $right['size_label'], $right['id']];
        });

        $notes = [];

        foreach ($rows as $row) {
            $note = trim((string) ($row['notes'] ?? ''));
            if ($note !== '' && !in_array($note, $notes, true)) {
                $notes[] = $note;
            }
        }

        $rows = array_map(static function (array $row): array {
            unset($row['id'], $row['notes']);
            return $row;
        }, $rows);

        return [
            'rows' => $rows,
            'notes' => $notes,
            'available' => true,
        ];
    } catch (Throwable $exception) {
        api_log('size_chart.fetch_failed', [
            'product_id' => $productId,
            'error' => $exception->getMessage(),
        ]);

        return [
            'rows' => [],
            'notes' => [],
            'available' => false,
        ];
    }
}

function fetch_instagram_videos(): array
{
    $pdo = db();
    if ($pdo && db_has_table('instagram_videos')) {
        try {
            return $pdo
                ->query('SELECT id, product_name, video_url, poster_url, view_count, instagram_link, is_active, sort_order, created_at FROM instagram_videos WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC')
                ->fetchAll();
        } catch (Throwable $exception) {
            set_runtime_demo_mode();
        }
    }

    return [];
}
