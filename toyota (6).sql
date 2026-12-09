-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2024 at 12:23 AM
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
-- Database: `toyota`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `job` varchar(100) NOT NULL,
  `salary` decimal(12,2) NOT NULL,
  `annual_income` decimal(12,2) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `payment_option` enum('Cash','Bank Financing','Toyota Financial Services') NOT NULL,
  `car_choice` int(11) NOT NULL,
  `schedule_date` date NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `job`, `salary`, `annual_income`, `gender`, `payment_option`, `car_choice`, `schedule_date`, `status`, `created_at`) VALUES
(7, 3, 'jess', 'encarguez', 'jessicaencarguez19@gmail.com', '12345678911', 'Blk Nigga Street', 'AC', 1000.00, 20000.00, 'Female', 'Cash', 10, '2222-02-22', 'Approved', '2024-12-09 07:05:14'),
(8, 5, 'jayren', 'bidal', 'jayren@gmail.com', '12345678912', 'bahay strt', 'bahaylang', 1000.00, 20000.00, 'Male', 'Toyota Financial Services', 1, '2222-02-22', 'Approved', '2024-12-09 07:12:55'),
(9, 5, 'jayren', 'bidal', 'jayren@gmail.com', '12345678912', 'tabi street', 'bahaylang', 1000.00, 10000.00, 'Male', 'Cash', 1, '2222-02-22', 'Pending', '2024-12-09 07:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `slug` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES
(1, 'Small Cars', 'small-cars', 'Compact and fuel-efficient vehicles', '2024-12-08 03:28:40'),
(2, 'Family Cars', 'family-cars', 'Spacious and comfortable for family use', '2024-12-08 03:28:40'),
(3, 'Heavy Cars', 'heavy-cars', 'Robust vehicles for tough conditions', '2024-12-08 03:28:40'),
(4, 'Sports Cars', 'sports-cars', 'High-performance vehicles for enthusiasts', '2024-12-08 03:28:40');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `model_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price_usd_min` decimal(10,2) DEFAULT NULL,
  `price_usd_max` decimal(10,2) DEFAULT NULL,
  `price_php_min` decimal(10,2) DEFAULT NULL,
  `price_php_max` decimal(10,2) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock` int(11) DEFAULT 10,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `model_name`, `description`, `price_usd_min`, `price_usd_max`, `price_php_min`, `price_php_max`, `image_url`, `category_id`, `stock`, `created_at`, `archived`) VALUES
(1, 'Toyota Agya 2024', 'Engine: 1.0L 3-cylinder gasoline engine\r\nHorsepower: 66 hp\r\nHighway Driving: 22-24 km/L\r\nFuel Tank Capacity: 36 liters\r\n', 13000.00, 15000.00, 750000.00, 850000.00, 'img/product/small9.jpg', 1, 5, '2024-12-08 03:28:40', 0),
(10, 'Toyota GR Supra 2024', 'Engine: 2.0L 4-cylinder turbo\r\nHorsepower: 255 hp (2.0L)\r\nHighway Driving: 12-14 km/L (2.0L)\r\nFuel tank capacity of 52 liters ', 43000.00, 55000.00, 2400000.00, 3100000.00, 'img/product/sports6.png', 4, 16, '2024-12-08 08:32:52', 0),
(16, 'Toyota Wigo 2024', 'Engine: 1.0L 3-cylinder engine\r\nHorsepower: 67 hp at 6,000 rpm\r\nHighway Driving: Around 22-25 km/L\r\nFuel Tank Capacity: 33 liters', 10000.00, 12000.00, 950000.00, 1100000.00, 'img/product/small-1.jpg', 1, 5, '2024-12-10 14:41:26', 0),
(17, 'Toyota Avanza 2024', 'Engine: 1.0L 3-cylinder petrol engine\r\nHorsepower: 72 hp at 6,000 rpm\r\nHighway Driving: Around 22-24 km/L\r\nFuel Tank Capacity: 35 liters', 16000.00, 18000.00, 980000.00, 1150000.00, 'img/product/small-6.jpg', 1, 5, '2024-12-10 14:42:53', 0),
(18, 'Toyota Yaris Sedan', 'Engine: 1.5L 4-cylinder engine\r\nHorsepower: 106 hp at 6,000 rpm\r\nHighway Driving: Around 18-20 km/L\r\nFuel Tank Capacity: 42 liters\r\n\r\n', 17000.00, 19000.00, 950000.00, 1100000.00, 'img/product/small-2.jpg', 1, 5, '2024-12-10 14:44:59', 0),
(19, 'Toyota Corolla Axio', 'Engine: 1.5L 4-cylinder\r\n\r\nHorsepower: 109 hp at 6,000 rpm\r\n\r\nHighway Driving: Around 16-18 km/L\r\n\r\nFuel Tank Capacity: 45 liters', 18000.00, 20000.00, 1000000.00, 1140000.00, 'img/product/small-3.jpg', 1, 5, '2024-12-10 14:46:23', 0),
(20, ' Toyota Electric SUV', 'Engine: Fully electric motor\r\nHorsepower: 201 hp (AWD) or 150 hp (FWD)\r\nFast Charging (DC): 80% in 30 minutes\r\nEnergy Consumption: 15.8 kWh per 100 km', 42000.00, 46000.00, 2300000.00, 2500000.00, 'img/product/small-5.jpg', 1, 5, '2024-12-10 14:55:09', 1),
(21, 'Toyota Corolla Cross 2024', 'Engine: 1.8L 4-cylinder gasoline engine\r\nHorsepower: 139 hp (gasoline)\r\nHighway Driving: 14-16 km/L (gasoline)\r\nFuel Tank Capacity: 43 liters', 24000.00, 28000.00, 1300000.00, 1600000.00, 'img/product/small-6.jpg', 1, 5, '2024-12-10 15:03:46', 0),
(22, 'Toyota Corolla Cross 2024', 'Engine: 1.8L 4-cylinder gasoline engine\r\nHorsepower: 139 hp (gasoline)\r\nHighway Driving: 14-16 km/L (gasoline)\r\nFuel Tank Capacity: 43 liters', 24000.00, 28000.00, 1300000.00, 1600000.00, 'img/product/small-6.jpg', 1, 5, '2024-12-10 15:03:59', 0),
(23, 'Toyota GR86 2024', 'Engine: 2.4L 4-cylinder aspirated engine\r\nHorsepower: 228 hp\r\nHighway Driving: 12-14 km/L\r\nFuel Tank Capacity: 50 liters', 28000.00, 32000.00, 1500000.00, 1700000.00, 'img/product/small7.png', 1, 5, '2024-12-10 15:09:42', 0),
(24, 'Toyota GR86 2024', 'Engine: 2.4L 4-cylinder aspirated engine\r\nHorsepower: 228 hp\r\nHighway Driving: 12-14 km/L\r\nFuel Tank Capacity: 50 liters', 28000.00, 32000.00, 1500000.00, 1700000.00, 'img/product/small7.png', 1, 5, '2024-12-10 15:09:42', 0),
(25, 'Toyota Pixis 2024 ', 'Engine Type: 0.66L 3-cylinder gasoline engine\r\nHorsepower: 51 hp\r\nHighway Driving: 25-28 km/L\r\nFuel Tank Capacity: 30 liters', 10000.00, 10000.00, 550000.00, 670000.00, 'img/product/small11.jpg', 1, 5, '2024-12-10 15:50:02', 0),
(26, 'Toyota Yaris Cross Hybrid 2024', 'Engine: 1.5L 3-cylinder petrol engine\r\nHorsepower: 115 hp\r\nHighway Driving: 25-28 km/L\r\nFuel Tank Capacity: 43 liters\r\n', 22000.00, 26000.00, 1200000.00, 1200000.00, 'img/product/small12.png', 1, 5, '2024-12-10 15:57:37', 0),
(27, 'Toyota Sienna 2024', 'Engine: 2.5L 4-cylinder hybrid engine\r\nHorsepower: 245 hp (combined)\r\nHighway Driving: Around 17-18 km/L\r\nFuel Tank Capacity: 68 liters', 370.00, 50000.00, 2100000.00, 2800000.00, 'img/product/family5.png', 2, 10, '2024-12-10 16:02:31', 0),
(28, 'Toyota RAV4 2024', 'Engine: 2.5L 4-cylinder engine\r\nHorsepower: 203 hp at 6,600 rpm\r\nighway Driving: 22-25 km/L\r\nFuel Tank Capacity: 55 liters', 28000.00, 38000.00, 1600000.00, 2100000.00, 'img/product/family2.png', 2, 10, '2024-12-10 16:03:49', 0),
(29, 'Toyota Fortuner 2024', 'Engine: 2.4L Diesel Engine\r\nHorsepower: 148 hp at 3,400 rpm\r\nHighway Driving: Around 14-16 km/L\r\nFuel Tank Capacity: 80 liters\r\n', 35000.00, 50000.00, 1800000.00, 2600000.00, 'img/product/family3.png', 2, 10, '2024-12-10 16:05:26', 0),
(30, 'Toyota Corolla Cross 2024', 'Engine: .8L 4-cylinder engine\r\nHorsepower: 138 hp at 6,400 rpm\r\nHighway Driving: 20-22 km/L\r\nFuel Tank Capacity: 50 liters', 23000.00, 29000.00, 1300000.00, 1750000.00, 'img/product/family44.webp', 2, 10, '2024-12-10 16:06:51', 0),
(31, 'Toyota Land Cruiser 2024', 'Engine: 3.3L V6 Twin-Turbo Diesel Engine\r\nHorsepower: 305 hp at 4,000 rpm\r\nHighway Driving: Around 9-10 km/L\r\nFuel Tank Capacity: 110 liters', 89000.00, 115000.00, 5200000.00, 6800000.00, 'img/product/heavy1.png', 3, 15, '2024-12-10 16:13:33', 0),
(32, 'Toyota Yaris', 'Engine: 3.5L V6 Twin-Turbo Gasoline Engine\r\nHorsepower: 389 hp at 5,200 rpm\r\nHighway Driving: Around 18-20 km/L\r\nFuel Tank Capacity: 110 liters', 36000.00, 55000.00, 2000000.00, 3100000.00, 'img/product/family2.png', 3, 15, '2024-12-10 16:14:52', 0),
(33, 'Toyota Tundra', 'Engine: 2.7L 4-Cylinder Gasoline Engine\r\nHorsepower: 159 hp at 5,200 rpm\r\nHighway Driving: Around 18-20 km/L \r\nFuel Tank Capacity: 80 liters', 28000.00, 45000.00, 1600000.00, 2500000.00, 'img/product/family3.png', 3, 15, '2024-12-10 16:17:48', 0),
(34, 'Toyota Hilux', 'Engine: 2.4L 4-Cylinder Diesel Engine\r\nHorsepower: 150 hp at 3,400 rpm\r\nHighway Driving: Around 13-15 km/L\r\nFuel Tank Capacity: 80 liters', 33000.00, 50000.00, 1700000.00, 2600000.00, 'img/product/family4.png', 3, 15, '2024-12-10 16:20:37', 0),
(35, 'Toyota 86 (GR86)', 'Engine: 2.4L 4-cylinder\r\nHorsepower: 228 hp\r\nHighway Driving: 16-18 km/L\r\nCompact and fuel-efficient', 28000.00, 30000.00, 1500000.00, 1700000.00, 'img/product/sports2.png', 4, 17, '2024-12-10 16:33:26', 0),
(36, 'Toyota Corolla GR 2024', 'Engine: 1.6L 3-cylinder turbo\r\nHorsepower: 300 hp\r\nHighway Driving: 13-15 km/L\r\nFuel tank capacity: 50 liters', 30000.00, 35000.00, 1700000.00, 2000000.00, 'img/product/sports3.png', 4, 18, '2024-12-10 16:35:52', 0),
(37, 'Toyota MR2 (Concept) 2024', 'Engine: 1.8L 4-cylinder hybrid\r\nHorsepower: 230 hp (estimated)\r\nHighway Driving: 18-20 km/L\r\nFuel Tank Capacity: 45 liters', 40000.00, 45000.00, 2200000.00, 3200000.00, 'img/product/sports4.png', 4, 19, '2024-12-10 16:37:54', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_level_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `archived` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `user_level_id`, `created_at`, `archived`) VALUES
(1, 'useradmin', 'admin@admin.com', '$2y$10$tybcb.C.657/Pu03mmeA7edi68Z0HX68uRaHp.mwlDFMk/zdi//lq', 2, '2024-12-08 05:56:54', 0),
(3, 'jessie', 'jessicaencarguez19@gmail.com', '$2y$10$xe0fccZVCZ4OfM9RxDPyC.CSdGFSqLiwG9f2OoMR4GWbgi5PDFWrm', 1, '2024-12-08 20:27:23', 0),
(5, 'Jayren', 'jayren@gmail.com', '$2y$10$knDawSV9VfyRHGHRD5UJ8uzV1nsfzpyTJXSpalfrrLd.kBr0xizRq', 1, '2024-12-09 07:10:09', 0),
(6, 'nathan', 'tarantado@gmail.com', '$2y$10$Fe63a8sT4JHTvRrCgFrrq.boqOuHLoewbQaKDCY069Oo.aTfyTUki', 1, '2024-12-10 10:57:41', 1),
(7, 'kenneth123', 'kenneth71805@gmail.com', '$2y$10$Cp9EuPZI0fLWEhqY4.VRBudDYLbUQb93KgDoyGobTdE/tXBghgP8S', 1, '2024-12-17 22:58:49', 0);

-- --------------------------------------------------------

--
-- Table structure for table `user_levels`
--

CREATE TABLE `user_levels` (
  `id` int(11) NOT NULL,
  `level_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_levels`
--

INSERT INTO `user_levels` (`id`, `level_name`) VALUES
(2, 'admin'),
(1, 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_choice` (`car_choice`),
  ADD KEY `fk_user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_level_id` (`user_level_id`);

--
-- Indexes for table `user_levels`
--
ALTER TABLE `user_levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `level_name` (`level_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user_levels`
--
ALTER TABLE `user_levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`car_choice`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `fk_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`user_level_id`) REFERENCES `user_levels` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
