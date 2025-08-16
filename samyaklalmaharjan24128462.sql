-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 16, 2025 at 12:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `samyaklalmaharjan24128462`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` int(11) NOT NULL,
  `admin_name` varchar(255) NOT NULL,
  `admin_email` text NOT NULL,
  `admin_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `admin_name`, `admin_email`, `admin_password`) VALUES
(1, 'admin', 'admin@email.com', '$2y$10$C6R6xC.smBnA.GcgoH3D6eDcSLTTuEw24Ptx6RTxa4.p4yBAlIFue'),
(2, 'admin2', 'admin2@gmail.com', '$2y$10$Qmd9xNuZQZumo3W.xY.HP.OiqEEjZq5DM3LM6yJiIzAeccouyV.jG');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `order_cost` decimal(10,2) NOT NULL,
  `order_status` varchar(100) NOT NULL DEFAULT 'on_hold',
  `user_id` int(11) NOT NULL,
  `user_phone` int(11) NOT NULL,
  `user_city` varchar(255) NOT NULL,
  `user_address` varchar(255) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `order_cost`, `order_status`, `user_id`, `user_phone`, `user_city`, `user_address`, `order_date`) VALUES
(3, 62.00, 'paid', 1, 222, 'second', 'second', '2025-01-22 12:22:18'),
(4, 35.00, 'not paid', 1, 666, 'pay', 'pay', '2025-01-22 18:08:23'),
(5, 25.00, 'not paid', 3, 2147483647, 'third', 'third', '2025-01-28 07:00:59'),
(6, 60.00, 'not paid', 3, 2147483647, 'third', 'third', '2025-01-28 07:44:50'),
(7, 35.00, 'not paid', 1, 984111111, 'paymenttrial', 'paymenttrial', '2025-02-04 11:33:18'),
(8, 80.00, 'not paid', 1, 984111111, 'paymenttrial', 'paymenttrial', '2025-02-04 11:34:33'),
(9, 15.00, 'not paid', 1, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-05 12:02:43'),
(10, 15.00, 'not paid', 1, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-05 12:05:20'),
(11, 30.00, 'not paid', 1, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-05 12:07:41'),
(12, 20.00, 'not paid', 1, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-05 12:11:23'),
(13, 27.00, 'not paid', 4, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-06 07:30:42'),
(14, 25.00, 'not paid', 4, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-06 13:34:19'),
(15, 25.00, 'not paid', 4, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-06 17:29:02'),
(16, 30.00, 'paid', 4, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-06 17:29:55'),
(17, 75.00, 'paid', 1, 2147483647, 'hgdfhgrtghert', 'tyreee', '2025-02-10 03:03:24'),
(18, 20.00, 'paid', 1, 2147483647, 'Lalitpur', 'Kumaripati,lalitpur,yala sadak ,ward-5', '2025-02-10 04:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `item_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`item_id`, `order_id`, `product_id`, `product_name`, `product_image`, `product_price`, `product_quantity`, `user_id`, `order_date`) VALUES
(1, 3, '5', 'Steel Rice Cooker', 'rice_cooker1.jpg', 35.00, 1, 1, '2025-01-22 12:22:18'),
(2, 3, '7', 'Rice Cooker', 'rice_cooker3.jpg', 27.00, 1, 1, '2025-01-22 12:22:18'),
(3, 4, '9', 'Rice Cooker(Drum Model)', 'rice_cooker4.jpg', 35.00, 1, 1, '2025-01-22 18:08:23'),
(4, 5, '4', 'Ceramic Frying Pan', 'featured4.avif', 25.00, 1, 3, '2025-01-28 07:00:59'),
(5, 6, '4', 'Ceramic Frying Pan', 'featured4.avif', 25.00, 1, 3, '2025-01-28 07:44:50'),
(6, 6, '9', 'Rice Cooker(Drum Model)', 'rice_cooker4.jpg', 35.00, 1, 3, '2025-01-28 07:44:50'),
(7, 7, '5', 'Steel Rice Cooker', 'rice_cooker1.jpg', 35.00, 1, 1, '2025-02-04 11:33:18'),
(8, 8, '5', 'Steel Rice Cooker', 'rice_cooker1.jpg', 35.00, 1, 1, '2025-02-04 11:34:33'),
(9, 8, '6', 'Steel Drum Electric Rice Cooker', 'rice_cooker2.jpg', 45.00, 1, 1, '2025-02-04 11:34:33'),
(10, 9, '3', 'Frying Pan', 'featured3.jpg', 15.00, 1, 1, '2025-02-05 12:02:43'),
(11, 10, '3', 'Frying Pan', 'featured3.jpg', 15.00, 1, 1, '2025-02-05 12:05:20'),
(12, 11, '3', 'Frying Pan', 'featured3.jpg', 15.00, 2, 1, '2025-02-05 12:07:41'),
(13, 12, '1', 'Frying Pan', 'featured1.jpg', 20.00, 1, 1, '2025-02-05 12:11:23'),
(14, 13, '7', 'Rice Cooker', 'rice_cooker3.jpg', 27.00, 1, 4, '2025-02-06 07:30:42'),
(15, 14, '4', 'Ceramic Frying Pan', 'featured4.avif', 25.00, 1, 4, '2025-02-06 13:34:19'),
(16, 15, '4', 'Ceramic Frying Pan', 'featured4.avif', 25.00, 1, 4, '2025-02-06 17:29:02'),
(17, 16, '2', 'Cast Iron Pan', 'featured2.jpg', 30.00, 1, 4, '2025-02-06 17:29:55'),
(18, 17, '3', 'Frying Pan', 'featured3.jpg', 15.00, 5, 1, '2025-02-10 03:03:24'),
(19, 18, '1', 'Frying Pan', 'featured1.jpg', 20.00, 1, 1, '2025-02-10 04:22:50');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `transaction_id` varchar(250) NOT NULL,
  `payment_date` date NOT NULL DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `order_id`, `user_id`, `transaction_id`, `payment_date`) VALUES
(1, 16, 4, '36', '2025-02-06'),
(2, 3, 1, '50', '2025-02-09'),
(3, 17, 1, '9', '2025-02-10'),
(4, 18, 1, '8', '2025-02-10');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_category` varchar(255) DEFAULT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_special_offer` int(2) NOT NULL,
  `product_color` varchar(100) NOT NULL,
  `product_description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `product_category`, `product_image`, `product_price`, `product_special_offer`, `product_color`, `product_description`) VALUES
(1, 'Frying Pan', 'fry pan', 'featured1.jpg', 20.00, 0, 'black', 'A versatile pan perfect for frying, sautéing, and searing a variety of foods.'),
(2, 'Cast Iron Pan', 'fry pan', 'featured2.jpg', 30.00, 0, 'black', 'A durable and heat-retentive pan ideal for slow cooking and searing meats.'),
(3, 'Frying Pan', 'fry pan', 'featured3.jpg', 15.00, 0, 'black', ' A staple kitchen tool for frying and cooking with even heat distribution.'),
(4, 'Ceramic Frying Pan', 'fry pan', 'featured4.avif', 25.00, 0, 'cream', 'A non-stick frying pan with a ceramic coating, offering easy food release and cleaning.'),
(5, 'Steel Rice Cooker', 'rice cooker', 'rice_cooker1.jpg', 35.00, 0, 'black', 'A durable rice cooker made of stainless steel, designed for perfect rice every time.'),
(6, 'Steel Drum Electric Rice Cooker', 'rice cooker', 'rice_cooker2.jpg', 45.00, 0, 'brown', 'An electric rice cooker with a steel drum for efficient and fast cooking.'),
(7, 'Rice Cooker', 'rice cooker', 'rice_cooker3.jpg', 27.00, 0, 'livid', 'A convenient kitchen appliance for cooking rice to perfection with minimal effort.'),
(9, 'Rice Cooker(Drum Model)', 'rice cooker', 'rice_cooker4.jpg', 35.00, 0, 'brown', 'A drum-style rice cooker that cooks rice quickly and evenly.'),
(10, 'Heater', 'heater', 'heater1.jpg', 40.00, 0, 'white', 'A compact, energy-efficient heater for warming up small spaces.'),
(11, 'Halogen Heater', 'heater', 'heater2.jpg', 45.00, 0, 'red white', 'A high-powered halogen heater for quick and intense room heating.'),
(12, 'Nuke Halogen Heater', 'heater', 'heater3.jpg', 40.00, 0, 'red white', 'A portable heater using halogen bulbs to efficiently heat your room.'),
(13, 'Volcano Halogen Heater', 'heater', 'heater4.jpg', 43.00, 0, 'red white', 'A uniquely designed halogen heater that provides intense heat like a volcano.'),
(14, 'Dessert Fan Heater', 'heater', 'heater5.jpg', 38.00, 0, 'white', 'A fan heater designed to keep you warm while enjoying your favorite desserts.'),
(15, 'Blaze Halogen Heater', 'heater', 'heater6.jpg', 30.00, 0, 'white', 'A stylish halogen heater offering instant heat with adjustable settings.'),
(16, 'Summer Fan Heater', 'heater', 'heater7.jpg', 35.00, 0, 'white', ' A fan heater perfect for both cooling in summer and heating in winter.'),
(17, 'Delux Rice Cooker', 'rice cooker', 'rice_cooker5.jpg', 35.00, 0, 'white', 'A high-end rice cooker with advanced features for perfect rice and more.'),
(18, 'Steel Drum Rice Cooker', 'rice cooker', 'rice_cooker6.jpg', 40.00, 0, 'silver', 'A steel drum rice cooker built for heavy-duty cooking and longevity.'),
(19, 'Classic IB Pressure Cooker', 'pressure cooker', 'pressure_cooker1.jpg', 25.00, 0, 'silver', 'A traditional pressure cooker that quickly cooks food while retaining nutrients.'),
(20, 'Classic Pressure Cooker', 'pressure cooker', 'pressure_cooker2.jpg', 20.00, 0, 'silver', 'A reliable, classic pressure cooker for fast and flavorful meals.'),
(21, 'Contura IB Pressure Cooker', 'pressure cooker', 'pressure_cooker3.jpg', 35.00, 0, 'silver', 'An innovative pressure cooker with advanced safety features and efficient cooking.'),
(22, 'Classic Contura IB Pressure Cooker', 'pressure cooker', 'pressure_cooker3.jpg', 35.00, 0, 'silver', 'A classic design with advanced pressure cooking technology for fast meals.'),
(23, 'Contura IB Pressure Cooker', 'pressure cooker', 'pressure_cooker4.jpg', 45.00, 0, 'black', 'A modern pressure cooker combining speed, safety, and ease of use.'),
(24, 'Sauce Pan', 'sauce pan', 'sauce_pan1.jpg', 15.00, 0, 'silver', 'A versatile pan perfect for simmering sauces, soups, and cooking small quantities.'),
(25, 'Powder Coated Sauce Pan', 'sauce pan', 'sauce_pan2.jpg', 18.00, 0, 'silver', 'A sauce pan with a durable powder-coated finish for easy cooking and cleaning.'),
(26, 'Hard Anodised Sauce Pan', 'sauce pan', 'sauce_pan3.jpg', 20.00, 0, 'black', ' hard anodized sauce pan offering superior durability and non-stick properties.'),
(27, '3 Jar Mixture', 'mixture', 'mixture1.jpg', 35.00, 0, 'white', 'A delightful three-jar mixture featuring unique blends for versatile flavor and culinary creativity.'),
(28, '2 Jar Mixture', 'mixture', 'mixture3.jpg', 35.00, 0, 'white', 'A dynamic duo of jars offering complementary flavors for endless culinary possibilities.');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_email`, `user_password`) VALUES
(1, 'second', 'second@gmail.com', '$2y$10$emuqTmgkOZkbisBdXfDnAe82TwmmCYcdlOA5c9Csj8u30wFPKO0Ha'),
(3, 'third', 'third@gmail.com', '$2y$10$lSl6L1dZbMAKAvu5HpYr1OhNXNWt0OKKwbjR2PKffWC20mtVoh73K'),
(4, 'aser', 'aser@gmail.com', '$2y$10$QD7/3JWLr52aKA5J8dBtfucBGf/cIv.1D2Ba6gRtby1bWvZKvsBaq');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `UX_Constraint` (`user_email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
