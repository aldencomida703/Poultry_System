-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2026 at 06:30 AM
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
-- Database: `db_poultry_inventory`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_chicken`
--

CREATE TABLE `tb_chicken` (
  `chicken_id` int(11) NOT NULL,
  `inventory_id` int(11) DEFAULT NULL,
  `breed` varchar(255) NOT NULL,
  `weight_kg` int(11) DEFAULT 0,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_chicken`
--

INSERT INTO `tb_chicken` (`chicken_id`, `inventory_id`, `breed`, `weight_kg`, `status`) VALUES
(1, 6, 'native', 1, 'Sale'),
(2, NULL, 'native', 2, 'Not Sale'),
(3, 7, 'native', 2, 'Sale'),
(4, 15, 'native', 3, 'Sale'),
(5, NULL, 'native', 4, 'Not Sale'),
(6, NULL, 'native', 4, 'Not Sale'),
(7, 6, 'native', 4, 'Sale'),
(8, 17, 'native', 67, 'Sale'),
(9, 18, 'lk', 8, 'Sale'),
(10, 19, 'b', 8, 'Sale'),
(11, 20, 'native', 4, 'Sale'),
(12, 21, 'm', 4, 'Sale');

-- --------------------------------------------------------

--
-- Table structure for table `tb_customers`
--

CREATE TABLE `tb_customers` (
  `customer_id` int(11) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_no` varchar(50) NOT NULL,
  `address` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_customers`
--

INSERT INTO `tb_customers` (`customer_id`, `last_name`, `first_name`, `email`, `contact_no`, `address`, `user_id`) VALUES
(1, 'Cabrera', 'Ivan', 'cabrera@gmail.com', '094753822643', 'simsiman', 3),
(2, 'Comida', 'Alden', 'alden@gmail.com', '09876541', 'JAniuay', 4),
(3, 'Lucio', 'Cj', 'cj@gmail.com', '0987654321', 'Lambunao', 6),
(4, 'Guzman', 'Joren', 'joren@mn.com', 'asddfnjk', 'Lambunao', 7),
(5, 'comida', 'alden', 'a@gmail.com', '09816776479', 'h', 8);

-- --------------------------------------------------------

--
-- Table structure for table `tb_egg_production`
--

CREATE TABLE `tb_egg_production` (
  `egg_id` int(11) NOT NULL,
  `egg_size_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `date_collected` date NOT NULL,
  `note` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_egg_production`
--

INSERT INTO `tb_egg_production` (`egg_id`, `egg_size_id`, `quantity`, `date_collected`, `note`) VALUES
(1, 1, 100, '2026-05-03', 'morning'),
(2, 2, 10, '2026-05-03', 'morning'),
(3, 3, 15, '2026-05-03', 'afternoon'),
(5, 5, 25, '2026-05-03', 'morning'),
(7, 3, 13, '2026-05-03', 'afternoon'),
(9, 7, 12, '2026-05-18', 'morning'),
(10, 2, 300, '2026-05-19', 'n/a');

-- --------------------------------------------------------

--
-- Table structure for table `tb_egg_size`
--

CREATE TABLE `tb_egg_size` (
  `egg_size_id` int(11) NOT NULL,
  `size` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_egg_size`
--

INSERT INTO `tb_egg_size` (`egg_size_id`, `size`, `description`) VALUES
(1, 'Small', '42g-48g'),
(2, 'Medium', '49g-55g'),
(3, 'Large', '59g-62g'),
(5, 'Jumbo', 'Over 70g'),
(7, 'Extra Small', 'Below 42g'),
(8, 'Block', 'Block for chicken');

-- --------------------------------------------------------

--
-- Table structure for table `tb_inventory`
--

CREATE TABLE `tb_inventory` (
  `inventory_id` int(11) NOT NULL,
  `item_type` varchar(255) NOT NULL,
  `quantity_available` int(11) NOT NULL,
  `unit` varchar(255) NOT NULL,
  `egg_size_id` int(11) DEFAULT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_inventory`
--

INSERT INTO `tb_inventory` (`inventory_id`, `item_type`, `quantity_available`, `unit`, `egg_size_id`, `price`) VALUES
(1, 'Egg', 10, 'pc', 1, 8),
(2, 'Egg', 301, 'pc', 2, 10),
(3, 'Egg', 28, 'pc', 3, 12),
(4, 'Egg', 25, 'pc', 5, 15),
(6, 'Chicken', 4, 'kg', NULL, 100),
(7, 'Chicken', 32, 'kg', NULL, 150),
(10, 'Egg', 12, 'pc', 7, 6),
(12, 'Egg', 80, 'pc', 1, 300),
(13, 'Egg', 80, 'pc', 1, 300),
(14, 'Egg', 810, 'pc', 1, 800),
(15, 'Chicken', 300, 'kg', NULL, 150),
(17, 'Chicken', 67, 'kg', 8, 9),
(18, 'Chicken', 71104, 'kg', 8, 8),
(19, 'Chicken', 5328, 'kg', 8, 800),
(20, 'Chicken', 867, 'kg', 8, 600),
(21, 'Chicken', 2, 'kg', 8, 4);

-- --------------------------------------------------------

--
-- Table structure for table `tb_order`
--

CREATE TABLE `tb_order` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `order_date` date NOT NULL DEFAULT current_timestamp(),
  `total_amount` int(11) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_order`
--

INSERT INTO `tb_order` (`order_id`, `customer_id`, `order_date`, `total_amount`, `payment_method`, `payment_status`, `status`) VALUES
(1, 1, '2026-05-05', 540, 'Cash', 'Paid', 'Delivered'),
(2, 1, '2026-05-08', 236, 'GCash', 'Paid', 'Delivered'),
(3, 1, '2026-05-08', 200, 'Bank Transfer', 'Pending', 'Pending'),
(4, 4, '2026-05-19', 11100, 'Cash', 'Pending', 'Delivered'),
(5, 4, '2026-05-19', 150, 'Cash', 'Pending', 'Cancelled'),
(6, 5, '2026-07-16', 120, 'Cash', 'Paid', 'Delivered');

-- --------------------------------------------------------

--
-- Table structure for table `tb_order_details`
--

CREATE TABLE `tb_order_details` (
  `order_detail_id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_order_details`
--

INSERT INTO `tb_order_details` (`order_detail_id`, `order_id`, `inventory_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 6, 5, 100, 500),
(2, 1, 1, 5, 8, 40),
(3, 2, 1, 2, 8, 16),
(4, 2, 2, 2, 10, 20),
(5, 2, 6, 2, 100, 200),
(6, 3, 6, 2, 100, 200),
(7, 4, 6, 111, 100, 11100),
(8, 5, 7, 1, 150, 150),
(9, 6, 21, 30, 4, 120);

-- --------------------------------------------------------

--
-- Table structure for table `tb_sales`
--

CREATE TABLE `tb_sales` (
  `sale_id` int(11) NOT NULL,
  `sale_date` date NOT NULL DEFAULT current_timestamp(),
  `total_amount` int(11) NOT NULL,
  `payment_method` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_sales`
--

INSERT INTO `tb_sales` (`sale_id`, `sale_date`, `total_amount`, `payment_method`) VALUES
(1, '2026-05-04', 15500, 'Cash'),
(2, '2026-05-18', 1200, 'Cash'),
(3, '2026-05-19', 1800, 'GCash'),
(4, '2026-05-19', 174, 'Cash'),
(5, '2026-05-19', 160, 'Cash'),
(6, '2026-05-19', 160, 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `tb_sales_details`
--

CREATE TABLE `tb_sales_details` (
  `sale_detail_id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_sales_details`
--

INSERT INTO `tb_sales_details` (`sale_detail_id`, `sale_id`, `inventory_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 6, 23, 100, 2300),
(2, 1, 7, 88, 150, 13200),
(3, 2, 6, 12, 100, 1200),
(4, 3, 7, 12, 150, 1800),
(5, 4, 1, 13, 8, 104),
(6, 4, 2, 7, 10, 70),
(7, 5, 1, 20, 8, 160),
(8, 6, 1, 20, 8, 160);

-- --------------------------------------------------------

--
-- Table structure for table `tb_staff`
--

CREATE TABLE `tb_staff` (
  `staff_id` int(11) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact_no` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `user_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_staff`
--

INSERT INTO `tb_staff` (`staff_id`, `last_name`, `first_name`, `email`, `contact_no`, `address`, `user_id`) VALUES
(1, 'cabrera', 'ivan', 'ivan@gmail.com', '098210123', 'calinog', 2),
(2, 'Comida', 'Alden', 'aldencomida4@gmail', '0987654321', 'Janiuay', 5);

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`user_id`, `username`, `password`, `role`) VALUES
(1, 'admin', 'admin', 'admin'),
(2, 'cabrera', 'ivan', 'staff'),
(3, 'ivan', 'cabrera', 'customer'),
(4, 'alden', '123', 'customer'),
(5, 'staff', 'staff', 'staff'),
(6, 'cj', 'lucio', 'customer'),
(7, 'joren', 'joren', 'customer'),
(8, '456', '456', 'customer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_chicken`
--
ALTER TABLE `tb_chicken`
  ADD PRIMARY KEY (`chicken_id`),
  ADD KEY `inventory_id` (`inventory_id`);

--
-- Indexes for table `tb_customers`
--
ALTER TABLE `tb_customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_egg_production`
--
ALTER TABLE `tb_egg_production`
  ADD PRIMARY KEY (`egg_id`),
  ADD KEY `egg_size_id` (`egg_size_id`);

--
-- Indexes for table `tb_egg_size`
--
ALTER TABLE `tb_egg_size`
  ADD PRIMARY KEY (`egg_size_id`);

--
-- Indexes for table `tb_inventory`
--
ALTER TABLE `tb_inventory`
  ADD PRIMARY KEY (`inventory_id`),
  ADD UNIQUE KEY `inventory_id` (`inventory_id`,`egg_size_id`),
  ADD KEY `egg_size_id` (`egg_size_id`);

--
-- Indexes for table `tb_order`
--
ALTER TABLE `tb_order`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `tb_order_details`
--
ALTER TABLE `tb_order_details`
  ADD PRIMARY KEY (`order_detail_id`),
  ADD KEY `inventory_id` (`inventory_id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `tb_sales`
--
ALTER TABLE `tb_sales`
  ADD PRIMARY KEY (`sale_id`);

--
-- Indexes for table `tb_sales_details`
--
ALTER TABLE `tb_sales_details`
  ADD PRIMARY KEY (`sale_detail_id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `inventory_id` (`inventory_id`);

--
-- Indexes for table `tb_staff`
--
ALTER TABLE `tb_staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_chicken`
--
ALTER TABLE `tb_chicken`
  MODIFY `chicken_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tb_customers`
--
ALTER TABLE `tb_customers`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tb_egg_production`
--
ALTER TABLE `tb_egg_production`
  MODIFY `egg_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tb_egg_size`
--
ALTER TABLE `tb_egg_size`
  MODIFY `egg_size_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_inventory`
--
ALTER TABLE `tb_inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tb_order`
--
ALTER TABLE `tb_order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_order_details`
--
ALTER TABLE `tb_order_details`
  MODIFY `order_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tb_sales`
--
ALTER TABLE `tb_sales`
  MODIFY `sale_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tb_sales_details`
--
ALTER TABLE `tb_sales_details`
  MODIFY `sale_detail_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tb_staff`
--
ALTER TABLE `tb_staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tb_users`
--
ALTER TABLE `tb_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tb_chicken`
--
ALTER TABLE `tb_chicken`
  ADD CONSTRAINT `tb_chicken_ibfk_1` FOREIGN KEY (`inventory_id`) REFERENCES `tb_inventory` (`inventory_id`);

--
-- Constraints for table `tb_customers`
--
ALTER TABLE `tb_customers`
  ADD CONSTRAINT `tb_customers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`user_id`);

--
-- Constraints for table `tb_egg_production`
--
ALTER TABLE `tb_egg_production`
  ADD CONSTRAINT `tb_egg_production_ibfk_1` FOREIGN KEY (`egg_size_id`) REFERENCES `tb_egg_size` (`egg_size_id`);

--
-- Constraints for table `tb_inventory`
--
ALTER TABLE `tb_inventory`
  ADD CONSTRAINT `egg_size_id` FOREIGN KEY (`egg_size_id`) REFERENCES `tb_egg_size` (`egg_size_id`);

--
-- Constraints for table `tb_order`
--
ALTER TABLE `tb_order`
  ADD CONSTRAINT `tb_order_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `tb_customers` (`customer_id`);

--
-- Constraints for table `tb_order_details`
--
ALTER TABLE `tb_order_details`
  ADD CONSTRAINT `tb_order_details_ibfk_2` FOREIGN KEY (`inventory_id`) REFERENCES `tb_inventory` (`inventory_id`),
  ADD CONSTRAINT `tb_order_details_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `tb_order` (`order_id`);

--
-- Constraints for table `tb_sales_details`
--
ALTER TABLE `tb_sales_details`
  ADD CONSTRAINT `tb_sales_details_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `tb_sales` (`sale_id`),
  ADD CONSTRAINT `tb_sales_details_ibfk_2` FOREIGN KEY (`inventory_id`) REFERENCES `tb_inventory` (`inventory_id`);

--
-- Constraints for table `tb_staff`
--
ALTER TABLE `tb_staff`
  ADD CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
