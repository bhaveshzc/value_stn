-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 08:15 PM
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
(6, '', '/value_S/assets/uploads/instagram/reel1.mp4', '', '24K', 'https://www.instagram.com/value_station2/', 1, 1, '2026-04-27 19:23:25'),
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
(7, 'Cropped Pink washed T-shirt', 1099.00, 'Crafted for everyday comfort with a refined edge, this washed t-shirt delivers a naturally faded look that feels as good as it looks. The soft-touch fabric and relaxed fit make it perfect for daily wear while maintaining a premium aesthetic.\r\n\r\nEach piece is uniquely washed, giving it a subtle vintage character that stands out without trying too hard.\r\n\r\nFor complete product details, sizing guidance, and availability, connect with us on WhatsApp. Our team will assist you personally and guide you through the ordering process mentioned in the footer.\r\n\r\nReturns and exchanges are handled directly through WhatsApp support to ensure a smooth and quick experience.', '/assets/products/product_1_fs.png', 'T-Shirts', '2026-05-03 07:37:32'),
(8, 'Cropped Black washed T-shirt\r\n', 1099.00, 'Crafted for everyday comfort with a refined edge, this washed t-shirt delivers a naturally faded look that feels as good as it looks. The soft-touch fabric and relaxed fit make it perfect for daily wear while maintaining a premium aesthetic.\r\n\r\nEach piece is uniquely washed, giving it a subtle vintage character that stands out without trying too hard.\r\n\r\nFor complete product details, sizing guidance, and availability, connect with us on WhatsApp. Our team will assist you personally and guide you through the ordering process mentioned in the footer.\r\n\r\nReturns and exchanges are handled directly through WhatsApp support to ensure a smooth and quick experience.', '/assets/products/product_2_fs.png', 'T-Shirts', '2026-05-03 07:56:29'),
(9, 'boxy fit jersey', 1099.00, 'Boxy fit jersey', '/assets/products/product_3_fs.png', 'Jersey', '2026-05-03 07:56:29'),
(10, 'Cropped Blue washed T-shirt\r\n', 1099.00, 'Crafted for everyday comfort with a refined edge, this washed t-shirt delivers a naturally faded look that feels as good as it looks. The soft-touch fabric and relaxed fit make it perfect for daily wear while maintaining a premium aesthetic.\r\n\r\nEach piece is uniquely washed, giving it a subtle vintage character that stands out without trying too hard.\r\n\r\nFor complete product details, sizing guidance, and availability, connect with us on WhatsApp. Our team will assist you personally and guide you through the ordering process mentioned in the footer.\r\n\r\nReturns and exchanges are handled directly through WhatsApp support to ensure a smooth and quick experience.', '/assets/products/product_4_fs.png', 'T-Shirts', '2026-05-03 07:56:29'),
(11, 'Cropped Red washed T-shirt\r\n', 1099.00, 'Crafted for everyday comfort with a refined edge, this washed t-shirt delivers a naturally faded look that feels as good as it looks. The soft-touch fabric and relaxed fit make it perfect for daily wear while maintaining a premium aesthetic.\r\n\r\nEach piece is uniquely washed, giving it a subtle vintage character that stands out without trying too hard.\r\n\r\nFor complete product details, sizing guidance, and availability, connect with us on WhatsApp. Our team will assist you personally and guide you through the ordering process mentioned in the footer.\r\n\r\nReturns and exchanges are handled directly through WhatsApp support to ensure a smooth and quick experience.', '/assets/products/product_5_fs.png', 'T-Shirts', '2026-05-03 07:56:29');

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
(14, 7, '/assets/products/product_1_fs.png', 1, 1, '2026-05-03 07:40:50'),
(15, 7, '/assets/products/product_1_bs.png', 0, 2, '2026-05-03 07:41:42'),
(16, 8, '/assets/products/product_2_fs.png', 1, 1, '2026-05-03 07:56:29'),
(17, 8, '/assets/products/product_2_bs.png', 0, 2, '2026-05-03 07:56:29'),
(18, 9, '/assets/products/product_3_fs.png', 1, 1, '2026-05-03 07:56:29'),
(19, 9, '/assets/products/product_3_bs.png', 0, 2, '2026-05-03 07:56:29'),
(20, 10, '/assets/products/product_4_fs.png', 1, 1, '2026-05-03 07:56:29'),
(21, 10, '/assets/products/product_4_bs.png', 0, 2, '2026-05-03 07:56:29'),
(22, 11, '/assets/products/product_5_fs.png', 1, 1, '2026-05-03 07:56:29');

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
(29, 7, 'M', 'Washed Pink', 12, '2026-05-03 07:39:14'),
(30, 7, 'L', 'Washed Pink', 8, '2026-05-03 07:39:14'),
(31, 7, 'XL', 'Washed Pink', 5, '2026-05-03 07:39:14'),
(38, 8, 'M', 'Washed Black', 120, '2026-05-03 13:21:21'),
(39, 8, 'L', 'Washed Black', 800, '2026-05-03 13:21:21'),
(40, 8, 'XL', 'Washed Black', 500, '2026-05-03 13:21:21'),
(41, 10, 'M', 'Washed Blue', 120, '2026-05-03 13:22:18'),
(42, 10, 'L', 'Washed Blue', 800, '2026-05-03 13:22:18'),
(43, 10, 'XL', 'Washed Blue', 500, '2026-05-03 13:22:18'),
(50, 11, 'M', 'Washed red ', 120, '2026-05-03 17:36:05'),
(51, 11, 'L', 'Washed red ', 100, '2026-05-03 17:36:05'),
(52, 11, 'XL', 'Washed red ', 100, '2026-05-03 17:36:05'),
(53, 9, 'S', 'Black', 100, '2026-05-03 17:44:58'),
(54, 9, 'M', 'Black', 120, '2026-05-03 17:44:58'),
(55, 9, 'L', 'Black', 80, '2026-05-03 17:44:58'),
(56, 9, 'XL', 'Black', 50, '2026-05-03 17:44:58');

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

-- --------------------------------------------------------

--
-- Table structure for table `size_charts`
--

CREATE TABLE `size_charts` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `size_label` varchar(10) NOT NULL,
  `chest` varchar(10) NOT NULL,
  `length` varchar(10) NOT NULL,
  `shoulder` varchar(10) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `size_charts`
--

INSERT INTO `size_charts` (`id`, `product_id`, `size_label`, `chest`, `length`, `shoulder`, `notes`, `created_at`) VALUES
(1, 11, 'S', '38', '26', '17', NULL, '2026-05-03 17:58:55'),
(2, 11, 'M', '40', '27', '18', NULL, '2026-05-03 17:58:55'),
(3, 11, 'L', '42', '28', '19', NULL, '2026-05-03 17:58:55'),
(4, 11, 'XL', '44', '29', '20', NULL, '2026-05-03 17:58:55');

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
-- Indexes for table `size_charts`
--
ALTER TABLE `size_charts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_size_charts_product` (`product_id`),
  ADD KEY `idx_size_charts_lookup` (`product_id`,`size_label`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `size_charts`
--
ALTER TABLE `size_charts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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

--
-- Constraints for table `size_charts`
--
ALTER TABLE `size_charts`
  ADD CONSTRAINT `fk_size_charts_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
