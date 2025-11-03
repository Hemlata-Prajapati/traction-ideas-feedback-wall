-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 03:37 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `traction_ideas`
--

-- --------------------------------------------------------

--
-- Table structure for table `suggestions`
--

CREATE TABLE `suggestions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` enum('Feature','Design','Bug','Idea') NOT NULL,
  `votes` int(11) NOT NULL DEFAULT 0,
  `status` enum('Open','Resolved') NOT NULL DEFAULT 'Open',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `suggestions`
--

INSERT INTO `suggestions` (`id`, `user_id`, `title`, `description`, `category`, `votes`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Hemlata', 'Just trying to comment, Thankyou', 'Design', 1, 'Open', '2025-11-02 22:12:49', '2025-11-02 22:17:03'),
(2, 2, 'Hemlata', 'Just trying to comment', 'Design', 0, 'Open', '2025-11-03 20:03:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Admin', 'admin@traction.com', '$2y$10$8upW/8xYfAdYmaCcHAnVt.om9TEzfWc3/HxfmZ1CwjOeMpN7c78le', 'admin', '2025-11-02 21:29:49'),
(2, 'User', 'user@traction.com', '$2y$10$0CkS0TEX49dqAincJVZQAOkuc7a604EPPnHpznr8aKcQh/MD.8o6a', 'user', '2025-11-02 21:29:49');

-- --------------------------------------------------------

--
-- Table structure for table `votes_log`
--

CREATE TABLE `votes_log` (
  `id` int(11) NOT NULL,
  `suggestion_id` int(11) NOT NULL,
  `voter_user_id` int(11) DEFAULT NULL,
  `voter_fingerprint` varchar(64) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `votes_log`
--

INSERT INTO `votes_log` (`id`, `suggestion_id`, `voter_user_id`, `voter_fingerprint`, `created_at`) VALUES
(1, 1, 2, NULL, '2025-11-02 22:15:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `suggestions`
--
ALTER TABLE `suggestions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `votes_log`
--
ALTER TABLE `votes_log`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_vote` (`suggestion_id`,`voter_user_id`),
  ADD UNIQUE KEY `uniq_fp_vote` (`suggestion_id`,`voter_fingerprint`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `suggestions`
--
ALTER TABLE `suggestions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `votes_log`
--
ALTER TABLE `votes_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `suggestions`
--
ALTER TABLE `suggestions`
  ADD CONSTRAINT `suggestions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `votes_log`
--
ALTER TABLE `votes_log`
  ADD CONSTRAINT `votes_log_ibfk_1` FOREIGN KEY (`suggestion_id`) REFERENCES `suggestions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
