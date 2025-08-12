-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 12, 2025 at 04:40 AM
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
-- Database: `portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `portfolios`
--

CREATE TABLE `portfolios` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `project_title` varchar(255) DEFAULT NULL,
  `project_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `portfolios`
--

INSERT INTO `portfolios` (`id`, `user_id`, `title`, `description`, `file_path`, `created_at`, `project_title`, `project_description`) VALUES
(2, 1, '', NULL, NULL, '2025-07-08 15:40:01', 'randolph', 'aadsadsa'),
(3, 1, '', NULL, NULL, '2025-07-08 16:23:28', 'asdasd', 'sadasdsa'),
(4, 9, '', NULL, NULL, '2025-07-25 15:35:33', 'randolph', 'sadas'),
(5, 9, '', NULL, NULL, '2025-07-25 15:36:56', 'ada', 'adad'),
(6, 1, '', NULL, NULL, '2025-08-03 01:46:46', 'the 3 cats and 1 turtle', 'cats and trutle '),
(7, 10, '', NULL, NULL, '2025-08-03 02:06:23', 'the 3 cats and 1 turtle', '2131313');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `interests` varchar(255) DEFAULT NULL,
  `profile_completed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `full_name`, `location`, `profile_picture`, `phone`, `gender`, `interests`, `profile_completed`) VALUES
(1, '', '$2y$10$n6/Lx93ZRZrFX0CKMFqAjeZLVufF1WeaVkb.ec3ONwSGVeWX0qmhO', 'barbecho092@gmail.com', 'Randolph Barbecho', 'Cebu City', 'profile_688ebf4d8b94b5.33260400.jpg', '09322636042', 'Male', '', 1),
(9, '', '$2y$10$g.WWGcu6ssVd/tj4FiHGmu6UaS/0/Iv/k93mUZBbxDjqOF8.Uat9S', 'handsome.ranskie@gmail.com', 'Randolph Barbecho', NULL, 'profile_6883b104dd63e6.12972072.jpg', NULL, NULL, NULL, 0),
(10, '', '$2y$10$GrOFH0gINDLCmoSnZ1AGkO246A9n13fqM0F7biHABCMN2U.ByMJti', 'barbecho093@gmail.com', 'Randolph Barbecho', NULL, NULL, NULL, NULL, NULL, 0),
(11, '', '$2y$10$eaQ8ZTiLxzZ5.lbHmRfeUufFjsD5IKV3xpEYqN4WbCi1WZLy8bPta', 'randolph@gmail.com', 'Randolph Barbecho', NULL, NULL, NULL, NULL, NULL, 1),
(12, '', '$2y$10$RjM./JPr79Y3QdrW77qXPupyb/TXhuEDioBtYQ.mq8MJWqiWKcJRG', 'two@gmail.com', 'Randolph Barbecho', 'Cebu City', NULL, '09322636042', 'Male', 'wadad', 0),
(13, '', '$2y$10$cIQgJkNp6aBfRH7eoB9JXuI5DlM3Zgibexq0uEdyikoKOVulD5V7K', 'inday@gmail.com', 'inday', 'Cebu City', NULL, '09322636042', 'Male', 'Portfolio', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `portfolios`
--
ALTER TABLE `portfolios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `portfolios`
--
ALTER TABLE `portfolios`
  ADD CONSTRAINT `portfolios_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
