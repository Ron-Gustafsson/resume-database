-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 11.08.2025 klo 08:15
-- Palvelimen versio: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `resume-database`
--

-- --------------------------------------------------------

--
-- Rakenne taululle `education`
--

CREATE TABLE `education` (
  `profile_id` int(11) NOT NULL,
  `institution_id` int(11) NOT NULL,
  `rank` int(11) DEFAULT NULL,
  `year` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vedos taulusta `education`
--

INSERT INTO `education` (`profile_id`, `institution_id`, `rank`, `year`) VALUES
(2, 2, 1, 2022),
(3, 3, 1, 2024),
(4, 1, 1, 2021),
(5, 5, 1, 2023),
(6, 4, 1, 2025),
(7, 5, 1, 2022),
(8, 2, 1, 2024),
(9, 3, 1, 2023),
(10, 4, 1, 2022),
(11, 6, 1, 2000);

-- --------------------------------------------------------

--
-- Rakenne taululle `institution`
--

CREATE TABLE `institution` (
  `institution_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vedos taulusta `institution`
--

INSERT INTO `institution` (`institution_id`, `name`) VALUES
(1, 'Helsinki Business College'),
(6, 'Lukio'),
(2, 'Metropolia University of Applied Sciences'),
(4, 'Oulu University of Applied Sciences'),
(3, 'Tampere University of Applied Sciences'),
(5, 'Turku Vocational Institute');

-- --------------------------------------------------------

--
-- Rakenne taululle `position`
--

CREATE TABLE `position` (
  `position_id` int(11) NOT NULL,
  `profile_id` int(11) DEFAULT NULL,
  `rank` int(11) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vedos taulusta `position`
--

INSERT INTO `position` (`position_id`, `profile_id`, `rank`, `year`, `description`) VALUES
(2, 2, 1, 2023, 'Provided IT support in school environment.'),
(3, 3, 1, 2024, 'Worked on backend APIs with Django.'),
(4, 4, 1, 2022, 'Resolved software issues remotely.'),
(5, 5, 1, 2023, 'Tested applications with Selenium.'),
(6, 6, 1, 2025, 'Designed REST APIs.'),
(7, 7, 1, 2021, 'Helped students with login and printing problems.'),
(8, 8, 1, 2024, 'Developed websites with HTML, CSS, JS.'),
(9, 9, 1, 2023, 'Optimized MySQL queries.'),
(10, 10, 1, 2022, 'Installed and configured network equipment.'),
(12, 11, 1, 2008, 'Tuotannonsuunnittelija');

-- --------------------------------------------------------

--
-- Rakenne taululle `profile`
--

CREATE TABLE `profile` (
  `profile_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` text DEFAULT NULL,
  `last_name` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `headline` text DEFAULT NULL,
  `summary` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vedos taulusta `profile`
--

INSERT INTO `profile` (`profile_id`, `user_id`, `first_name`, `last_name`, `email`, `headline`, `summary`) VALUES
(2, 1, 'Mikko', 'Sysadmin', 'mikko.sys@example.com', 'IT Support Specialist', 'Experienced in hardware troubleshooting and helpdesk operations.'),
(3, 1, 'Sara', 'Code', 'sara.code@example.com', 'Fullstack Developer', 'Fullstack developer with Python and JavaScript background.'),
(4, 1, 'Jari', 'Itkonen', 'jari.it@example.com', 'IT Support Technician', 'Handles software installation, basic networking and remote support.'),
(5, 1, 'Emma', 'Tester', 'emma.test@example.com', 'QA Tester', 'Interested in test automation and bug tracking tools.'),
(6, 1, 'Leo', 'Backend', 'leo.backend@example.com', 'Backend Developer', 'Building APIs with PHP and Node.js.'),
(7, 1, 'Laura', 'Support', 'laura.support@example.com', 'Helpdesk Operator', 'Customer-focused IT support worker.'),
(8, 1, 'Ville', 'Webdev', 'ville.web@example.com', 'Web Developer', 'HTML/CSS/JS enthusiast working on UI/UX.'),
(9, 1, 'Elina', 'DBAdmin', 'elina.db@example.com', 'Database Administrator', 'Specializes in MySQL and data optimization.'),
(10, 1, 'Timo', 'Network', 'timo.net@example.com', 'Network Technician', 'Maintains and configures local area networks.'),
(11, 1, 'Johanna', 'Salo', 'johanna.salo@valio.fi', 'Tuotannonsuunnittelija', 'Suunnittelen tuotantoa.'),
(12, 2, 'gfsdxg', 'drfxgdg', '@', 'vdsxf', 'sdxv');

-- --------------------------------------------------------

--
-- Rakenne taululle `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(128) DEFAULT NULL,
  `email` varchar(128) DEFAULT NULL,
  `password` varchar(128) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Vedos taulusta `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`) VALUES
(1, 'DemoAdmin', 'admin@example.com', '$2a$12$RJKBuKTtSvrcHz7Y0aZtr.URqk2D39PXOA3CReOlXc1kYBExGFTOe'),
(2, 'Johanna Salo', 'johanna.salo@valio.fi', '$2y$10$1XRiFW8WBmhE8CAR0AaS/.Q1FtHn.8iCHhuBYcKfa3SKGkfnv3ebG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`profile_id`,`institution_id`),
  ADD KEY `education_ibfk_2` (`institution_id`);

--
-- Indexes for table `institution`
--
ALTER TABLE `institution`
  ADD PRIMARY KEY (`institution_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `position`
--
ALTER TABLE `position`
  ADD PRIMARY KEY (`position_id`),
  ADD KEY `position_ibfk_1` (`profile_id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`profile_id`),
  ADD KEY `profile_ibfk_2` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `email` (`email`),
  ADD KEY `password` (`password`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `institution`
--
ALTER TABLE `institution`
  MODIFY `institution_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `position`
--
ALTER TABLE `position`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `profile`
--
ALTER TABLE `profile`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Rajoitteet vedostauluille
--

--
-- Rajoitteet taululle `education`
--
ALTER TABLE `education`
  ADD CONSTRAINT `education_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `profile` (`profile_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `education_ibfk_2` FOREIGN KEY (`institution_id`) REFERENCES `institution` (`institution_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Rajoitteet taululle `position`
--
ALTER TABLE `position`
  ADD CONSTRAINT `position_ibfk_1` FOREIGN KEY (`profile_id`) REFERENCES `profile` (`profile_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Rajoitteet taululle `profile`
--
ALTER TABLE `profile`
  ADD CONSTRAINT `profile_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
