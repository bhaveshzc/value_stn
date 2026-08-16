CREATE TABLE IF NOT EXISTS `size_charts` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT(10) UNSIGNED NOT NULL,
  `size_label` VARCHAR(10) NOT NULL,
  `chest` VARCHAR(10) NOT NULL,
  `length` VARCHAR(10) NOT NULL,
  `shoulder` VARCHAR(10) NULL,
  `notes` TEXT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_size_charts_product` (`product_id`),
  KEY `idx_size_charts_lookup` (`product_id`, `size_label`),
  CONSTRAINT `fk_size_charts_product`
    FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Example insert statements:
-- INSERT INTO size_charts (product_id, size_label, chest, length)
-- VALUES
-- (1, 'S', '38', '26'),
-- (1, 'M', '40', '27'),
-- (1, 'L', '42', '28'),
-- (1, 'XL', '44', '29');

-- Example update statement:
-- UPDATE size_charts
-- SET chest = '41'
-- WHERE product_id = 1 AND size_label = 'M';
