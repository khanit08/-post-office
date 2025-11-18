-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2024 at 02:16 PM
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
-- Database: `pai`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `sender_name` varchar(255) NOT NULL,
  `sender_house_no` varchar(50) NOT NULL,
  `sender_village` varchar(255) DEFAULT NULL,
  `sender_alley` varchar(255) DEFAULT NULL,
  `sender_subdistrict` varchar(255) DEFAULT NULL,
  `sender_district` varchar(255) DEFAULT NULL,
  `sender_province` varchar(255) DEFAULT NULL,
  `sender_phone` varchar(20) DEFAULT NULL,
  `receiver_name` varchar(255) NOT NULL,
  `receiver_house_no` varchar(50) NOT NULL,
  `receiver_village` varchar(255) DEFAULT NULL,
  `receiver_alley` varchar(255) DEFAULT NULL,
  `receiver_subdistrict` varchar(255) DEFAULT NULL,
  `receiver_district` varchar(255) DEFAULT NULL,
  `receiver_province` varchar(255) DEFAULT NULL,
  `receiver_phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `sender_name`, `sender_house_no`, `sender_village`, `sender_alley`, `sender_subdistrict`, `sender_district`, `sender_province`, `sender_phone`, `receiver_name`, `receiver_house_no`, `receiver_village`, `receiver_alley`, `receiver_subdistrict`, `receiver_district`, `receiver_province`, `receiver_phone`, `created_at`) VALUES
(10, 'casdc', 'fdf', 'fdsf', 'fsd', 'fds', 'fsdf', 'ขอนแก่น', 'dgfd', 'ดหกดก', 'retre', 'casdc', 'casdc', 'casdc', 'casdc', 'กรุงเทพฯ', '152315', '2024-12-07 14:22:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
