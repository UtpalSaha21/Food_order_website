-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2025 at 02:28 PM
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
-- Database: `food_order`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `full_name`, `user_name`, `password`) VALUES
(7, 'Utpal Saha', 'utpal', '315eb115d98fcbad39ffc5edebd669c9'),
(15, 'komla', 'ks', '25d55ad283aa400af464c76d713c07ad'),
(17, 'administrator', 'admin', '21232f297a57a5a743894a0e4a801fc3'),
(21, 'prianka ', 'komla', '21232f297a57a5a743894a0e4a801fc3');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `title`, `image_name`, `featured`, `active`) VALUES
(3, 'Pizza', 'Food_Category_304.jpg', 'yes', 'yes'),
(5, 'Burger', 'Food_Category_806.jpg', 'yes', 'yes'),
(6, 'MoMo', 'Food_Category_762.jpg', 'yes', 'yes'),
(7, 'komla', 'Food_Category_764.jpg', 'yes', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`id`, `title`, `description`, `price`, `image_name`, `category_id`, `featured`, `active`) VALUES
(5, 'Chiken Burger', 'with chese ', 3.00, 'Food_Name_2795.jpg', 5, 'yes', 'yes'),
(6, 'Chiken Pizza', 'with garlic and onion', 7.99, 'Food_Name_9159.jpg', 3, 'yes', 'yes'),
(7, 'chiken Momo', 'with sauce', 3.00, 'Food_Name_7612.jpg', 6, 'no', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `id` int(10) UNSIGNED NOT NULL,
  `food` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_contact` varchar(20) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`id`, `food`, `price`, `qty`, `total`, `order_date`, `status`, `customer_name`, `customer_contact`, `customer_email`, `customer_address`) VALUES
(1, 'Chiken Burger', 3.00, 2, 6.00, '2025-08-15 07:01:37', 'Delivered', 'vnvnv', '01923347705', 'dadasd@gmail.com', '6,dbabdaj,khusdsjd'),
(2, 'Chiken Burger', 3.00, 2, 6.00, '2025-08-15 07:02:44', 'Delivered', 'vnvn', '01923347705', 'dadasd@gmail.com', '6,dbabdaj,khusdsjd'),
(3, 'Chiken Pizza', 7.99, 3, 23.97, '2025-08-15 07:03:25', 'Delivered', 'rtrfdg', '65675754754', 'dgfgfg@gfhfg.hjm', 'dgdhfdh'),
(4, 'Chiken Burger', 3.00, 3, 9.00, '2025-08-15 07:06:02', 'Delivered', 'utpal', '42342345435', 'ddgfgh@dgd.com', 'gjfdjhfdh'),
(5, 'Chiken Pizza', 7.99, 1, 7.99, '2025-08-15 07:09:47', 'Delivered', 'Utpal Saha', '01923347708', 'tilay82907@exweme.com', 'jgjjfdj'),
(6, 'chiken Momo', 3.00, 1, 3.00, '2025-08-15 07:10:13', 'Cancelled', 'dele', '42342345435', 'km4@gmao.com', 'dgdgd'),
(7, 'chiken Momo', 3.00, 3, 9.00, '2025-08-15 07:10:55', 'Delivered', 'abs', '01923347708', 'km4@gmao.com', 'dgdgdg'),
(8, 'Chiken Burger', 3.00, 1, 3.00, '2025-08-15 07:13:12', 'On Delivery', 'dfgdg', '65675754754', 'dfdgd@gm.com', 'fbfdhdfs');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
