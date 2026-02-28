-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 28, 2026 at 04:41 PM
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
-- Database: `online_quiz`
--

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `question_text` text DEFAULT NULL,
  `option_a` varchar(255) DEFAULT NULL,
  `option_b` varchar(255) DEFAULT NULL,
  `option_c` varchar(255) DEFAULT NULL,
  `option_d` varchar(255) DEFAULT NULL,
  `correct_option` char(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`) VALUES
(1, 'What does PHP stand for?', 'Personal Home Page', 'Hypertext Preprocessor', 'Private Home Page', 'PHP Hypertext Processor', 'B'),
(2, 'Which language is used for styling web pages?', 'HTML', 'JQuery', 'CSS', 'XML', 'C'),
(3, 'Which of the following is a database management system?', 'MySQL', 'PHP', 'HTML', 'CSS', 'A'),
(4, 'What does HTML stand for?', 'Hyper Text Markup Language', 'High Text Markup Language', 'Hyper Tabular Markup Language', 'None', 'A'),
(5, 'Which symbol is used to access properties of an object in PHP?', '->', '.', '=>', '::', 'A'),
(6, 'Which HTML tag is used to define an internal style sheet?', '<script>', '<css>', '<style>', '<link>', 'C'),
(7, 'What is the default port for MySQL?', '80', '3306', '443', '21', 'B'),
(8, 'In JavaScript, how do you write \"Hello World\" in an alert box?', 'msg(\"Hello World\");', 'alertBox(\"Hello World\");', 'alert(\"Hello World\");', 'console.log(\"Hello World\");', 'C'),
(9, 'Which PHP function is used to open a file?', 'fopen()', 'open_file()', 'file_open()', 'read_file()', 'A'),
(10, 'Which property is used in CSS to change the background color?', 'color', 'bgcolor', 'background-color', 'canvas-color', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `score` int(11) DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `date_taken` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `user_id`, `score`, `total_questions`, `date_taken`) VALUES
(1, 1, 7, 10, '2026-02-17 17:32:30'),
(2, 1, 8, 10, '2026-02-17 17:50:58'),
(3, 1, 9, 10, '2026-02-17 17:53:49'),
(4, 2, 6, 10, '2026-02-20 19:10:28'),
(5, 3, 5, 10, '2026-02-21 08:25:03'),
(6, 3, 5, 10, '2026-02-21 08:27:27'),
(7, 1, 5, 10, '2026-02-24 05:02:12'),
(8, 1, 2, 10, '2026-02-24 05:03:10'),
(9, 2, 9, 10, '2026-02-24 20:27:29'),
(10, 1, 5, 10, '2026-02-25 06:12:24'),
(11, 4, 6, 10, '2026-02-25 06:13:58'),
(12, 1, 1, 10, '2026-02-27 15:07:59'),
(13, 1, 1, 10, '2026-02-27 15:10:50'),
(14, 5, 8, 10, '2026-02-27 15:29:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'Sana', '$2y$10$j4qhJx5OdljIxvJMUczCkuGfmMeUYAE4gA0hHdLo01a6EE2PSyecS', 'user'),
(2, 'Rekha', '$2y$10$csnRxcb.KZ89rW.YYYk0tOkAq3E0kMbhgyjcgkMft4bXpLIKwFm/G', 'user'),
(3, 'Tisha', '$2y$10$cEyunT7naayjR5vH45S0Ku4tD9FaGBjRS4MBd/MS9Y.P3TlbuzWlO', 'user'),
(4, 'Leena', '$2y$10$lj/MbSoqgdG.NOJ0S8NUU.NvJYiB3S/PWZ.IvWAkgpG6QNgZ1n9NO', 'user'),
(5, 'Saloni', '$2y$10$PelZtLDxSecYDt/EO/.LUOa3CPst2LWzCmHlEyghiRSYv2cRaQGpy', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
