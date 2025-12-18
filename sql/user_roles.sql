-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jul 11, 2022 at 04:13 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `worldwaferdb_test`
--

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `id` int(11) NOT NULL,
  `role` enum('super_admin','admin','wafer_service_engineer','internal_registrant','accountant','sales','shipping','purchasing','sample_admin','sample_engineer','production_admin','production_engineer','sample_internal_registrant','production_internal_registrant') NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `role_type` tinyint(4) NOT NULL DEFAULT 0 COMMENT ' ''0'' => ''all'',''1'' => ''WWW'',''2'' => ''Production Control'',''3'' => ''Sample Wafer''',
  `internal_priority` tinyint(4) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`id`, `role`, `status`, `role_type`, `internal_priority`, `created_by`, `created`, `modified`) VALUES
(1, 'admin', 'active', 1, 2, 0, '2017-11-15 06:14:45', '2022-05-20 09:45:23'),
(2, 'wafer_service_engineer', 'active', 1, 3, 0, '2017-11-15 06:39:07', '2022-05-20 09:45:23'),
(3, 'internal_registrant', 'active', 1, 8, 0, '2017-11-15 06:39:21', '2022-05-20 09:45:23'),
(4, 'accountant', 'active', 1, 4, 3, '2018-03-06 12:37:16', '2022-05-20 09:45:23'),
(5, 'super_admin', 'active', 0, 1, 0, '2017-11-21 05:02:54', '2022-05-20 09:45:23'),
(6, 'sales', 'active', 1, 5, 3, '2018-01-08 13:11:57', '2022-05-20 09:45:23'),
(7, 'shipping', 'active', 1, 6, 3, '2018-01-08 13:11:57', '2022-05-20 09:45:23'),
(8, 'purchasing', 'active', 1, 7, 3, '2018-01-08 13:11:57', '2022-05-20 09:45:23'),
(9, 'production_admin', 'active', 2, 0, 222, '2022-03-14 10:44:10', '2022-05-06 08:18:49'),
(10, 'production_engineer', 'active', 2, 0, 222, '2022-03-14 10:44:10', '2022-05-06 08:18:49'),
(11, 'sample_admin', 'active', 3, 0, 222, '2022-05-06 08:18:49', NULL),
(12, 'sample_engineer', 'active', 3, 0, 222, '2022-05-06 08:18:49', NULL),
(13, 'sample_internal_registrant', 'active', 3, 0, 222, '2022-05-06 08:18:49', NULL),
(14, 'production_internal_registrant', 'active', 2, 0, 222, '2022-05-06 08:18:49', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user_roles`
--
ALTER TABLE `user_roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
