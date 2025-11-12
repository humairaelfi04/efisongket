-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 07, 2025 at 03:01 PM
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
-- Database: `efisongket`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`) VALUES
(18, NULL, 6, 1),
(25, NULL, 9, 1),
(33, NULL, 8, 1),
(38, NULL, 7, 1),
(43, 7, 17, 1),
(50, NULL, 6, 1),
(54, 2, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Songket'),
(2, 'Bordir'),
(3, 'Batik');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `image_bukti` varchar(255) NOT NULL,
  `status` varchar(50) DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL,
  `address` text NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_date`, `image_bukti`, `status`, `total_price`, `payment_method`, `address`, `created_at`) VALUES
(30, 2, '2024-12-26 11:29:43', '1735212583_WhatsApp Image 2024-12-18 at 21.21.32_6c1de5c0.jpg', 'confirm', 1000000.00, 'bank_transfer', 'Solok Selatan', '2024-12-26'),
(31, 3, '2024-12-26 11:31:35', '1735212695_WhatsApp Image 2024-12-18 at 21.21.32_6c1de5c0.jpg', 'confirm', 3500000.00, 'bank_transfer', 'Gunung Pangilun', '2024-12-26'),
(32, 7, '2024-12-29 13:50:08', '1735480208_WhatsApp Image 2024-12-18 at 21.21.32_6c1de5c0.jpg', 'confirm', 4700000.00, 'bank_transfer', 'Komplek Cemara 1 Blok CC. 6', '2024-12-29'),
(33, 3, '2025-01-07 05:01:43', '1736226103_carYellow.png', 'pending', 3800000.00, 'bank_transfer', 'pdg', '2025-01-07'),
(35, 3, '2025-01-07 05:09:58', '1736226598_WhatsApp Image 2024-12-18 at 21.21.32_6c1de5c0.jpg', 'confirm', 350000.00, 'bank_transfer', 'solok', '2025-01-07'),
(37, 3, '2025-01-07 12:20:56', '1736252456_carYellow.jpg', 'confirm', 300000.00, 'bank_transfer', 'steba', '2025-01-07');

-- --------------------------------------------------------

--
-- Table structure for table `order_details`
--

CREATE TABLE `order_details` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_details`
--

INSERT INTO `order_details` (`id`, `order_id`, `product_id`, `quantity`, `subtotal`) VALUES
(22, 30, 12, 1, 1000000.00),
(23, 31, 7, 1, 3500000.00),
(24, 32, 6, 1, 3800000.00),
(25, 32, 15, 1, 300000.00),
(26, 32, 20, 1, 600000.00),
(27, 33, 5, 1, 3800000.00),
(28, 35, 14, 1, 350000.00),
(29, 37, 15, 1, 300000.00);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `category_id`, `stock`, `image`, `created_at`) VALUES
(5, 'Songket Balapak Banyak Motif Benang Dua Dua', 'Songket Balapak Banyak Motif Benang Dua adalah kain tenun tradisional khas yang mencerminkan keindahan dan kekayaan budaya lokal. Kain ini memiliki ciri khas berupa penggunaan banyak motif yang kompleks, biasanya berupa pola geometris, flora, atau simbol tradisional yang penuh makna.', 3800000.00, 1, 0, '1734539098_1 (38).jpg', '2024-12-18 16:24:58'),
(6, 'Songket Balapak Biru Tosca Motif Kombinasi Suji Cair', '', 3800000.00, 1, 1, '1734539191_1 (1).jpg', '2024-12-18 16:26:31'),
(7, 'Songket Balapak Kombinasi Suji Cair Pink Baby Silver', '', 3500000.00, 1, 1, '1734539251_1 (2).jpg', '2024-12-18 16:27:31'),
(8, 'Songket Balapak Maroon', '', 3500000.00, 1, 1, '1734539294_1 (3).jpg', '2024-12-18 16:28:14'),
(9, 'Songket Balapak Maroon Silver Salendang Kombinasi Suji Cair', '', 3500000.00, 1, 1, '1734539344_1 (4).jpg', '2024-12-18 16:29:04'),
(14, 'Batik Kain Motif Cap Baby Pink', 'Coklat', 350000.00, 3, 0, '1735468933_bahan batik cap (350.000).jpg', '2024-12-29 10:42:13'),
(15, 'Batik Set Sarung Selendang', 'Coklat', 300000.00, 3, 0, '1735478458_satu set sarung selendang (300.000).jpg', '2024-12-29 13:20:58'),
(16, 'Selendang Bordir Hitam', 'Hitam', 600000.00, 2, 1, '1735478724_Selendang Bordir Hitam (600.000).jpg', '2024-12-29 13:25:24'),
(17, 'Selendang Bordir Merah', 'Merah', 600000.00, 2, 1, '1735478755_Selendang Bordir Merah (600.000).jpg', '2024-12-29 13:25:55'),
(18, 'Selendang Bordir Maroon', 'Maroon', 600000.00, 2, 1, '1735478785_Selendang Bordir Maroon (600.000).jpg', '2024-12-29 13:26:25'),
(19, 'Selendang Bordir Putih', 'Putih', 600000.00, 2, 1, '1735478833_Selendang Bordir Putih (600.000).jpg', '2024-12-29 13:27:13'),
(20, 'Selendang Bordir Ungu', 'Ungu', 600000.00, 2, 1, '1735478858_Selendang Bordir Ungu (600.000).jpg', '2024-12-29 13:27:38'),
(21, 'sdhsjk', 'daja', 2000.00, 1, 2, '1736254092_carYellow.png', '2025-01-07 12:48:12');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `transaction_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `total_price` decimal(10,2) NOT NULL,
  `image_bukti` varchar(255) NOT NULL,
  `status` enum('pending','completed','cancelled') DEFAULT 'pending',
  `address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `hp` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `level` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `fullname`, `hp`, `email`, `password`, `created_at`, `level`) VALUES
(1, '', 'Adit', '081268808096', 'bogengchange123@gmail.com', '202cb962ac59075b964b07152d234b70', '2024-12-16 07:53:55', 'customer'),
(2, '', 'owner', '081268808096', 'admin@gmail.com', '202cb962ac59075b964b07152d234b70', '2024-12-17 18:41:52', 'admin'),
(3, '', 'Humaira Elfi Putri', '091030139811', 'humairaelfiputri@gmail.com', 'f5c019b942c61735862fcb6b2176d3bd', '2024-12-19 08:28:42', 'customer'),
(4, '', 'calista monica alfi', '0983018310', 'calista@gmail.com', '93fc1e28bc17af6420552b746af10f4f', '2024-12-20 19:12:34', 'customer'),
(5, '', 'salti', '08172819219', 'salti@gmail.com', '167636eaddff0ab2df527de598942054', '2024-12-20 19:17:13', 'customer'),
(6, '', 'Yuni Permata Sari', '0818278123', 'yuni@gmail.com', '6b9d6ba55e4f27b1eb5ab5ca05d160a4', '2024-12-26 11:20:50', 'customer'),
(7, '', 'ija', '0938198319', 'ija@gmail.com', '991deb2f730e82bd01e740824e582bbb', '2024-12-29 13:44:40', 'customer'),
(8, '', 'zidan', '019301302', 'zidan@gmail.com', 'dda542322951ee590e8cb5dc932f676b', '2025-01-07 12:22:55', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `order_details`
--
ALTER TABLE `order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transactions_ibfk_1` (`order_id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `order_details`
--
ALTER TABLE `order_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_details`
--
ALTER TABLE `order_details`
  ADD CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `transaction_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
