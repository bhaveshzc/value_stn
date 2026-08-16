<?php
declare(strict_types=1);

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self' https://fonts.googleapis.com https://cdn.jsdelivr.net; font-src 'self' data: https://fonts.gstatic.com; img-src 'self' data: https:; media-src 'self' https:; connect-src 'self' https://cdn.jsdelivr.net; frame-src 'self' https://www.instagram.com https://www.youtube.com; object-src 'none'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests;");

require_once __DIR__ . '/includes/site-shell.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>VALUE STATION | Product Details</title>
    <meta name="description" content="Explore premium product details, gallery images, and size and color variants for VALUE STATION." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="./assets/css/styles.css?v=<?= urlencode((string) filemtime(__DIR__ . '/assets/css/styles.css')); ?>" />
</head>
<body>
    <?php render_site_header(); ?>
    <?php render_site_sidebar(); ?>

    <main class="product-page">
        <section class="section section--product">
            <div class="container">
                <nav class="breadcrumbs" aria-label="Breadcrumb" data-product-breadcrumbs>
                    <a href="./index.php">Home</a>
                    <span>/</span>
                    <a href="./index.php#shop">Shop</a>
                    <span>/</span>
                    <span>Product</span>
                </nav>

                <div class="product-detail">
                    <section class="gallery-stack" data-reveal>
                        <div class="gallery-main">
                            <img alt="Product image" loading="eager" data-product-main-image />
                        </div>
                        <div class="thumbnail-list" data-product-thumbnails></div>
                    </section>

                    <section class="product-summary" data-product-view data-reveal>
                        <p class="product-summary__eyebrow" data-product-category>Loading category</p>
                        <h1 class="product-summary__title" data-product-name>Loading product</h1>
                        <p class="product-summary__price" data-product-price>&#8377;0</p>
                        <p class="product-summary__description" data-product-description>
                            Pulling product details, imagery, and variant combinations from the API.
                        </p>

                        <div class="option-group">
                            <div class="option-group__header">
                                <span class="option-group__title">
                                    <span>Size</span>
                                    <button class="size-guide-btn" type="button" data-size-guide-trigger>Size Guide</button>
                                </span>
                                <span class="option-group__hint">Required</span>
                            </div>
                            <div class="option-list" data-size-options></div>
                        </div>

                        <div class="option-group">
                            <div class="option-group__header">
                                <span>Color</span>
                                <span class="option-group__hint">Required</span>
                            </div>
                            <div class="option-list" data-color-options></div>
                        </div>

                        <p class="selection-note" data-selection-note>Please select a size and color before continuing.</p>

                        <div class="purchase-stack">
                            <button class="button" type="button" data-add-to-cart>Add to Cart</button>
                            <button class="button button--whatsapp" type="button" data-order-whatsapp>
                                <span class="button__icon" aria-hidden="true"><?= site_icon('whatsapp'); ?></span>
                                <span>Buy on WhatsApp</span>
                            </button>
                        </div>

                        <div class="utility-row">
                            <span class="mini-copy">Cart state is saved locally in your browser.</span>
                        </div>

                    </section>
                </div>
            </div>
        </section>
    </main>

    <?php render_cart_drawer(); ?>
    <?php render_policy_modal(); ?>
    <?php render_product_order_modal(); ?>
    <?php render_size_chart_modal(); ?>
    <?php render_site_footer(); ?>

    <script type="module" src="./assets/js/product.js"></script>
    <script type="module" src="./assets/js/product-size-chart.js"></script>
</body>
</html>
