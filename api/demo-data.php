<?php
declare(strict_types=1);

/**
 * ==========================================
 * DEMO DATA FUNCTION - demo_data()
 * ==========================================
 * This function returns sample/demo data for the entire e-commerce application.
 * It includes hero slides, products, variants, settings, and social media content.
 * 
 * Uses static caching to ensure the function only builds the data structure once,
 * improving performance on repeated calls.
 */

function demo_data(): array
{
    // ==========================================
    // STATIC CACHING SECTION
    // ==========================================
    // Stores the data in a static variable so it's only built once per page load
    // On subsequent calls, the cached data is returned immediately
    static $data = null;

    if ($data !== null) {
        return $data;
    }

    // ==========================================
    // HERO SLIDES SECTION
    // ==========================================
    // These are the banner/carousel slides that appear at the top of the homepage
    // Each slide contains:
    // - id: Unique identifier for the slide
    // - image_url: High-quality banner image from Unsplash
    // - title: Main heading text for the slide
    // - subtitle: Descriptive text about the product category
    // - button_text: Call-to-action button label (e.g., "Shop Now")
    // - redirect_link: URL the button directs to
    // - is_active: Whether this slide is currently displayed (1=yes, 0=no)
    // - created_at: When the slide was created
    
    $heroSlides = [
        [
            'id' => 1,
            'image_url' => 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=1800&q=80',
            'title' => 'All Products',
            'subtitle' => 'Quiet luxury essentials shaped through denim, heavyweight cotton, and refined athleisure.',
            'button_text' => 'Shop Now',
            'redirect_link' => './index.php#shop',
            'is_active' => 1,
            'created_at' => '2026-04-01 09:00:00',
        ],
        [
            'id' => 2,
            'image_url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=1800&q=80',
            'title' => 'Jeans',
            'subtitle' => 'Structured black denim with cleaner drape, sharper rises, and everyday movement.',
            'button_text' => 'Shop Now',
            'redirect_link' => './index.php?category=Jeans#shop',
            'is_active' => 1,
            'created_at' => '2026-04-02 09:00:00',
        ],
        [
            'id' => 3,
            'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=1800&q=80',
            'title' => 'T-Shirts',
            'subtitle' => 'Premium jersey silhouettes cut with weight, softness, and a luxury monochrome finish.',
            'button_text' => 'Shop Now',
            'redirect_link' => './index.php?category=T-Shirts#shop',
            'is_active' => 1,
            'created_at' => '2026-04-03 09:00:00',
        ],
        [
            'id' => 4,
            'image_url' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=1800&q=80',
            'title' => 'Trackpants',
            'subtitle' => 'Relaxed tailoring with elevated comfort, crisp topstitching, and understated utility.',
            'button_text' => 'Shop Now',
            'redirect_link' => './index.php?category=Trackpants#shop',
            'is_active' => 1,
            'created_at' => '2026-04-04 09:00:00',
        ],
    ];

    // ==========================================
    // PRODUCT CATALOG SECTION
    // ==========================================
    // Central product database with complete details for each item
    // Organized by product ID (1-8)
    // Each product contains:
    // - name: Product title shown to customers
    // - price: Cost in paisa/rupees
    // - description: Detailed product description
    // - category: Product type (Jeans, T-Shirts, Trackpants)
    // - created_at: Timestamp when product was added
    // - images: Array of product image URLs (first is primary/featured image)
    // - colors: Color variants available with size-wise stock levels
    //   Example: 'Black' => ['S' => 6, 'M' => 10] means 6 Small and 10 Medium in Black
    
    $productCatalog = [
        1 => [
            'name' => 'Noir Straight Jeans',
            'price' => 2890,
            'description' => 'Straight-leg premium denim built with a crisp black wash, balanced rise, and a clean hem for everyday luxury styling.',
            'category' => 'Jeans',
            'created_at' => '2026-04-22 10:10:00',
            'images' => [
                'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Black' => ['S' => 6, 'M' => 10, 'L' => 8, 'XL' => 5],
                'Graphite' => ['S' => 4, 'M' => 7, 'L' => 6, 'XL' => 3],
            ],
        ],
        2 => [
            'name' => 'Washed Black Wide Jeans',
            'price' => 3290,
            'description' => 'A wider silhouette with soft structure and a faded charcoal finish, designed to sit effortlessly with premium staples.',
            'category' => 'Jeans',
            'created_at' => '2026-04-20 09:30:00',
            'images' => [
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Black' => ['S' => 5, 'M' => 8, 'L' => 7, 'XL' => 4],
                'Charcoal' => ['S' => 3, 'M' => 6, 'L' => 5, 'XL' => 2],
            ],
        ],
        3 => [
            'name' => 'Selvedge Taper Jeans',
            'price' => 3490,
            'description' => 'Premium taper denim with a sharper cuff, refined rise, and deep monochrome texture for a more tailored finish.',
            'category' => 'Jeans',
            'created_at' => '2026-04-18 12:15:00',
            'images' => [
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Jet Black' => ['S' => 5, 'M' => 7, 'L' => 7, 'XL' => 4],
                'Graphite' => ['S' => 3, 'M' => 5, 'L' => 4, 'XL' => 2],
            ],
        ],
        4 => [
            'name' => 'Signature Heavy Tee',
            'price' => 1490,
            'description' => 'A dense heavyweight t-shirt with a clean rib collar, premium hand feel, and slightly boxy luxury proportions.',
            'category' => 'T-Shirts',
            'created_at' => '2026-04-16 14:00:00',
            'images' => [
                'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Black' => ['S' => 12, 'M' => 16, 'L' => 14, 'XL' => 9],
                'Off White' => ['S' => 8, 'M' => 10, 'L' => 9, 'XL' => 5],
            ],
        ],
        5 => [
            'name' => 'Monogram Box Tee',
            'price' => 1690,
            'description' => 'Relaxed box-fit jersey finished with subtle monogram placement, built for premium layering and clean contrast.',
            'category' => 'T-Shirts',
            'created_at' => '2026-04-14 11:50:00',
            'images' => [
                'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1495385794356-15371f348c31?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'White' => ['S' => 10, 'M' => 12, 'L' => 11, 'XL' => 7],
                'Black' => ['S' => 9, 'M' => 13, 'L' => 12, 'XL' => 8],
            ],
        ],
        6 => [
            'name' => 'Contrast Hem Tee',
            'price' => 1790,
            'description' => 'Soft premium tee with tonal contrast detailing and a longer hem line that sharpens simple monochrome outfits.',
            'category' => 'T-Shirts',
            'created_at' => '2026-04-12 15:05:00',
            'images' => [
                'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Black' => ['S' => 11, 'M' => 14, 'L' => 12, 'XL' => 7],
                'Stone' => ['S' => 6, 'M' => 8, 'L' => 8, 'XL' => 4],
            ],
        ],
        7 => [
            'name' => 'Tailored Trackpants',
            'price' => 2490,
            'description' => 'Clean trackpants with pleated shape, tapered ankle, and premium drape that bridges tailoring and lounge.',
            'category' => 'Trackpants',
            'created_at' => '2026-04-10 13:20:00',
            'images' => [
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1496747611176-843222e1e57c?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Jet Black' => ['S' => 7, 'M' => 9, 'L' => 8, 'XL' => 5],
                'Charcoal' => ['S' => 5, 'M' => 7, 'L' => 6, 'XL' => 3],
            ],
        ],
        8 => [
            'name' => 'Studio Jogger',
            'price' => 2290,
            'description' => 'Relaxed jogger with a smooth technical finish, clean waistband, and tonal detailing built for elevated off-duty wear.',
            'category' => 'Trackpants',
            'created_at' => '2026-04-08 16:40:00',
            'images' => [
                'https://images.unsplash.com/photo-1495385794356-15371f348c31?auto=format&fit=crop&w=900&q=80',
                'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=900&q=80',
            ],
            'colors' => [
                'Black' => ['S' => 8, 'M' => 10, 'L' => 9, 'XL' => 6],
                'Midnight Grey' => ['S' => 4, 'M' => 6, 'L' => 5, 'XL' => 3],
            ],
        ],
    ];

    // ==========================================
    // DATA TRANSFORMATION SECTION
    // ==========================================
    // Convert the product catalog into normalized database-like arrays
    // This separates products, images, and variants into different arrays
    // as they would be in separate database tables
    
    $products = [];              // Will hold basic product info (id, name, price, etc.)
    $productImages = [];         // Will hold all images linked to products
    $productVariants = [];       // Will hold all color/size/stock combinations
    $imageId = 1;                // Counter for unique image IDs
    $variantId = 1;              // Counter for unique variant IDs

    foreach ($productCatalog as $id => $product) {
        // ==========================================
        // PRODUCTS ARRAY - Build basic product records
        // ==========================================
        // Extract core product info without images and variants
        // This is what would appear in the main products table
        
        $products[] = [
            'id' => $id,
            'name' => $product['name'],
            'price' => $product['price'],
            'description' => $product['description'],
            'category' => $product['category'],
            'created_at' => $product['created_at'],
        ];

        // ==========================================
        // PRODUCT IMAGES ARRAY - Process all product images
        // ==========================================
        // Convert images from the catalog into separate records
        // Each image gets:
        // - Unique ID
        // - Product ID it belongs to
        // - Image URL
        // - is_primary flag (1 for first image, 0 for others)
        // - Sort order to maintain display sequence
        
        foreach ($product['images'] as $index => $imageUrl) {
            $productImages[] = [
                'id' => $imageId++,
                'product_id' => $id,
                'image_url' => $imageUrl,
                'is_primary' => $index === 0 ? 1 : 0,
                'sort_order' => $index + 1,
            ];
        }

        // ==========================================
        // PRODUCT VARIANTS ARRAY - Process all color/size combinations
        // ==========================================
        // Create individual records for each color-size combination
        // This represents the actual inventory/stock levels
        // For example, product 1 in Black-Small generates one variant record
        // Each variant has:
        // - Unique ID
        // - Product ID it belongs to
        // - Size (S, M, L, XL)
        // - Color name
        // - Current stock quantity
        
        foreach ($product['colors'] as $color => $stocks) {
            foreach ($stocks as $size => $stock) {
                $productVariants[] = [
                    'id' => $variantId++,
                    'product_id' => $id,
                    'size' => $size,
                    'color' => $color,
                    'stock' => $stock,
                ];
            }
        }
    }

    // ==========================================
    // SITE SETTINGS SECTION
    // ==========================================
    // Configuration and static content for the website
    // Used for displaying policies, contact info, and branding text
    // Contains:
    // - Policies: Return, exchange, and shipping information
    // - About text: Brand story and values
    // - Contact details: Email, phone, WhatsApp
    // - Social links: Instagram URL
    // - Order process: Steps customers should follow
    // This data typically displays in footer, FAQ, or policy pages
    
    $siteSettings = [
        'return_policy' => "Returns are accepted within 7 days of delivery for unused items with original tags intact.\nFinal-sale items and worn garments cannot be returned.\nCustomers are responsible for return pickup charges unless the product arrives damaged.",
        'exchange_policy' => "Exchanges are available within 7 days of delivery, subject to stock.\nSize exchanges are prioritised for the same product and color combination.\nOnce the reverse pickup is quality checked, the replacement is dispatched.",
        'shipping_policy' => "Orders are reviewed on WhatsApp and dispatched within 24 to 48 working hours.\nMetro deliveries typically arrive in 2 to 4 business days.\nRemote zones may require an additional 2 to 3 days.",
        'about_text' => "VALUE STATION is a monochrome clothing label focused on premium silhouettes, clean proportions, and a quieter expression of luxury. Every piece is designed to move between daily wear and elevated styling without visual noise.",
        'store_locations' => "Visit VALUE STATION in Khatima for in-person shopping and assistance.\nValue Station, Khatima, Uttarakhand, India",
        'order_process' => "1. Explore the collection and select your preferred size and color.\n2. Add items to the local cart or order directly from the product page.\n3. Complete the WhatsApp checkout form to confirm your order details.\n4. Our team verifies the selection and shares dispatch updates.",
        'contact_email' => 'hello@valuestation.com',
        'contact_phone' => '+91 98765 43210',
        'instagram_url' => 'https://www.instagram.com/value_station2/',
        'whatsapp_number' => '916398854475',
    ];

    // ==========================================
    // INSTAGRAM VIDEOS SECTION
    // ==========================================
    // Social media content featuring products
    // Each video represents promotional content linked to a product
    // Used to display Instagram-style product reels on the homepage
    // Contains:
    // - id: Unique video ID
    // - product_name: Product being showcased
    // - video_url: Link to the actual video file
    // - poster_url: Thumbnail/preview image
    // - view_count: Display engagement metric
    // - instagram_link: Link to Instagram post
    // - is_active: Whether video should be displayed (1=yes, 0=no)
    // - sort_order: Display sequence on the page
    // - created_at: When video was added
    
    $instagramVideos = [
        [
            'id' => 1,
            'product_name' => 'Noir Straight Jeans',
            'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-young-woman-in-a-town-street-3452-large.mp4',
            'poster_url' => $productCatalog[1]['images'][0],
            'view_count' => '124K',
            'instagram_link' => 'https://www.instagram.com/value_station2/',
            'is_active' => 1,
            'sort_order' => 1,
            'created_at' => '2026-04-10 09:00:00',
        ],
        [
            'id' => 2,
            'product_name' => 'Signature Heavy Tee',
            'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-fashion-model-walking-in-the-city-2273-large.mp4',
            'poster_url' => $productCatalog[4]['images'][0],
            'view_count' => '98K',
            'instagram_link' => 'https://www.instagram.com/value_station2/',
            'is_active' => 1,
            'sort_order' => 2,
            'created_at' => '2026-04-11 09:00:00',
        ],
        [
            'id' => 3,
            'product_name' => 'Tailored Trackpants',
            'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-woman-modeling-clothes-in-a-studio-1516-large.mp4',
            'poster_url' => $productCatalog[7]['images'][0],
            'view_count' => '142K',
            'instagram_link' => 'https://www.instagram.com/value_station2/',
            'is_active' => 1,
            'sort_order' => 3,
            'created_at' => '2026-04-12 09:00:00',
        ],
        [
            'id' => 4,
            'product_name' => 'Monogram Box Tee',
            'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-urban-woman-adjusting-her-jacket-4639-large.mp4',
            'poster_url' => $productCatalog[5]['images'][0],
            'view_count' => '116K',
            'instagram_link' => 'https://www.instagram.com/value_station2/',
            'is_active' => 1,
            'sort_order' => 4,
            'created_at' => '2026-04-13 09:00:00',
        ],
        [
            'id' => 5,
            'product_name' => 'Studio Jogger',
            'video_url' => 'https://assets.mixkit.co/videos/preview/mixkit-woman-in-a-city-wearing-a-black-coat-4386-large.mp4',
            'poster_url' => $productCatalog[8]['images'][0],
            'view_count' => '88K',
            'instagram_link' => 'https://www.instagram.com/value_station2/',
            'is_active' => 1,
            'sort_order' => 5,
            'created_at' => '2026-04-14 09:00:00',
        ],
    ];

    // ==========================================
    // DATA ASSEMBLY SECTION - Combine all data
    // ==========================================
    // Bundle all prepared data arrays into one master array
    // This final structure matches the database schema and is returned to calling code
    // Keys represent different data types/tables:
    // - hero_slides: Homepage banner carousel
    // - products: Product listings
    // - product_images: Product image references
    // - product_variants: Inventory/stock information
    // - site_settings: Configuration and static text
    // - instagram_videos: Social media content
    
    $data = [
        'hero_slides' => $heroSlides,
        'products' => $products,
        'product_images' => $productImages,
        'product_variants' => $productVariants,
        'site_settings' => $siteSettings,
        'instagram_videos' => $instagramVideos,
    ];

    // ==========================================
    // RETURN SECTION
    // ==========================================
    // Return the complete data structure
    // The data is cached in the static variable so subsequent calls don't rebuild it
    
    return $data;
}
