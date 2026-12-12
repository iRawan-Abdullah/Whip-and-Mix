CREATE DATABASE IF NOT EXISTS `cakeshop_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cakeshop_db`;

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` text NOT NULL,
  `price` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci AUTO_INCREMENT=25;

INSERT IGNORE INTO `products` (`id`, `name`, `description`, `image`, `price`) VALUES
(19, 'Vanilla Cake', 'A timeless favorite with a light, fluffy texture and rich vanilla flavor.', '1716065123_vanilla.jpeg', 400),
(20, 'Chocolate Cake', 'Indulgent and moist, made with the finest cocoa for a deep chocolate taste.', '1716065155_choc.jpg', 556),
(21, 'Red Velvet Cake', 'A luxurious, velvety cake with a hint of cocoa and a striking red hue.', '1716065212_velvet.jpeg', 875),
(22, 'Strawberry Shortcake', 'Layers of tender sponge cake with fresh strawberries and whipped cream.', '1716065244_straw.jpeg', 654),
(23, 'Mango Passionfruit Cake', 'Tropical flavors of mango and passionfruit in a light, airy cake.', '1716065275_images.jpeg', 744),
(24, 'Pineapple Upside-Down Cake', 'Sweet caramelized pineapple slices atop a buttery, golden cake.', '1716065326_sa.jpeg', 532);

CREATE TABLE IF NOT EXISTS `customers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_customers_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int unsigned NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `phone` varchar(24) NOT NULL,
  `delivery_method` enum('pickup','delivery') NOT NULL DEFAULT 'pickup',
  `delivery_address` text NULL,
  `requested_date` date DEFAULT NULL,
  `instructions` text NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','preparing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `placed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_order_customer` (`customer_id`),
  CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `cake_note` text NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
