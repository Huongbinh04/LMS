-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 15, 2025 at 09:40 AM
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
-- Database: `lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `assignment_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignments`
--

INSERT INTO `assignments` (`assignment_id`, `course_id`, `title`, `description`, `due_date`) VALUES
(1, 1, 'What is Intrusion prevention system?', NULL, '2025-01-05'),
(3, 3, 'What is Intrusion prevention system?', NULL, '2025-01-05'),
(4, 3, 'What is Python?', NULL, '2025-11-22'),
(5, 3, 'What is Python?', NULL, '2025-12-01'),
(6, 4, 'Introductory IT knowledge', NULL, '2025-09-22');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT 0.00,
  `instructor_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `duration` varchar(100) DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `title`, `description`, `image`, `price`, `instructor_id`, `created_at`, `duration`) VALUES
(1, 'PHP for Beginners', 'Learn PHP basics and build your first website', 'images/courses_1754624665_3240.jpg', 50.00, 2, '2025-07-26 10:05:16', '60 minute'),
(2, 'Advanced Java Programming', 'Master Java with OOP and enterprise apps', 'images/Java.jpg', 80.00, 3, '2025-07-26 10:05:16', '90 minute'),
(3, 'Python for Data Science', 'Analyze data and build ML models with Python', 'images/Python.jpg', 60.00, 2, '2025-07-26 10:05:16', '120 minute'),
(4, 'Web Development Bootcamp', 'Full-stack development: HTML, CSS, JS, PHP', 'images/web_development.jpg', 100.00, 2, '2025-07-26 10:05:16', '90 minute'),
(5, 'Cybersecurity Essentials', 'Secure systems and prevent cyber attacks', 'images/Cyber_Security.jpg', 90.00, 3, '2025-07-26 10:05:16', '150 minute'),
(6, 'CSS', 'Learn how to use CSS to create beautiful and professional web interfaces. You will learn:  Basic structure of CSS  How to format text, images  Layout with Flexbox and Grid  Responsive design  Basic animation effects  Final project: Create a landing page', 'images/course_1753694707_3095.webp', 95.00, 3, '2025-07-28 09:25:07', '100 minute'),
(9, 'Introductory IT knowledge', 'Introductory IT Knowledge is a beginner-level course that gives students a basic understanding of Information Technology.\r\nIn this course, you will learn.\r\n\r\nWhat computers are and how they work.\r\n\r\nCommon computer hardware and software.\r\n\r\nHow to use the internet safely and effectively.\r\n\r\nBasic skills in word processing, spreadsheets, and presentations.\r\n\r\nAn introduction to networks, data, and security.\r\n\r\nThis course is for people who are new to IT and want to build a strong foundation for further learning or for everyday work.', 'images/courses_1754618230_9006.jpg', 50.00, 2, '2025-08-08 01:57:10', '45 minute');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `course_id`, `student_id`, `enrolled_at`, `status`) VALUES
(14, 5, 8, '2025-07-30 09:30:28', 'pending'),
(17, 6, 9, '2025-08-04 05:46:33', 'pending'),
(21, 3, 9, '2025-08-04 06:14:07', 'approved'),
(24, 4, 9, '2025-08-08 00:39:45', 'approved'),
(26, 9, 9, '2025-08-13 11:45:11', 'approved'),
(29, 2, 9, '2025-08-15 04:14:22', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `grade_id` int(11) NOT NULL,
  `submission_id` int(11) NOT NULL,
  `score` decimal(5,2) DEFAULT NULL CHECK (`score` >= 0 and `score` <= 100),
  `feedback` text DEFAULT NULL,
  `graded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`grade_id`, `submission_id`, `score`, `feedback`, `graded_at`) VALUES
(2, 1, 7.00, NULL, '2025-08-08 00:59:32');

-- --------------------------------------------------------

--
-- Table structure for table `submissions`
--

CREATE TABLE `submissions` (
  `submission_id` int(11) NOT NULL,
  `assignment_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `file` varchar(255) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `submissions`
--

INSERT INTO `submissions` (`submission_id`, `assignment_id`, `student_id`, `file`, `file_path`, `submitted_at`) VALUES
(1, 3, 9, 'submission_9_3_1754613797.pptx', NULL, '2025-08-08 00:43:17'),
(2, 4, 9, 'submission_9_4_1755188513.pdf', NULL, '2025-08-14 16:21:53'),
(3, 4, 9, 'submission_9_4_1755188777.docx', NULL, '2025-08-14 16:26:18'),
(4, 4, 9, 'submission_9_4_1755188798.docx', NULL, '2025-08-14 16:26:38'),
(5, 4, 9, 'submission_9_4_1755188938.docx', NULL, '2025-08-14 16:28:58'),
(6, 4, 9, 'submission_9_4_1755189106.docx', NULL, '2025-08-14 16:31:46');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','instructor','student') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `username`, `password`, `role`, `created_at`, `image`) VALUES
(1, 'Admin One', 'admin@example.com', 'admin', 'admin123', 'admin', '2025-07-26 09:41:10', NULL),
(2, 'Instructor One', 'instructor1@example.com', 'instructor1', '123', 'instructor', '2025-07-26 09:41:10', NULL),
(3, 'Instructor Two', 'instructor2@example.com', 'instructor2', 'teach456', 'instructor', '2025-07-26 09:41:10', NULL),
(4, 'Student One', 'student1@example.com', 'student1', 'student123', 'student', '2025-07-26 09:41:10', NULL),
(5, 'Student Two', 'student2@example.com', 'student2', 'student456', 'student', '2025-07-26 09:41:10', NULL),
(6, 'Student Three', 'student3@example.com', 'student3', 'student789', 'student', '2025-07-26 09:41:10', NULL),
(8, '', 'hbinhh2004@gmail.com', 'huongbinh', 'Huongbinh123', 'student', '2025-07-30 08:32:27', NULL),
(9, 'Bình', 'hbinhh@email.com', 'hbinhh', '123', 'student', '2025-07-30 09:27:06', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `instructor_id` (`instructor_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`grade_id`),
  ADD KEY `submission_id` (`submission_id`);

--
-- Indexes for table `submissions`
--
ALTER TABLE `submissions`
  ADD PRIMARY KEY (`submission_id`),
  ADD KEY `assignment_id` (`assignment_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `grade_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `submissions`
--
ALTER TABLE `submissions`
  MODIFY `submission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `assignments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `submissions` (`submission_id`) ON DELETE CASCADE;

--
-- Constraints for table `submissions`
--
ALTER TABLE `submissions`
  ADD CONSTRAINT `submissions_ibfk_1` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`assignment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `submissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
