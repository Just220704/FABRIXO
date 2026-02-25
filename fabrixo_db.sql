-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 25, 2026 at 06:53 AM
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
-- Database: `fabrixo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `email`, `password`) VALUES
(1, 'Justin', 'fernandesjustin940@gmail.com', '$2y$10$4e7KoiLKZlNEcVm4jxwvY.DlFlpL8iVHCretMta1TJuxoDpiZvQ3e');

-- --------------------------------------------------------

--
-- Table structure for table `admin_designs`
--

CREATE TABLE `admin_designs` (
  `design_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_by_admin` int(11) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_designs`
--

INSERT INTO `admin_designs` (`design_id`, `title`, `category`, `description`, `image_path`, `uploaded_by_admin`, `upload_date`) VALUES
(1, 'sa', 'Doors', 'kcoaksk', 'uploads/1750735735_7.jpeg', 1, '2025-06-24 03:28:55'),
(2, 'ksbklasblc', 'Grills', 'kabc;b;', 'uploads/1750735794_8.jpeg', 1, '2025-06-24 03:29:54');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `cart_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `design_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `status` varchar(20) DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`cart_id`, `user_id`, `design_id`, `quantity`, `status`, `created_at`) VALUES
(1, 1, 8, 31, 'active', '2025-06-20 12:24:25'),
(2, 1, 9, 8, 'active', '2025-06-20 12:24:58'),
(3, 1, 12, 4, 'active', '2025-06-20 12:25:02'),
(4, 10, 8, 1, 'ordered', '2025-06-22 17:14:15'),
(6, 10, 8, 1, 'ordered', '2025-06-22 17:34:08'),
(7, 10, 8, 1, 'ordered', '2025-06-22 19:18:31'),
(8, 10, 8, 1, 'active', '2025-06-22 19:28:45'),
(9, 11, 8, 1, 'ordered', '2025-06-23 09:12:57'),
(10, 11, 18, 2, 'ordered', '2025-06-24 03:44:21'),
(11, 11, 19, 2, 'ordered', '2025-06-24 05:34:35'),
(12, 11, 18, 2, 'ordered', '2025-06-24 05:34:38'),
(14, 12, 17, 2, 'ordered', '2026-02-25 05:27:21');

-- --------------------------------------------------------

--
-- Table structure for table `designs`
--

CREATE TABLE `designs` (
  `design_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `description` varchar(500) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `uploaded_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designs`
--

INSERT INTO `designs` (`design_id`, `title`, `category`, `description`, `image_path`, `uploaded_by`) VALUES
(17, 'Balcony Safety Grill with Horizontal Bars', 'Grills', 'Heavy-duty mild steel balcony grill with anti-rust coating and sleek horizontal bar design, ideal for residential use.', 'uploads/1750736413_21.jpeg', 11),
(18, 'Industrial Metal Bed Frame – Queen Size', 'Beds', 'Sturdy queen-size bed frame with matte black finish and wooden slats. Designed for durability and modern interior appeal.', 'uploads/1750736482_16.jpeg', 11),
(19, 'Modern Laser-Cut Main Gate', 'Gate', 'Stylish laser-cut steel main gate with floral patterns. Powder-coated finish for long-lasting durability and premium look.', 'uploads/1750736570_19.jpeg', 11),
(20, 'Multi-Tier Metal Storage Rack for Garage', 'Storage', 'Durable 4-tier rack made from powder-coated steel, ideal for garage tools, kitchen utilities, or office storage.', 'uploads/1750736611_4.jpeg', 11),
(21, 'Metalic Door', 'Doors', 'New designed Gate', 'uploads/1750764908_10.jpeg', 11);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `comment` text NOT NULL,
  `feedback_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `rating` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `name`, `email`, `comment`, `feedback_date`, `rating`) VALUES
(2, 'Justin Fernandes', 'fernandesjustin940@gmail.com', 'good fabrication designs', '2025-06-17 02:24:31', 5),
(3, 'Justin Fernandes', 'fernandesjustin940@gmail.com', 'good', '2025-06-17 06:38:19', 4);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `design_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `address` text NOT NULL,
  `contact_number` varchar(15) NOT NULL,
  `notes` text DEFAULT NULL,
  `order_date` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `design_id`, `quantity`, `address`, `contact_number`, `notes`, `order_date`, `status`) VALUES
(1, 10, 8, 1, 'kadra', '1234567898', 'hgdhfj', '2025-06-22 22:49:27', 'pending'),
(2, 10, 8, 1, 'karwar', '4561237895', 'mdvlsb', '2025-06-22 23:04:35', 'pending'),
(3, 10, 8, 1, 'lkcbojs', '7428358332', 'klhfhc', '2025-06-23 00:49:01', 'pending'),
(4, 11, 8, 1, 'Kadra', '7894561235', 'hjdgco', '2025-06-23 14:43:20', 'pending'),
(5, 11, 18, 2, 'Kadra', '7428358332', '', '2025-06-24 09:14:39', 'Completed'),
(6, 11, 19, 2, 'kfab', '1234556478', ',lfk', '2025-06-24 11:05:02', 'Cancelled'),
(7, 11, 18, 2, 'Kadra', '8618634524', '', '2025-06-24 17:04:02', 'Completed'),
(8, 12, 17, 2, 'kadra', '1234567898', '', '2026-02-25 10:57:42', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_date` datetime NOT NULL,
  `payment_status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `address` varchar(255) NOT NULL,
  `profile_pic` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `mobile`, `address`, `profile_pic`) VALUES
(11, 'Justin', 'justinfernandes440@gmail.com', '$2y$10$Shfx.3pFbSpa9hRAa05D7eDvvNBAMhfcCoIjX27.jkA1wRi2azctq', '8618634524', 'Karwar,karnataka', 'uploads/1750670025_2.jpeg'),
(12, 'Justin Fernandes', 'fernandesjustin940@gmail.com', '$2y$10$WEpkA8GvlKVJ5HaK96KsCO.OGtIJBNCAucqsM8LSJTWYfJvJvqrR.', '8618634524', '384', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_designs`
--
ALTER TABLE `admin_designs`
  ADD PRIMARY KEY (`design_id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `designs`
--
ALTER TABLE `designs`
  ADD PRIMARY KEY (`design_id`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin_designs`
--
ALTER TABLE `admin_designs`
  MODIFY `design_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `cart_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `designs`
--
ALTER TABLE `designs`
  MODIFY `design_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `designs`
--
ALTER TABLE `designs`
  ADD CONSTRAINT `designs_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`order_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
