-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 23, 2026 at 08:41 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `iran`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;


-- برای دکمه فعال‌سازی و غیرفعال‌سازی باید جدول دسته‌بندی‌ها ستون زیر را داشته باشد:
ALTER TABLE categories ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1;
--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `created_at`) VALUES
(1, 0, 'لوازم آرایشی', '-', '2026-11-22 17:57:13'),
(3, 1, 'رژ لب', 'رژ لب', '2026-11-23 19:26:16'),
(4, 1, 'بهداشتی', 'بهداشتی', '2026-11-22 18:02:29'),
(5, 1, 'عطر و ادکلن', 'عطر و ادکلن', '2026-11-23 19:27:00');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

------------1405.09.03--------
ALTER TABLE `products` ADD `old_price` INT(10) NOT NULL DEFAULT '0' COMMENT 'قیمت قدیم قبل از تخفیف' AFTER `description`;
ALTER TABLE `products` ADD `stock` INT(5) NOT NULL COMMENT 'موجودی' AFTER `price`;
ALTER TABLE `products` ADD `sku` VARCHAR(8) CHARACTER SET utf8 COLLATE utf8_persian_ci NOT NULL COMMENT 'کد کالا' AFTER `category`;
ALTER TABLE `products` CHANGE `category` `category_id` INT(5) UNSIGNED NULL DEFAULT NULL COMMENT 'دسته بندی هر محصول';
ALTER TABLE products ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1;
--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`, `category`, `created_at`) VALUES
(1, 'کرم مرطوب کننده آرایشی', 'یک کرم بسیار عالی برای پوست‌های خشک', 150000.00, 'cream.jpg', 'مراقبت از پوست', '2026-11-21 18:06:02'),
(2, 'رژ لب مات قرمز', 'رژ لب با ماندگاری بسیار بالا', 85000.00, 'lipstick.jpg', 'میکاپ', '2026-11-21 18:06:02'),
(3, 'سایه چشم شاین', 'سایه‌های براق و با کیفیت', 120000.00, 'eyeshadow.jpg', 'میکاپ', '2026-11-21 18:06:02'),
(4, 'خمیر دندان محافظ کامل دندان پاستا دل کاپیتانو\r\n', 'خمیر دندان محافظ کامل دندان پاستا دل کاپیتانو، آنتی باکتریال و پاک کننده نقاط دور از دسترس و از بین برنده باکتری های ایجاد کننده بوی بد دهان بوده و مناسب دندان های حساس نیز هست', 255000.00, NULL, '3', '2026-11-23 19:30:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_slug` (`slug`),
  ADD KEY `idx_parent_id` (`parent_id`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
