-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2024 at 03:12 PM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `game_online`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_price` int(11) NOT NULL,
  `status` varchar(225) NOT NULL,
  `tanggal` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `total_price`, `status`, `tanggal`, `time`) VALUES
(1, 9, 250000, 'Selesai', '2024-06-23', '14:12:33'),
(2, 9, 600000, 'Selesai', '2024-06-23', '14:13:03'),
(3, 9, 1000000, 'Selesai', '2024-06-23', '14:51:11'),
(4, 9, 1800000, 'Selesai', '2024-06-23', '14:56:12'),
(5, 10, 750000, 'Selesai', '2024-06-23', '15:32:49');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `order_id` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `time` time NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`order_id`, `id_produk`, `jumlah`, `price`, `tanggal`, `time`, `status`) VALUES
(1, 6, 1, 250000, '2024-06-23', '14:12:33', 'Selesai'),
(2, 1, 1, 600000, '2024-06-23', '14:13:03', 'Selesai'),
(3, 3, 1, 750000, '2024-06-23', '14:51:12', ''),
(4, 1, 3, 600000, '2024-06-23', '14:56:12', ''),
(5, 3, 1, 750000, '2024-06-23', '15:32:49', '');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id_produk` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `stok_awal` int(11) NOT NULL,
  `stok_tersedia` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id_produk`, `name`, `description`, `price`, `image`, `stok_awal`, `stok_tersedia`) VALUES
(1, 'Resident Evil 2', 'The genre-defining masterpiece Resident Evil 2 returns, completely rebuilt from the ground up.', 600000, 'residentevil2.webp', 200, 196),
(3, 'Marvel\'s Spider-man', 'Action-adventure game developed by Insomniac Games and based on the Marvel Comics', 750000, 'Marvels-Spider-Man.jpeg', 100, 98),
(6, 'Call of Duty: Modern Warfare', 'Game tembak tembakan', 250000, 'cod.jpg', 300, 299),
(7, 'Resident Evil 4', 'Resident Evil 4 Remake, game baru nih!', 470000, 're4.jpeg', 250, 230);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`) VALUES
(6, 'admin', 'admin@gmail.com', '$2y$10$1/mALdODVe5NQoTrnBoC9.TZHoxYDtZTqURnDvykqtpkCtI7PTz1G', 'admin'),
(9, 'farid', 'farid@gmail.com', '$2y$10$CC/oc/v5LWy1fXHunirDoeGzIbUDFK9QVjOtSurhrg1POGhcdc0YW', 'user'),
(10, 'testing', 'test@gmail.com', '$2y$10$X6hi/7cFMGcG2vGlUgacuuhOd/OeCydlpE5y18pUJBeX41CxEVzJK', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `products` (`id_produk`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
