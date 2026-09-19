-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 13, 2026 at 08:35 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crowdfunding`
--

-- --------------------------------------------------------

--
-- Table structure for table `campaigns`
--

DROP TABLE IF EXISTS `campaigns`;
CREATE TABLE IF NOT EXISTS `campaigns` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `category` varchar(50) DEFAULT NULL,
  `goal_amount` int DEFAULT NULL,
  `raised_amount` int DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `creatorId` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `owner_message` text,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `campaigns`
--

INSERT INTO `campaigns` (`id`, `title`, `description`, `category`, `goal_amount`, `raised_amount`, `image`, `creatorId`, `status`, `owner_message`) VALUES
(3, 'health', 'some issue with health', NULL, 40000, 20022, '', 'user123', 'approved', NULL),
(10, 'education', 'higher studies', 'Education', 20000, 0, 'uploads/1773425729_OIP (2).jpg', '2', 'pending', NULL),
(11, 'health', 'for my hospital bill', 'Health', 30000, 10000, 'uploads/1773425762_OIP (3).jpg', '2', 'pending', NULL),
(12, 'emergency', 'i want bike', 'Emergency', 100000, 100000, 'uploads/1773425835_OIP.jpg', '2', 'pending', 'it was about scooty'),
(13, 'for education', 'for higher studies', 'Education', 30000, 1000, 'uploads/1773429268_OIP (3).jpg', '2', 'pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

DROP TABLE IF EXISTS `donations`;
CREATE TABLE IF NOT EXISTS `donations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `donor_id` int DEFAULT NULL,
  `campaign_id` int DEFAULT NULL,
  `amount` int DEFAULT NULL,
  `donation_date` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `donor_id`, `campaign_id`, `amount`, `donation_date`) VALUES
(1, 1, 3, 20000, '2026-03-13 14:15:44'),
(2, 1, 4, 100, '2026-03-13 15:21:48'),
(3, 1, 4, 200, '2026-03-13 15:29:00'),
(4, 1, 3, 22, '2026-03-13 17:38:40'),
(5, 1, 4, 22, '2026-03-13 17:39:34'),
(6, 1, 12, 100000, '2026-03-13 18:18:15'),
(7, 1, 11, 10000, '2026-03-13 18:56:20'),
(8, 1, 13, 1000, '2026-03-13 19:15:27');

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

DROP TABLE IF EXISTS `donors`;
CREATE TABLE IF NOT EXISTS `donors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `total_donated` decimal(10,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sender_name` varchar(100) NOT NULL,
  `message_body` text NOT NULL,
  `campaign_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `campaign_id` (`campaign_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_name`, `message_body`, `campaign_id`, `created_at`) VALUES
(2, 'demo', 'paid now', 11, '2026-03-13 18:56:42'),
(3, 'xyz', 'we have paid', 13, '2026-03-13 19:16:07');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Geethanjali S', 'geetha@gmail.com', '$2y$10$qD2MjceouSBhm0H40cjg5efW/0yGHfdcTDra.nsq1tZp3hJuvHHW6', 'user', '2026-03-13 15:41:01'),
(2, 'demo', 'demo@gmail.com', '$2y$10$OSNwc4YXEX5XCTL1IO2cLOa44Lwrp8QuP9lv14p1Q866jWleVtZhi', 'user', '2026-03-13 15:41:01'),
(3, 'xyz', 'xyz@gmail.com', '$2y$10$ZdvFmvhzkt0qnwj71WwafeSiRz7IIdco0/993Z.1Pv/fui0iSlj/C', 'admin', '2026-03-13 15:41:01'),
(4, 'sabiya', 'sabiya@gmail.com', '$2y$10$887YmX3XZ53e9ybCG6u6geXTmnb0aForGRkT42R2n3jDBlftmcaii', 'user', '2026-03-13 15:41:01');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
