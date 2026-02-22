-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 25, 2025 at 09:06 PM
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
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `bikes`
--

CREATE TABLE `bikes` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` enum('Sport','Touring','Offroad') NOT NULL,
  `status` enum('Available','Rented','Unavailable') NOT NULL DEFAULT 'Unavailable',
  `price_per_day` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bikes`
--

INSERT INTO `bikes` (`id`, `name`, `category`, `status`, `price_per_day`, `image`, `description`, `created_at`) VALUES
(1, 'Yamaha R1', 'Sport', 'Available', 120.00, 'yamaha_r1.jpg', 'High performance sport bike.', '2025-09-23 17:49:11'),
(2, 'BMW GS 1250', 'Touring', 'Available', 150.00, 'bmw_gs_1250.jpg', 'Comfortable touring motorcycle.', '2025-09-23 17:49:11'),
(3, 'KTM 450 EXC', 'Offroad', 'Rented', 100.00, 'ktm_450_exc.jpg', 'Powerful offroad machine.', '2025-09-23 17:49:11'),
(4, 'Honda CBR1000RR', 'Sport', 'Available', 130.00, 'honda_cbr1000rr.jpg', 'Legendary CBR superbike.', '2025-09-23 17:49:11'),
(5, 'Honda CBR600RR', 'Sport', 'Available', 110.00, 'honda_cbr600rr.jpg', 'Popular mid-range sport bike.', '2025-09-23 17:49:11'),
(6, 'Honda CB500X', 'Touring', 'Available', 95.00, 'honda_cb500x.jpg', 'Versatile touring bike.', '2025-09-23 17:49:11'),
(7, 'Honda CRF450R', 'Offroad', 'Available', 105.00, 'honda_crf450r.jpg', 'Offroad beast.', '2025-09-23 17:49:11'),
(8, 'Kawasaki Ninja ZX-10R', 'Sport', 'Available', 125.00, 'kawasaki_ninja_zx10r.jpg', 'Superb performance.', '2025-09-23 17:49:11'),
(9, 'Suzuki GSX-R1000', 'Sport', 'Available', 128.00, 'suzuki_gsxr1000.jpg', 'Fast and agile.', '2025-09-23 17:49:11'),
(10, 'Ducati Panigale V4', 'Sport', 'Available', 140.00, 'ducati_panigale_v4.jpg', 'Italian masterpiece.', '2025-09-23 17:49:11'),
(11, 'Yamaha MT-07', 'Sport', 'Available', 90.00, 'yamaha_mt07.jpg', 'Naked sport fun.', '2025-09-23 17:49:11'),
(12, 'BMW R1250GS', 'Touring', 'Available', 155.00, 'bmw_r1250gs.jpg', 'Adventure touring.', '2025-09-23 17:49:11'),
(13, 'Triumph Tiger 900', 'Touring', 'Available', 145.00, 'triumph_tiger900.jpg', 'Adventure bike with comfort.', '2025-09-23 17:49:11'),
(14, 'KTM 390 Adventure', 'Touring', 'Available', 100.00, 'ktm_390_adventure.jpg', 'Lightweight touring.', '2025-09-23 17:49:11'),
(15, 'KTM 250 EXC', 'Offroad', 'Available', 98.00, 'ktm_250_exc.jpg', 'Trail ready.', '2025-09-23 17:49:11'),
(16, 'Honda CRF250R', 'Offroad', 'Available', 102.00, 'honda_crf250r.jpg', 'Trail & motocross machine.', '2025-09-23 17:49:11'),
(17, 'Suzuki DR-Z400S', 'Offroad', 'Available', 99.00, 'suzuki_drz400s.jpg', 'Reliable offroad bike.', '2025-09-23 17:49:11'),
(18, 'KTM 500 EXC', 'Offroad', 'Available', 110.00, 'ktm_500_exc.jpg', 'Powerful enduro.', '2025-09-23 17:49:11'),
(19, 'Yamaha Tenere 700', 'Touring', 'Available', 148.00, 'yamaha_tenere700.jpg', 'Adventure touring legend.', '2025-09-23 17:49:11'),
(20, 'Honda NC750X', 'Touring', 'Available', 120.00, 'honda_nc750x.jpg', 'Comfortable daily touring.', '2025-09-23 17:49:11');

-- --------------------------------------------------------

--
-- Table structure for table `rentals`
--

CREATE TABLE `rentals` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `bike_id` int(11) NOT NULL,
  `rent_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` enum('Ongoing','Returned') NOT NULL DEFAULT 'Ongoing',
  `total_price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rentals`
--

INSERT INTO `rentals` (`id`, `user_id`, `bike_id`, `rent_date`, `return_date`, `status`, `total_price`) VALUES
(1, 2, 3, '2025-09-15', '2025-09-20', 'Returned', 500.00),
(2, 3, 1, '2025-09-18', NULL, 'Ongoing', 240.00),
(3, 4, 4, '2025-09-19', NULL, 'Ongoing', 260.00),
(4, 5, 7, '2025-09-20', '2025-09-22', 'Returned', 210.00),
(5, 9, 4, '2025-09-25', '2025-09-25', 'Returned', NULL),
(6, 9, 5, '2025-09-25', '2025-09-25', 'Returned', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `phone`, `address`, `role`, `reset_token`, `reset_expiry`, `created_at`) VALUES
(1, 'adminuser', 'admin@example.com', '$2y$10$.EDrCyOgSGlHui0RmRKVV.qJiOO.9QEBNzYsHpNmPG2MtQiVy3ugi', '0123456789', '123 Admin Street', 'admin', NULL, NULL, '2025-09-23 17:49:11'),
(2, 'john_doe', 'john@example.com', '$2y$10$98BJMe9Y6bMiI0134mkADe1NPNLOUkU18vciR9WiXS/tFVGeQC7P2', '0987654321', '45 Customer Lane', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(3, 'jane_smith', 'jane@example.com', '$2y$10$gKjlTfRuqF9STDrAG/8Nhu4j1Vfm3.leFaM3gWwNzWoVHHG8qpauW', '0712345678', '78 Rental Road', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(4, 'alex_turner', 'alex@example.com', '$2y$10$M0Nw1qFdCY1SmNmpJvYORuaJNqIjz/UIQ9rV3mv/2iQEdF3jfTng.', '0723456789', '12 Main Street', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(5, 'lisa_wong', 'lisa@example.com', '$2y$10$M0Nw1qFdCY1SmNmpJvYORuaJNqIjz/UIQ9rV3mv/2iQEdF3jfTng.', '0734567890', '34 Park Avenue', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(6, 'michael_lee', 'michael@example.com', '$2y$10$M0Nw1qFdCY1SmNmpJvYORuaJNqIjz/UIQ9rV3mv/2iQEdF3jfTng.', '0745678901', '56 Hill Road', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(7, 'sara_khan', 'sara@example.com', '$2y$10$M0Nw1qFdCY1SmNmpJvYORuaJNqIjz/UIQ9rV3mv/2iQEdF3jfTng.', '0756789012', '78 River Street', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(8, 'david_jones', 'david@example.com', '$2y$10$M0Nw1qFdCY1SmNmpJvYORuaJNqIjz/UIQ9rV3mv/2iQEdF3jfTng.', '0767890123', '90 Ocean Drive', 'customer', NULL, NULL, '2025-09-23 17:49:11'),
(9, 'not_rohan', 'rohanritter@gmail.com', '$2y$10$Sd.szI1l.3N8seOLp4vFEOpsSA7be6XOWqP.OmvTL5RmyYQJn5W3O', '0741721889', 'Handepoot Crecent 36', 'customer', NULL, NULL, '2025-09-23 17:50:50'),
(11, 'Rohan', 'rohanr@gmail.com', '$2y$10$Qb45QUV/qsdRA8Anik0xx.qrm0htgLrkDxe4FSIXiRaunD2SrtHke', '0741721889', 'CJ Langenhoven 70', 'customer', NULL, NULL, '2025-09-25 18:47:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bikes`
--
ALTER TABLE `bikes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rentals`
--
ALTER TABLE `rentals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `bike_id` (`bike_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bikes`
--
ALTER TABLE `bikes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `rentals`
--
ALTER TABLE `rentals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `rentals`
--
ALTER TABLE `rentals`
  ADD CONSTRAINT `rentals_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rentals_ibfk_2` FOREIGN KEY (`bike_id`) REFERENCES `bikes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
