-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 30, 2024 at 09:38 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `project`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `order_id` int NOT NULL AUTO_INCREMENT,
  `order_cost` decimal(8,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int NOT NULL,
  `user_phone` int NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(1, 6790.00, 'on_hold', 1, 123456, 'Paris', 'Paris', '2024-06-29 13:03:16'),
(2, 15440.00, 'on_hold', 1, 789456, 'london', 'london', '2024-06-29 13:04:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `item_id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(8,2) NOT NULL,
  `user_id` int NOT NULL,
  `order_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`item_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `user_id`, `order_date`) VALUES
(1, 3, '12', 'vivienne westwood Mayfair bas relief pendant', 'images/vivienne westwood Mayfair bas relief pendant.jpg', 150.00, 1, '2024-06-29 13:30:44'),
(2, 3, '1', 'DIOR SHORT BLAZER DRESS', 'images/dior Short Blazer Dress.jpg', 5650.00, 1, '2024-06-29 13:30:44'),
(3, 3, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-29 13:30:44'),
(4, 3, '9', 'louis vuitton keepall bandoulière 45', 'images/louis-vuitton-keepall-bandoulière-45.jpg', 5650.00, 1, '2024-06-29 13:30:44'),
(5, 4, '12', 'vivienne westwood Mayfair bas relief pendant', 'images/vivienne westwood Mayfair bas relief pendant.jpg', 150.00, 1, '2024-06-29 14:00:52'),
(6, 4, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-29 14:00:52'),
(7, 5, '12', 'vivienne westwood Mayfair bas relief pendant', 'images/vivienne westwood Mayfair bas relief pendant.jpg', 150.00, 1, '2024-06-29 14:01:13'),
(8, 5, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-29 14:01:13'),
(9, 6, '12', 'vivienne westwood Mayfair bas relief pendant', 'images/vivienne westwood Mayfair bas relief pendant.jpg', 150.00, 1, '2024-06-29 14:07:21'),
(10, 6, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-29 14:07:21'),
(11, 7, '12', 'vivienne westwood Mayfair bas relief pendant', 'images/vivienne westwood Mayfair bas relief pendant.jpg', 150.00, 1, '2024-06-29 14:08:44'),
(12, 7, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-29 14:08:44'),
(13, 8, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-30 13:19:12'),
(14, 9, '2', 'Louis Vuitton double stripe draped blouse', 'images/louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00, 1, '2024-06-30 14:21:13');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `product_id` int NOT NULL AUTO_INCREMENT,
  `product_name` varchar(200) NOT NULL,
  `product_category` varchar(108) NOT NULL,
  `product_description` varchar(500) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_image2` varchar(255) DEFAULT NULL,
  `product_image3` varchar(255) DEFAULT NULL,
  `product_price` decimal(6,2) NOT NULL,
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_description`, `product_image`, `product_image2`, `product_image3`, `product_price`) VALUES
(1, 'DIOR SHORT BLAZER DRESS', 'clothes', 'Black Wool And Silk<br>Size: L / 14 - 16 (US)', 'dior Short Blazer Dress.jpg', 'dior Short Blazer Dressback.jpg', 'dior Short Blazer Dressbutton.jpg', 5650.00),
(2, 'Louis Vuitton double stripe draped blouse', 'clothes', '', 'louis-vuitton-double-stripe-draped-blouse.jpg', 'louis-vuitton-double-stripe-draped-blouse.jpg', 'louis-vuitton-double-stripe-draped-blouse.jpg', 3000.00),
(3, 'Louis Vuitton fitted waist zip-up jacket', 'clothes', '', 'louis-vuitton-fitted-waist-zip-up-jacket.jpg', 'louis-vuitton-fitted-waist-zip-up-jacket.jpg', 'louis-vuitton-fitted-waist-zip-up-jacket.jpg', 2900.00),
(4, 'Louis Vuitton flower patch bomber jacket', 'clothes', '', 'louis-vuitton Flower Patch Bomber Jacket.jpg', 'louis-vuitton Flower Patch Bomber Jacket.jpg', 'louis-vuitton Flower Patch Bomber Jacket.jpg', 3500.00),
(5, 'Chanel Calfskin & Gold-Tone Metal hobo handbag', 'bags', '', 'Calfskin & Gold-Tone Metal hobo handbag.jpg', 'Calfskin & Gold-Tone Metal hobo handbag.jpg', 'Calfskin & Gold-Tone Metal hobo handbag.jpg', 5400.00),
(6, 'Prada Re-Edition 1978 small Re-Nylon backpack', 'bags', '', 'Prada Re-Edition 1978 small Re-Nylon backpack.jpg', 'Prada Re-Edition 1978 small Re-Nylon backpack.jpg', 'Prada Re-Edition 1978 small Re-Nylon backpack.jpg', 1750.00),
(7, 'YSL red hobo handbag', 'bags', '', 'YSL red hobo handbagn.jpg', 'YSL red hobo handbagn.jpg', 'YSL red hobo handbagn.jpg', 2300.00),
(8, 'coach Tabby Crossbody Wristlet With Pillow Quilting', 'bags', '', 'coach Tabby Crossbody Wristlet With Pillow Quilting.jpg', 'coach Tabby Crossbody Wristlet With Pillow Quilting.jpg', 'coach Tabby Crossbody Wristlet With Pillow Quilting.jpg', 1000.00),
(9, 'louis vuitton keepall bandoulière 45', 'bags', '', 'louis-vuitton-keepall-bandoulière-45.jpg', 'louis-vuitton-keepall-bandoulière-45.jpg', 'louis-vuitton-keepall-bandoulière-45.jpg', 5650.00),
(10, 'Dior D-Bobby Toile de Jouy Soleil Small Brim Bucket Hat', 'accessories', '', 'D-Bobby Toile de Jouy Soleil Small Brim Bucket Hat.jpg', 'D-Bobby Toile de Jouy Soleil Small Brim Bucket Hat.jpg', 'D-Bobby Toile de Jouy Soleil Small Brim Bucket Hat.jpg', 990.00),
(11, 'prada Sunglasses with Gradient iris lenses', 'accessories', '', 'prada Sunglasses with Gradient iris lenses.jpg', 'prada Sunglasses with Gradient iris lenses.jpg', 'prada Sunglasses with Gradient iris lenses.jpg', 575.00),
(12, 'vivienne westwood Mayfair bas relief pendant', 'accessories', '', 'vivienne westwood Mayfair bas relief pendant.jpg', 'vivienne westwood Mayfair bas relief pendant.jpg', 'vivienne westwood Mayfair bas relief pendant.jpg', 150.00),
(13, 'Gucci GG MARMONT THIN BELT', 'accessories', '', 'Gucci GG MARMONT THIN BELT.jpg', 'Gucci GG MARMONT THIN BELT.jpg', 'Gucci GG MARMONT THIN BELT.jpg', 490.00),
(14, 'burberry Cashmere Blend Gloves', 'accessories', '', 'burberry Cashmere Blend Gloves.jpg', 'burberry Cashmere Blend Gloves.jpg', 'burberry Cashmere Blend Gloves.jpg', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `user_name` varchar(108) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `user_password` varchar(100) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `UX_Constraint` (`user_email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`) VALUES
(4, 'Colin', 'colin@gmail.com', '75f34b5502bec3c609734fdf4d37fa5c'),
(5, 'akmal', 'mhakmala7@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759'),
(6, 'emma', 'emma@gmail.com', 'fcea920f7412b5da7be0cf42b8c93759');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
