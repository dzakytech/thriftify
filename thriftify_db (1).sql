-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 22, 2026 at 03:47 PM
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
-- Database: `thriftify_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`) VALUES
(1, 'Oversized Tee'),
(2, 'Vintage'),
(3, 'Sneakers'),
(4, 'Hoodie'),
(5, 'Streetwear'),
(6, 'Accessories'),
(7, 'Y2K'),
(8, 'Jacket');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `status` enum('Pending','Paid','Shipped','Completed') DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `order_date`) VALUES
(1, 1, 20000.00, 'Completed', '2026-06-13 08:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 5, 1, 20000.00);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `condition_status` enum('Like New','Good','Fair') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `category_id`, `product_name`, `description`, `price`, `stock`, `image`, `condition_status`, `created_at`) VALUES
(1, 1, 7, 'Y2K Guitar Graphic Off-Shoulder Tee', 'Two-tone off-shoulder top with a bold guitar and \"together crazy\" graphic print. Grey shimmer fabric with black contrast hem and spaghetti strap detail.', 75000.00, 2, 'ovztee.jpg', 'Like New', '2026-06-13 08:29:52'),
(2, 1, 7, 'Y2K Layered Lace Sleeve Graphic Top', 'Layered top with a washed graphic print over a plaid underlayer. Features black lace flare sleeves and lace neckline trim for that perfect grunge-meets-romantic look.', 80000.00, 3, 'y2klsleeve.jpg', 'Like New', '2026-06-13 08:31:09'),
(3, 1, 6, 'Star Knit Earflap Beanie', 'Chunky hand-knit beanie with cat ear-style points and long braided ties ending in star charms. ', 35000.00, 2, 'beanie.jpg', 'Like New', '2026-06-13 08:32:05'),
(4, 1, 6, 'Y2K Rectangle Glasses', 'Bold deep red rectangular frames with silver scroll detail on the temples. Clear lenses, very early 2000s librarian meets indie girl aesthetic.', 45000.00, 3, 'glasses.jpg', 'Like New', '2026-06-13 08:33:03'),
(5, 1, 6, 'Star Charm Beaded Bracelet', 'Double-layer bracelet mixing pastel stone beads, marble-effect rounds, and star-shaped charms on a silver chain.', 20000.00, 3, 'bracelets.jpg', 'Like New', '2026-06-13 08:33:48'),
(6, 1, 3, 'American Eagle Y2K Floral Ballet Flats', 'Vintage American Eagle (AE) ballet flats in cream with an all-over ditsy floral print and brown satin bow detail at the toe. ', 120000.00, 3, 'cute.jpg', 'Like New', '2026-06-13 08:35:08'),
(7, 2, 8, 'Earth-Toned Distressed Floral Denim Jacket', 'A late 1990s to early 2000s (Y2K era) trucker-style denim jacket. It features an earthy, olive-brown to dark green acid-wash hue with intentional \"dirty wash\" sand/yellow distressing along the collar, hem, and cuffs.', 135000.00, 2, 'vj1.jpg', 'Like New', '2026-06-13 09:31:42'),
(8, 2, 8, '90s Whimsigoth Embroidered Denim Blazer', '\"Whimsigoth\" style casual blazer jacket made from soft, faded dark brown/charcoal denim cotton. It features a classic notched lapel, a single-button front closure, and two flapless horizontal welt pockets.', 140000.00, 2, 'vj2.jpg', 'Like New', '2026-06-13 09:33:12'),
(9, 2, 8, 'Penny Lane Fairy-Grunge Sequined Velvet Jacket', 'A vintage fairy-grunge or \"Penny Lane\" inspired cropped military-style jacket. Crafted from a rich, chocolate brown corduroy or velveteen fabric, it features a raw, frayed trim along the seams, cuffs, and standing mandarin collar.', 140000.00, 3, 'vj3.jpg', 'Like New', '2026-06-13 09:34:15'),
(10, 3, 3, 'Oakley Flesh ', 'Sepatu slip-on/sneaker retro ikonik khas era awal 2000-an dari Oakley yang dimodifikasi atau dirilis dalam edisi khusus bertema Western/Cowboy.', 400000.00, 2, 'snkr2.jpg', 'Like New', '2026-06-13 09:54:10'),
(11, 3, 3, 'Converse Chuck Taylor All Star ', 'Sepatu Converse Chuck Taylor model Mid-Top rilisan era 2000-an dengan fitur Double Upper (lapisan kerah ganda yang bisa dilipat).', 600000.00, 2, 'snkr3.jpg', 'Like New', '2026-06-13 09:55:29'),
(12, 3, 3, 'Converse Chuck Taylor All Star Multi-Strap', 'Sepatu Converse model high-top yang mengusung estetika Alternative/Punk/Goth khas akhir era 2000-an. Sepatu ini memadukan siluet Chuck Taylor klasik berbahan kanvas hitam dengan panel bermotif bintang abstrak berwarna abu-abu di area kerah atas dan samping jempol.', 1000000.00, 2, 'snkr4.jpg', 'Like New', '2026-06-13 09:56:33');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `review_text`, `created_at`) VALUES
(1, 1, 5, 5, 'gokil', '2026-06-22 13:08:57');

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

CREATE TABLE `sellers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `shop_name` varchar(100) DEFAULT NULL,
  `shop_description` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sellers`
--

INSERT INTO `sellers` (`id`, `user_id`, `shop_name`, `shop_description`, `profile_image`) VALUES
(1, 2, 'wearwyw', 'Curated thrift fashion for Gen Z', NULL),
(2, 4, 'urfavethrift', 'thrift faShIon', NULL),
(3, 10, 'thriftbyjju', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('buyer','seller','admin') DEFAULT 'buyer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `profile_image` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`, `profile_image`, `phone`) VALUES
(1, 'tata', 'tata@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', '2026-06-13 07:42:15', NULL, NULL),
(2, 'wearwyw', 'wearwyw@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', '2026-06-13 07:42:15', NULL, NULL),
(3, 'Admin Thriftify', 'admin@thriftify.com', 'admin123', 'admin', '2026-06-13 08:54:30', NULL, NULL),
(4, 'urfave', 'urfave@gmail.com', '$2y$10$ep8rANJ15UHFTeb7AIBIqOwa6gXNOZx/KLOa5v/xVepHK7z8mq9KC', 'seller', '2026-06-13 09:18:39', NULL, '0997658234'),
(5, 'sean', 'sean@gmail.com', '$2y$10$OsZd1jx37x8YkWOfxoClf.GIUuhrh/s3a015Uk2AW9KjxEFDsldju', 'buyer', '2026-06-13 09:40:04', NULL, '08123456789'),
(10, 'thriftbyjju', 'thriftbyjju@gmail.com', '$2y$10$B5skcl8teubI4zlQWkyo.OVK6wMPEUIPgPTR9BojjdaR7V0hgUET.', 'seller', '2026-06-13 09:51:56', NULL, '');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`) VALUES
(1, 3, 3),
(2, 1, 8),
(3, 1, 6);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seller_id` (`seller_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `carts_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`seller_id`) REFERENCES `sellers` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `sellers`
--
ALTER TABLE `sellers`
  ADD CONSTRAINT `sellers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
