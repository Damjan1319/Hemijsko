-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 11, 2026 at 04:32 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.4.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ratarnik`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `first_name` varchar(80) NOT NULL,
  `last_name` varchar(80) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `jmbg` varchar(20) NOT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `first_name`, `last_name`, `phone`, `jmbg`, `created_by`, `created_at`) VALUES
(1, 'Damjan', 'Stojanovic', '0646511554', '09909090', 2, '2025-08-18 08:47:52'),
(2, 'Aleksandar', 'Stojanovic', '0646511554', '123', 2, '2025-08-18 09:05:22'),
(3, 'Jasna', 'Stojanovic', '0646511554', '12333', 1, '2025-08-18 09:28:11');

-- --------------------------------------------------------

--
-- Table structure for table `installments`
--

CREATE TABLE `installments` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `installment_no` int(11) NOT NULL,
  `due_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','partial','paid') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `installments`
--

INSERT INTO `installments` (`id`, `sale_id`, `installment_no`, `due_date`, `amount`, `amount_paid`, `status`, `paid_at`, `created_at`) VALUES
(1, 1, 1, '2025-08-18', 20000.00, 20000.00, 'paid', '2025-08-18 10:48:04', '2025-08-18 08:47:52'),
(2, 1, 2, '2025-09-18', 20000.00, 20000.00, 'paid', '2025-08-18 10:59:55', '2025-08-18 08:47:52'),
(3, 1, 3, '2025-10-18', 20000.00, 20000.00, 'paid', '2025-08-18 10:59:55', '2025-08-18 08:47:52'),
(4, 1, 4, '2025-11-18', 20000.00, 2000.00, 'partial', NULL, '2025-08-18 08:47:52'),
(5, 1, 5, '2025-12-18', 20000.00, 0.00, 'pending', NULL, '2025-08-18 08:47:52'),
(6, 1, 6, '2026-01-18', 20000.00, 0.00, 'pending', NULL, '2025-08-18 08:47:52'),
(7, 2, 1, '2025-08-18', 5000.00, 5000.00, 'paid', '2025-08-18 10:56:51', '2025-08-18 08:56:21'),
(8, 2, 2, '2025-09-18', 5000.00, 5000.00, 'paid', '2025-08-18 10:57:21', '2025-08-18 08:56:21'),
(9, 2, 3, '2025-10-18', 5000.00, 5000.00, 'paid', '2025-08-18 10:57:21', '2025-08-18 08:56:21'),
(10, 3, 1, '2025-08-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:05:34', '2025-08-18 09:05:22'),
(11, 3, 2, '2025-09-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:05:34', '2025-08-18 09:05:22'),
(12, 3, 3, '2025-10-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:05:34', '2025-08-18 09:05:22'),
(13, 3, 4, '2025-11-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:05:34', '2025-08-18 09:05:22'),
(14, 3, 5, '2025-12-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:05:34', '2025-08-18 09:05:22'),
(15, 3, 6, '2026-01-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:09:32', '2025-08-18 09:05:22'),
(16, 3, 7, '2026-02-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:09:32', '2025-08-18 09:05:22'),
(17, 3, 8, '2026-03-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:09:32', '2025-08-18 09:05:22'),
(18, 3, 9, '2026-04-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:09:32', '2025-08-18 09:05:22'),
(19, 3, 10, '2026-05-18', 1200.00, 1200.00, 'paid', '2025-08-18 11:09:32', '2025-08-18 09:05:22'),
(20, 4, 1, '2025-08-18', 12714.28, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(21, 4, 2, '2025-09-18', 12714.28, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(22, 4, 3, '2025-10-18', 12714.28, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(23, 4, 4, '2025-11-18', 12714.28, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(24, 4, 5, '2025-12-18', 12714.28, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(25, 4, 6, '2026-01-18', 12714.28, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(26, 4, 7, '2026-02-18', 12714.32, 0.00, 'pending', NULL, '2025-08-18 09:28:12'),
(27, 5, 1, '2025-08-15', 5000.00, 0.00, 'pending', NULL, '2025-08-18 09:28:27'),
(28, 5, 2, '2025-09-15', 5000.00, 0.00, 'pending', NULL, '2025-08-18 09:28:27'),
(29, 5, 3, '2025-10-15', 5000.00, 0.00, 'pending', NULL, '2025-08-18 09:28:27');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `paid_on` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `sale_id`, `user_id`, `amount`, `paid_on`, `created_at`) VALUES
(1, 1, 2, 22000.00, '2025-08-18', '2025-08-18 08:48:04'),
(2, 2, 2, 5000.00, '2025-08-18', '2025-08-18 08:56:51'),
(3, 2, 2, 15000.00, '2025-08-18', '2025-08-18 08:57:21'),
(4, 1, 2, 40000.00, '2025-08-18', '2025-08-18 08:59:55'),
(5, 3, 2, 6000.00, '2025-08-18', '2025-08-18 09:05:34'),
(6, 3, 2, 6000.00, '2025-08-18', '2025-08-18 09:09:32');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `created_at`) VALUES
(1, 'laptop', 120000.00, '2025-08-18 08:47:52'),
(2, 'Iphone 15 pro', 15000.00, '2025-08-18 08:56:21'),
(3, 'Mali servis', 12000.00, '2025-08-18 09:05:22'),
(4, 'Sporet Gorenje', 89000.00, '2025-08-18 09:28:11'),
(5, 'Iphone 15 pro', 15000.00, '2025-08-18 09:28:27');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `receipt_number` varchar(50) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `num_installments` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `status` enum('active','paid') NOT NULL DEFAULT 'active',
  `is_paid` tinyint(1) NOT NULL DEFAULT 0,
  `paid_at` datetime DEFAULT NULL,
  `seller_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `receipt_number`, `customer_id`, `product_id`, `total_price`, `num_installments`, `start_date`, `status`, `is_paid`, `paid_at`, `seller_id`, `created_at`) VALUES
(1, NULL, 1, 1, 120000.00, 6, '2025-08-18', 'active', 0, NULL, 2, '2025-08-18 08:47:52'),
(2, NULL, 1, 2, 15000.00, 3, '2025-08-18', 'paid', 0, NULL, 2, '2025-08-18 08:56:21'),
(3, NULL, 2, 3, 12000.00, 10, '2025-08-18', 'paid', 0, NULL, 2, '2025-08-18 09:05:22'),
(4, NULL, 3, 4, 89000.00, 7, '2025-08-18', 'active', 0, NULL, 1, '2025-08-18 09:28:12'),
(5, NULL, 3, 5, 15000.00, 3, '2025-08-15', 'active', 0, NULL, 1, '2025-08-18 09:28:27');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `role` enum('seller','owner') NOT NULL DEFAULT 'seller',
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `role`, `password_hash`, `created_at`) VALUES
(1, 'vlasnik', 'Vlasnik Sistema', 'owner', '$2y$10$E4edWHVgrCjFXHhjl3H4jeZ96Y3gbmyGuYlcPI9RhSWGFsHEC8ybO', '2025-08-18 08:43:51'),
(2, 'prodavac', 'Milan Prodavac', 'seller', '$2y$10$5qExt.KLV9sTmx9M.91im.Xd.6LYyvtkn0W4RQLmyJpU9XhxhyeXa', '2025-08-18 08:43:51');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jmbg` (`jmbg`),
  ADD KEY `idx_customers_name` (`last_name`,`first_name`),
  ADD KEY `fk_customers_created_by` (`created_by`);

--
-- Indexes for table `installments`
--
ALTER TABLE `installments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_sale_no` (`sale_id`,`installment_no`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payments_sale` (`sale_id`),
  ADD KEY `fk_payments_user` (`user_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sales_customer` (`customer_id`),
  ADD KEY `fk_sales_product` (`product_id`),
  ADD KEY `fk_sales_seller` (`seller_id`),
  ADD KEY `idx_receipt_number` (`receipt_number`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `installments`
--
ALTER TABLE `installments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `fk_customers_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `installments`
--
ALTER TABLE `installments`
  ADD CONSTRAINT `fk_installments_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_payments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_sales_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_sales_seller` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
