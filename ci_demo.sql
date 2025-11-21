-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 21, 2025 at 10:32 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ci_demo`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `dob` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `role`, `status`, `dob`, `created_at`, `updated_at`) VALUES
(1, 'Ankush', 'Tehri', 'ankush@example.com', '', 'user', 1, '1998-05-10', '2025-11-20 10:53:01', NULL),
(2, 'Rahul', 'Sharma', 'rahul@example.com', '', 'user', 1, '1995-08-21', '2025-11-20 10:53:01', NULL),
(5, 'Demo', 'User', 'demo@example.com', '', 'user', 1, '2022-02-20', '2025-11-20 09:05:10', NULL),
(4, 'Jatin Ashok', 'Kumar', 'jatin@example.com', '', 'user', 0, '2002-10-15', '2025-11-20 06:59:42', NULL),
(6, 'Kadeem', 'Knox', 'pyhow@mailinator.com12', '', 'user', 1, '2003-08-03', '2025-11-20 09:07:15', NULL),
(7, 'Brenna', 'Bar', 'wagyzirype@mailinator.com', '', 'user', 1, '1999-12-15', '2025-11-20 10:58:57', '2025-11-21 02:49:16'),
(8, 'Calista', 'Oneill', 'rebaty@mailinator.com', '', 'user', 1, '1986-02-08', '2025-11-21 02:37:16', NULL),
(9, 'Rohit ty', 'Tuteja', 'rohit@yopmail.com', '$2y$10$rvCOea1VO1YcRswHEaBGN.jnYZSPeNR.OD.0Rk0leAQf2k9.Ev4TW', 'user', 1, '1923-12-31', '2025-11-21 04:27:06', '2025-11-21 05:02:55'),
(10, 'Manpreet', 'Singh', 'SINGH@YOPMAIL.COM', '$2y$10$rDd7fpQcRWVb4L32bJjSMutWjjq5DynCNsZ4FddUBcy3CP0YU8/m6', 'admin', 1, '1998-01-11', '2025-11-21 05:27:15', '2025-11-21 05:27:15'),
(11, 'New', 'User', 'user01@yopmail.com', '$2y$10$MQ1802MZjRqEHcsInb0nkOAOawejbmZ25TNszojpkNa4lbGj4fY5q', 'user', 1, '1987-11-11', '2025-11-21 09:37:58', '2025-11-21 09:37:58');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
