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
    <title>VALUE STATION | Premium Essentials</title>
    <meta name="description" content="VALUE STATION is a premium monochrome clothing brand delivering luxury essentials through a modern, minimal storefront." />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600&family=Cormorant+Garamond:wght@500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="./assets/css/styles.css?v=<?= urlencode((string) filemtime(__DIR__ . '/assets/css/styles.css')); ?>" />
</head>
<body>
    <?php render_site_header(); ?>
    <?php render_site_sidebar(); ?>

    <main>
        <section class="hero-shell">
            <div class="container container--full">
                <div class="swiper hero-swiper" data-hero-swiper>
                    <div class="swiper-wrapper" data-hero-slides>
                        <div class="swiper-slide">
                            <article class="hero-slide hero-slide--placeholder">
                                <div class="hero-slide__media">
                                    <div class="hero-slide__placeholder"></div>
                                </div>
                                <div class="hero-slide__content">
                                    <p class="hero-slide__eyebrow">VALUE STATION</p>
                                    <h1 class="hero-slide__title">Premium monochrome essentials.</h1>
                                    <p class="hero-slide__copy">Loading the latest drop, hero campaign, and category spotlight.</p>
                                    <div class="hero-slide__actions">
                                        <a class="button" href="#shop">Shop Now</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="hero-pagination-wrap">
                        <div class="hero-pagination" data-hero-pagination></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="new-arrivals">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <div>
                        <p class="section-label">Latest Drop</p>
                        <h2 class="section-title">New Arrivals</h2>
                    </div>
                </div>

                <div class="slider-shell" data-reveal>
                    <div class="swiper product-swiper" data-arrivals-swiper>
                        <div class="swiper-wrapper" data-arrivals-track></div>
                    </div>

                    <div class="slider-actions">
                        <button class="slider-nav" type="button" aria-label="Previous product" data-arrivals-prev>
                            <?= site_icon('arrow-left'); ?>
                        </button>
                        <button class="slider-nav" type="button" aria-label="Next product" data-arrivals-next>
                            <?= site_icon('arrow-right'); ?>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="section section--shop" id="shop">
            <div class="container">
                <div class="section-heading" data-reveal>
                    <div>
                        <p class="section-label">Collection</p>
                        <h2 class="section-title">All Products</h2>
                    </div>
                </div>

                <div class="category-pills" data-category-filters></div>
                <div class="product-grid" data-product-grid></div>
            </div>
        </section>

        <section class="section" id="instagram">
            <div class="container">
                <div class="section-heading section-heading--center" data-reveal>
                    <h2 class="section-title">Our Instagram</h2>
                </div>

                <div class="slider-shell" data-reveal>
                    <div class="swiper instagram-swiper" data-instagram-swiper>
                        <div class="swiper-wrapper" data-instagram-track></div>
                    </div>

                    <div class="slider-actions">
                        <button class="slider-nav" type="button" aria-label="Previous instagram reel" data-instagram-prev>
                            <?= site_icon('arrow-left'); ?>
                        </button>
                        <button class="slider-nav" type="button" aria-label="Next instagram reel" data-instagram-next>
                            <?= site_icon('arrow-right'); ?>
                        </button>
                    </div>
                </div>
            </div>
         
        </section>
    </main>

    <?php render_cart_drawer(); ?>
    <?php render_policy_modal(); ?>
    <?php render_video_modal(); ?>
    <?php render_site_footer(); ?>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script type="module" src="./assets/js/home.js?v=<?= urlencode((string) filemtime(__DIR__ . '/assets/js/home.js')); ?>"></script>
</body>
</html>
