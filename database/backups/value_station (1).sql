-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 08:17 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `value_station`
--

-- --------------------------------------------------------

--
-- Table structure for table `hero_slides`
--

CREATE TABLE `hero_slides` (
  `id` int(10) UNSIGNED NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `title` varchar(120) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `button_text` varchar(40) NOT NULL DEFAULT 'Shop Now',
  `redirect_link` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_slides`
--

INSERT INTO `hero_slides` (`id`, `image_url`, `title`, `subtitle`, `button_text`, `redirect_link`, `is_active`, `created_at`) VALUES
(11, '/value_S/assets/hero/IMG_4807.jpg', 'Your Collection', 'Discover timeless pieces designed for everyday luxury.', 'Shop Now', './index.php#shop', 1, '2026-04-30 08:23:20');

-- --------------------------------------------------------

--
-- Table structure for table `instagram_videos`
--

CREATE TABLE `instagram_videos` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(150) NOT NULL,
  `video_url` varchar(1024) NOT NULL,
  `poster_url` varchar(1024) DEFAULT NULL,
  `view_count` varchar(30) NOT NULL DEFAULT '0',
  `instagram_link` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `instagram_videos`
--

INSERT INTO `instagram_videos` (`id`, `product_name`, `video_url`, `poster_url`, `view_count`, `instagram_link`, `is_active`, `sort_order`, `created_at`) VALUES
(6, '', '/value_S/assets/uploads/instagram/reel1.mp4', '/value_S/assets/uploads/instagram/reel1.png', '24K', 'https://www.instagram.com/value_station2/', 1, 1, '2026-04-27 19:23:25'),
(7, '', '/value_S/assets/uploads/instagram/reel2.mp4', NULL, '2000', 'https://www.instagram.com/value_station2/', 1, 1, '2026-04-27 20:01:49'),
(8, '', '/value_S/assets/uploads/instagram/reel3.mp4', NULL, '20k', 'https://www.instagram.com/value_station2/', 1, 1, '2026-04-27 20:02:26'),
(9, '', '/value_S/assets/uploads/instagram/reel4.mp4', NULL, '20k', 'https://www.instagram.com/value_station2/', 1, 1, '2026-04-27 20:02:58'),
(10, '', '/value_S/assets/uploads/instagram/reel5.mp4', NULL, '20k', 'https://www.instagram.com/value_station2/', 1, 1, '2026-04-27 20:04:07'),
(11, 'Baggy JEANS', '/value_S/assets/uploads/instagram/reel6.mp4', NULL, '24K', 'https://www.instagram.com/value_station2/', 1, 1, '2026-05-03 05:51:15'),
(12, 'cropped T-shirts', '/value_S/assets/uploads/instagram/reel7.mp4', NULL, '24K', 'https://www.instagram.com/value_station2/', 1, 1, '2026-05-03 05:52:47');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text NOT NULL,
  `image_url` varchar(1024) NOT NULL DEFAULT '',
  `category` varchar(80) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image_url`, `category`, `created_at`) VALUES
(1, 'Essential Black Tee', 999.00, 'Soft cotton t-shirt with a clean everyday fit for easy daily styling.', 'assets/products/product1.jpg', 'T-Shirts', '2026-04-22 04:40:00'),
(2, 'Classic Oxford Shirt', 1499.00, 'A structured button-down shirt designed for polished casual wear.', 'assets/products/product2.jpg', 'Shirts', '2026-04-20 04:00:00'),
(3, 'Denim Utility Jacket', 2199.00, 'A versatile mid-weight jacket with durable stitching and a relaxed silhouette.', 'assets/products/product3.jpg', 'Jackets', '2026-04-18 06:45:00'),
(4, 'Cargo Street Pants', 1799.00, 'Comfortable cargo pants with practical pockets and an easy tapered finish.', 'assets/products/product4.jpg', 'Pants', '2026-04-16 08:30:00'),
(5, 'chicken chakana', 1999.00, 'desi style made by himanshu kholiya', 'assets/products/hero1.jpg', 'Hoodies', '2026-04-27 18:58:44');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `image_url` varchar(1024) NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image_url`, `is_primary`, `sort_order`, `created_at`) VALUES
(1, 1, 'assets/products/product1.jpg', 1, 1, '2026-04-27 02:54:43'),
(2, 2, 'assets/products/product2.jpg', 1, 1, '2026-04-27 02:54:43'),
(3, 3, 'assets/products/product3.jpg', 1, 1, '2026-04-27 02:54:43'),
(4, 4, 'assets/products/product4.jpg', 1, 1, '2026-04-27 02:54:43'),
(5, 5, 'assets/products/hero1.jpg', 1, 1, '2026-04-27 18:59:59');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `size` varchar(20) NOT NULL,
  `color` varchar(40) NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `size`, `color`, `stock`, `created_at`) VALUES
(1, 1, 'S', 'Black', 8, '2026-04-27 02:54:43'),
(2, 1, 'M', 'Black', 12, '2026-04-27 02:54:43'),
(3, 1, 'L', 'Black', 10, '2026-04-27 02:54:43'),
(4, 1, 'XL', 'Black', 6, '2026-04-27 02:54:43'),
(5, 2, 'S', 'White', 5, '2026-04-27 02:54:43'),
(6, 2, 'M', 'White', 9, '2026-04-27 02:54:43'),
(7, 2, 'L', 'White', 7, '2026-04-27 02:54:43'),
(8, 2, 'XL', 'White', 4, '2026-04-27 02:54:43'),
(9, 3, 'M', 'Blue', 4, '2026-04-27 02:54:43'),
(10, 3, 'L', 'Blue', 6, '2026-04-27 02:54:43'),
(11, 3, 'XL', 'Blue', 3, '2026-04-27 02:54:43'),
(12, 4, 'S', 'Olive', 7, '2026-04-27 02:54:43'),
(13, 4, 'M', 'Olive', 11, '2026-04-27 02:54:43'),
(14, 4, 'L', 'Olive', 8, '2026-04-27 02:54:43'),
(15, 4, 'XL', 'Olive', 5, '2026-04-27 02:54:43'),
(16, 5, 'S', '', 10, '2026-04-27 19:01:15'),
(17, 5, 'M', '', 12, '2026-04-27 19:01:15'),
(18, 5, 'L', '', 8, '2026-04-27 19:01:15'),
(19, 5, 'XL', '', 5, '2026-04-27 19:01:15');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `key_name` varchar(100) NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `key_name`, `value`, `created_at`, `updated_at`) VALUES
(1, 'return_policy', 'Returns are accepted within 7 days of delivery for unused items with original tags intact.\nFinal-sale items and worn garments cannot be returned.\nCustomers are responsible for return pickup charges unless the product arrives damaged.', '2026-04-25 15:09:34', '2026-04-25 15:09:34'),
(2, 'exchange_policy', 'Exchanges are available within 7 days of delivery, subject to stock.\nSize exchanges are prioritised for the same product and color combination.\nOnce the reverse pickup is quality checked, the replacement is dispatched.', '2026-04-25 15:09:34', '2026-04-25 15:09:34'),
(3, 'shipping_policy', 'Orders are reviewed on WhatsApp and dispatched within 24 to 48 working hours.\nMetro deliveries typically arrive in 2 to 4 business days.\nRemote zones may require an additional 2 to 3 days.', '2026-04-25 15:09:34', '2026-04-25 15:09:34'),
(4, 'about_text', 'VALUE STATION is a monochrome clothing label focused on premium silhouettes, clean proportions, and a quieter expression of luxury. Every piece is designed to move between daily wear and elevated styling without visual noise.', '2026-04-25 15:09:34', '2026-04-25 15:09:34'),
(5, 'store_locations', 'Visit VALUE STATION in Khatima for in-person shopping and assistance.\nValue Station, Khatima, Uttarakhand, India', '2026-04-25 15:09:34', '2026-04-27 17:30:41'),
(6, 'order_process', '1. Explore the collection and select your preferred size and color.\n2. Add items to the local cart or order directly from the product page.\n3. Complete the WhatsApp checkout form to confirm your order details.\n4. Our team verifies the selection and shares dispatch updates.', '2026-04-25 15:09:34', '2026-04-25 15:09:34'),
(7, 'contact_email', 'hello@valuestation.com', '2026-04-25 15:09:34', '2026-04-25 15:09:34'),
(8, 'contact_phone', '919458167330', '2026-04-25 15:09:34', '2026-04-28 17:00:05'),
(9, 'instagram_url', 'https://www.instagram.com/value_station2/', '2026-04-25 15:09:34', '2026-04-27 17:30:41'),
(10, 'whatsapp_number', '919458167330', '2026-04-25 15:09:34', '2026-04-28 16:56:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hero_slides`
--
ALTER TABLE `hero_slides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `instagram_videos`
--
ALTER TABLE `instagram_videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_instagram_videos_active` (`is_active`,`sort_order`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_images_product` (`product_id`),
  ADD KEY `idx_product_images_sort` (`product_id`,`sort_order`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_product_variant` (`product_id`,`size`,`color`),
  ADD KEY `idx_product_variants_lookup` (`product_id`,`color`,`size`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key_name` (`key_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hero_slides`
--
ALTER TABLE `hero_slides`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `instagram_videos`
--
ALTER TABLE `instagram_videos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
