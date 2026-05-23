-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 19, 2026 at 04:09 PM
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
-- Database: `ia_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(13) NOT NULL,
  `productname` varchar(50) NOT NULL,
  `color` varchar(15) NOT NULL,
  `price` varchar(15) NOT NULL,
  `image` varchar(13) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `productname`, `color`, `price`, `image`) VALUES
(1, 'Liquid Blusher', 'Rose', '20$', '4.jpeg'),
(2, 'Setting Powder', 'peach', '30$', '6.jpeg'),
(3, 'Mascara', 'Black', '20$', '2.jpeg'),
(4, 'Body Lotion', 'Shimmer', '50$', '7.jpeg'),
(5, 'Powder Blusher', 'Floral', '30$', 'p4.jpeg'),
(6, 'Liquid Eyeshadow', 'Deep red', '14$', 'p1.jpeg'),
(7, 'Fragrance Layering Balm', 'White', '19$', 'p2.jpeg'),
(8, 'Eyeshadow Palette', 'Multiple', '24$', 'p3.jpeg'),
(9, 'Rare Eau de Parfum', 'Gold', '34$', 'p5.jpeg'),
(10, 'Hydrating Hand Cream', 'Rose', '18$', 'p6.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `name` varchar(30) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(12) DEFAULT NULL,
  `confirm_password` varchar(12) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`name`, `email`, `password`, `confirm_password`) VALUES
('neveen', 'nevenfouad2005@gmail.com', '12345', '12345'),
('Neveen', 'Neveen@gmail.com', '123456', '123456');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(13) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
