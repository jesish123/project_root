-- phpMyAdmin SQL Dump
-- version 5.2.3-1.el10_2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 02, 2026 at 05:16 AM
-- Server version: 10.11.15-MariaDB
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4s250006`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(50) NOT NULL,
  `location` varchar(200) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 50,
  `image_path` varchar(255) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `category`, `location`, `event_date`, `event_time`, `capacity`, `image_path`, `created_by`, `created_at`, `updated_at`) VALUES
(25, 'Web Development Workshop', 'Learn modern web development techniques including PHP, MySQL, and JavaScript. Perfect for beginners and intermediate developers.', 'Technology', 'Tech Hub, Room 301', '2026-02-15', '10:00:00', 50, 'assets/uploads/events/event_697f651db0d35.jfif', 1, '2026-01-31 14:26:34', '2026-02-01 14:37:17'),
(26, 'Annual Music Festival', 'Join us for an amazing day of live music featuring local and international artists. Food and beverages available.', 'Entertainment', 'Central Park Amphitheater', '2026-03-20', '14:00:00', 500, 'assets/uploads/events/event_697f659ff409d.jfif', 1, '2026-01-31 14:26:34', '2026-02-01 14:39:28'),
(27, 'Business Networking Event', 'Connect with entrepreneurs, investors, and business professionals. Great opportunity for startups and established businesses.', 'Business', 'Grand Hotel Conference Hall', '2026-02-28', '18:00:00', 100, 'assets/uploads/events/event_697f654ded0f5.jfif', 1, '2026-01-31 14:26:34', '2026-02-01 14:38:05'),
(28, 'Charity Marathon', 'Run for a cause! All proceeds go to local children\'s hospitals. 5K and 10K routes available.', 'Sports', 'City Stadium', '2026-04-10', '07:00:00', 300, 'assets/uploads/events/event_697f65bf6584c.jfif', 1, '2026-01-31 14:26:34', '2026-02-01 14:39:59'),
(29, 'Art Exhibition Opening', 'Exclusive preview of contemporary art from emerging artists. Wine and cheese reception included.', 'Arts', 'Modern Art Gallery', '2026-02-25', '19:00:00', 75, 'assets/uploads/events/event_697f6539ed7d7.jpeg', 1, '2026-01-31 14:26:34', '2026-02-01 14:37:45'),
(30, 'Cybersecurity Conference', 'Learn about the latest trends in cybersecurity, data protection, and ethical hacking from industry experts.', 'Technology', 'Convention Center Hall A', '2026-03-05', '09:00:00', 200, 'assets/uploads/events/event_697f658c2fa7f.jfif', 1, '2026-01-31 14:26:34', '2026-02-01 14:39:08');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_date` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `event_id`, `user_id`, `registration_date`) VALUES
(8, 25, 3, '2026-02-01 16:52:16');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `mobile`, `role`, `created_at`) VALUES
(1, 'admin', 'admin@eventmanager.com', '$2y$10$GsEcHl.IuPPJ6GZ8cB5iFeDSUM287p4Dv6KHqpE37ee20KNtHKCTC', '9841234567', 'admin', '2026-01-31 14:22:48'),
(3, 'jesishrajbista', 'jesisbista11@gmail.com', '$2y$10$ibey6g5xR.sznoxyVhwbyOlFz3ULiTU8PB/nI9rkNgkYqYE5D7Mw6', '9861633260', 'user', '2026-02-01 12:45:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `idx_event_date` (`event_date`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_title` (`title`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_registration` (`event_id`,`user_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_event_id` (`event_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
