-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Aug 03, 2026 at 06:19 PM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `qwiksy_db`
--
CREATE DATABASE IF NOT EXISTS `qwiksy_db` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `qwiksy_db`;

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE IF NOT EXISTS `address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `user_id`, `full_name`, `mobile`, `address`, `city`, `pincode`) VALUES
(1, 1, 'Demo Customer', '9000000000', 'V.V. Nagar, Anand', 'Anand', '388120');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'Admin@1234');

-- --------------------------------------------------------

--
-- Table structure for table `auth_sessions`
--

CREATE TABLE IF NOT EXISTS `auth_sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `token` varchar(64) NOT NULL,
  `role` enum('user','admin') NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `idx_token` (`token`),
  KEY `idx_role_user` (`role`,`user_id`),
  KEY `idx_role_admin` (`role`,`admin_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=9 ;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE IF NOT EXISTS `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) DEFAULT '',
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_method` varchar(50) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `payment_method`, `status`, `created_at`) VALUES
(1, 1, '199.00', 'Cash on Delivery', 'Pending', '2026-07-21 14:33:10');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `name`, `price`, `qty`) VALUES
(1, 1, 999, 'Special Combo Offer (Thepla + Khichu + Gota Premix)', '199.00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `image` varchar(255) DEFAULT '',
  `category` varchar(100) NOT NULL,
  `badge` varchar(60) DEFAULT '',
  `status` enum('Available','Coming Soon') NOT NULL DEFAULT 'Available',
  `description` varchar(500) DEFAULT '',
  `stock` int(11) NOT NULL DEFAULT '100',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `category`, `badge`, `status`, `description`, `stock`, `created_at`) VALUES
(1, 'Thepla Premix', '110.00', 'thepla.jpg', 'Breakfast Collection', 'Best Seller', 'Available', 'Just add water and roll ??? soft, spiced Theplas in minutes.', 49, '2026-07-15 16:14:02'),
(2, 'Khichu Premix', '90.00', 'khichu.jpg', 'Traditional Gujarati', 'Family Favorite', 'Available', 'Steam and season ??? the comforting home-style Khichu.', 59, '2026-07-15 16:14:02'),
(3, 'Handvo Premix', '130.00', 'handvo.jpg', 'Traditional Gujarati', '100% Vegetarian', 'Available', 'Savoury baked Handvo, no fermentation wait needed.', 40, '2026-07-15 16:14:02'),
(4, 'Dhokla Premix', '95.00', 'dhokla.jpg', 'Steam and Serve', 'Best Seller', 'Available', 'Soft, spongy Dhokla ready in 10 minutes flat.', 70, '2026-07-15 16:14:02'),
(5, 'Khaman Premix', '95.00', 'khaman.jpg', 'Steam and Serve', 'Ready in 10 Minutes', 'Available', 'Fluffy, tangy Khaman ??? a classic Gujarati favourite.', 55, '2026-07-15 16:14:02'),
(6, 'Gota Premix', '100.00', 'gota.jpg', 'Fry and Enjoy', 'Trending', 'Available', 'Crispy monsoon-special Gota, ready to fry.', 44, '2026-07-15 16:14:02'),
(7, 'Kathiyawadi Vada Premix', '105.00', 'vada.jpg', 'Fry and Enjoy', 'Healthy Choice', 'Available', 'Spicy, crunchy Kathiyawadi-style Vada.', 35, '2026-07-15 16:14:02'),
(8, 'Bhajiya Mix', '85.00', 'bhajiya.jpg', 'Fry and Enjoy', 'Easy to Cook', 'Available', 'Crispy Bhajiya for rainy days and evening chai.', 80, '2026-07-15 16:14:02'),
(9, 'Dahi Vada Premix', '115.00', 'dahivada.jpg', 'Qwiksy Innovations', 'New Launch', 'Coming Soon', 'Soft melt-in-mouth Dahi Vada ??? launching soon!', 0, '2026-07-15 16:14:02'),
(10, 'Kachori Premix', '0.00', '', 'Qwiksy Innovations', 'New Launch', 'Coming Soon', 'Flaky, spiced Kachori ??? launching soon!', 0, '2026-07-15 16:14:02'),
(11, 'Dalwada Premix', '0.00', '', 'Qwiksy Innovations', 'New Launch', 'Coming Soon', 'Crunchy Dalwada ??? launching soon!', 0, '2026-07-15 16:14:02'),
(12, 'Fafda Premix', '0.00', '', 'Qwiksy Innovations', 'New Launch', 'Coming Soon', 'Crispy, flaky Fafda ??? launching soon!', 0, '2026-07-15 16:14:02'),
(13, 'Instant Kadhi Mix', '0.00', '', 'Qwiksy Innovations', 'New Launch', 'Coming Soon', 'Tangy, creamy Kadhi in minutes ??? launching soon!', 0, '2026-07-15 16:14:02');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reviewer_name` varchar(100) NOT NULL,
  `product_name` varchar(150) DEFAULT '',
  `rating` tinyint(4) NOT NULL DEFAULT '5',
  `review_text` text NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `reviewer_name`, `product_name`, `rating`, `review_text`, `created_at`) VALUES
(1, 'Priya Shah', 'Thepla Premix', 5, 'Absolutely loved the Thepla Premix! Soft, perfectly spiced, and ready in minutes. Tastes just like home. My family asks for it every weekend now!', '2025-06-10 10:30:00'),
(2, 'Rohan Patel', 'Dhokla Premix', 5, 'The Dhokla comes out spongy every single time. Zero effort, maximum taste. I have tried many brands but Qwiksy is unbeatable. Strongly recommend!', '2025-06-08 14:15:00'),
(3, 'Meera Desai', 'Khichu Premix', 4, 'Khichu Premix is excellent! Quick to prepare and the taste is authentic. A small suggestion: add slightly more spice option. Otherwise perfect product.', '2025-06-05 09:00:00'),
(4, 'Ashok Trivedi', 'Gota Premix', 5, 'Monsoon and Gota are a perfect pair, and Qwiksy makes it effortless. Crispy on the outside, soft inside. Our family loves it with green chutney!', '2025-06-01 17:45:00'),
(5, 'Nisha Mehta', 'Handvo Premix', 5, 'Genuine Gujarati taste without any preservatives. My grandmother approved it ??? which says everything! Will definitely order more varieties.', '2025-05-28 11:20:00'),
(6, 'Kiran Joshi', 'Thepla Premix', 4, 'Very convenient and tasty. Works great for breakfast or as travel food. Good quality and reasonable pricing. I have been buying since 3 months.', '2025-05-22 08:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(15) DEFAULT '',
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `phone`, `password`, `created_at`) VALUES
(1, 'Demo User', 'demo@qwiksy.local', '9000000000', 'Demo@1234', '2026-07-15 16:26:36');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
