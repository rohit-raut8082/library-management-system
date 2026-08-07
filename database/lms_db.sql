-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 06, 2026 at 10:50 AM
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
-- Database: `lms_db`
--
CREATE DATABASE IF NOT EXISTS lms_db;

USE lms_db;
-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(10) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `author` varchar(30) DEFAULT NULL,
  `category_id` int(10) DEFAULT NULL,
  `publisher` varchar(150) DEFAULT NULL,
  `quantity` int(255) DEFAULT NULL,
  `shelf_location` varchar(50) DEFAULT NULL,
  `publication_year` int(10) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `isbn`, `author`, `category_id`, `publisher`, `quantity`, `shelf_location`, `publication_year`, `status`, `created_at`, `updated_at`) VALUES
(33, 'Clean Code', '9780132350884', 'Robert C. Martin', 1, 'Prentice Hall', 8, 'P-01', 2008, 1, '2026-07-29 07:36:55', NULL),
(34, 'The Pragmatic Programmer', '9780135957059', 'Andrew Hunt', 1, 'Addison-Wesley', 6, 'P-02', 2019, 1, '2026-07-29 07:36:55', NULL),
(35, 'Head First Java', '9781491910771', 'Kathy Sierra', 1, 'O\'Reilly', 10, 'P-03', 2022, 1, '2026-07-29 07:36:55', NULL),
(36, 'PHP & MySQL Web Development', '9781119149224', 'Luke Welling', 1, 'Wiley', 7, 'P-04', 2017, 1, '2026-07-29 07:36:55', NULL),
(37, 'JavaScript: The Good Parts', '9780596517748', 'Douglas Crockford', 1, 'O\'Reilly', 5, 'P-05', 2008, 1, '2026-07-29 07:36:55', NULL),
(38, 'Learning SQL', '9781492057611', 'Alan Beaulieu', 2, 'O\'Reilly', 8, 'D-01', 2020, 1, '2026-07-29 07:36:55', NULL),
(39, 'MySQL Crash Course', '9780672336072', 'Ben Forta', 2, 'Sams', 9, 'D-02', 2021, 1, '2026-07-29 07:36:55', NULL),
(40, 'SQL Cookbook', '9781492077442', 'Anthony Molinaro', 2, 'O\'Reilly', 5, 'D-03', 2020, 1, '2026-07-29 07:36:55', NULL),
(41, 'Database System Concepts', '9780078022159', 'Abraham Silberschatz', 2, 'McGraw Hill', 4, 'D-04', 2019, 1, '2026-07-29 07:36:55', NULL),
(42, 'Beginning Database Design', '9780764599937', 'Clare Churcher', 2, 'Wiley', 6, 'D-05', 2015, 1, '2026-07-29 07:36:55', NULL),
(43, 'Computer Networking: A Top-Down Approach', '9780136681557', 'James F. Kurose', 3, 'Pearson', 7, 'N-01', 2021, 1, '2026-07-29 07:36:55', NULL),
(44, 'CCNA 200-301 Official Cert Guide', '9780135792735', 'Wendell Odom', 3, 'Cisco Press', 5, 'N-02', 2020, 1, '2026-07-29 07:36:55', NULL),
(45, 'Network+ Guide to Networks', '9780357424360', 'Jill West', 3, 'Cengage', 6, 'N-03', 2021, 1, '2026-07-29 07:36:55', NULL),
(46, 'TCP/IP Illustrated Volume 1', '9780321336316', 'W. Richard Stevens', 3, 'Addison-Wesley', 3, 'N-04', 2011, 1, '2026-07-29 07:36:55', NULL),
(47, 'Data Communications and Networking', '9780073376226', 'Behrouz Forouzan', 3, 'McGraw Hill', 5, 'N-05', 2012, 1, '2026-07-29 07:36:55', NULL),
(48, 'Artificial Intelligence: A Modern Approach', '9780134610993', 'Stuart Russell', 4, 'Pearson', 5, 'AI-01', 2021, 1, '2026-07-29 07:36:55', NULL),
(49, 'Hands-On Machine Learning with Scikit-Learn, Keras & TensorFlow', '9781098125974', 'Aurelien Geron', 4, 'O\'Reilly', 6, 'AI-02', 2022, 1, '2026-07-29 07:36:55', NULL),
(50, 'Deep Learning', '9780262035613', 'Ian Goodfellow', 4, 'MIT Press', 4, 'AI-03', 2016, 1, '2026-07-29 07:36:55', NULL),
(51, 'Python Machine Learning', '9781801819312', 'Sebastian Raschka', 4, 'Packt', 6, 'AI-04', 2022, 1, '2026-07-29 07:36:55', NULL),
(52, 'AI Superpowers', '9781328546395', 'Kai-Fu Lee', 4, 'Houghton Mifflin Harcourt', 4, 'AI-05', 2018, 1, '2026-07-29 07:36:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`) VALUES
(1, 'Programming'),
(2, 'Database'),
(3, 'Networking'),
(4, 'Artificial Intelligence');

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE `loans` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `loan_status` tinyint(4) DEFAULT 1 COMMENT '1=Issued, 2=Returned, 3=Overdue',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loans`
--

INSERT INTO `loans` (`id`, `student_id`, `book_id`, `issue_date`, `due_date`, `return_date`, `loan_status`, `created_at`, `updated_at`) VALUES
(6, 14, 47, '2026-07-01', '2026-07-15', '2026-07-13', 2, '2026-07-29 13:34:08', NULL),
(7, 15, 41, '2026-07-03', '2026-07-17', NULL, 1, '2026-07-29 13:34:08', NULL),
(8, 16, 33, '2026-06-20', '2026-07-04', NULL, 3, '2026-07-29 13:34:08', NULL),
(9, 17, 48, '2026-07-05', '2026-07-19', '2026-07-18', 2, '2026-07-29 13:34:08', NULL),
(10, 18, 44, '2026-07-08', '2026-07-22', NULL, 1, '2026-07-29 13:34:08', NULL),
(11, 19, 34, '2026-06-25', '2026-07-09', NULL, 3, '2026-07-29 13:34:08', NULL),
(12, 20, 43, '2026-07-02', '2026-07-16', '2026-07-14', 2, '2026-07-29 13:34:08', NULL),
(13, 21, 50, '2026-07-09', '2026-07-23', NULL, 1, '2026-07-29 13:34:08', NULL),
(14, 22, 46, '2026-06-28', '2026-07-12', NULL, 3, '2026-07-29 13:34:08', NULL),
(15, 23, 45, '2026-07-04', '2026-07-18', '2026-07-16', 2, '2026-07-29 13:34:08', NULL),
(16, 24, 37, '2026-07-10', '2026-07-24', NULL, 1, '2026-07-29 13:34:08', NULL),
(17, 25, 39, '2026-06-22', '2026-07-06', NULL, 3, '2026-07-29 13:34:08', NULL),
(18, 26, 42, '2026-07-06', '2026-07-20', '2026-07-18', 2, '2026-07-29 13:34:08', NULL),
(19, 27, 49, '2026-07-11', '2026-07-25', NULL, 1, '2026-07-29 13:34:08', NULL),
(20, 28, 36, '2026-06-24', '2026-07-08', NULL, 3, '2026-07-29 13:34:08', NULL),
(21, 29, 52, '2026-07-07', '2026-07-21', '2026-07-20', 2, '2026-07-29 13:34:08', NULL),
(22, 30, 35, '2026-07-12', '2026-07-26', NULL, 1, '2026-07-29 13:34:08', NULL),
(23, 31, 38, '2026-06-26', '2026-07-10', NULL, 3, '2026-07-29 13:34:08', NULL),
(24, 32, 40, '2026-07-13', '2026-07-27', NULL, 1, '2026-07-29 13:34:08', NULL),
(25, 33, 51, '2026-07-01', '2026-07-15', '2026-07-15', 2, '2026-07-29 13:34:08', NULL),
(26, 33, 52, '2026-07-29', '2026-07-30', NULL, 1, '2026-07-29 17:45:12', NULL),
(27, 33, 51, '2026-07-29', '2026-07-30', NULL, 1, '2026-07-29 17:46:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(10) NOT NULL,
  `first_name` varchar(15) DEFAULT NULL,
  `last_name` varchar(15) DEFAULT NULL,
  `student_id` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `phone` int(10) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `address` text NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `first_name`, `last_name`, `student_id`, `email`, `phone`, `gender`, `address`, `status`, `created_at`, `updated_at`) VALUES
(14, 'Rahul', 'Sharma', 'STU001', 'rahul.sharma@example.com', 2147483647, 'Male', 'Mumbai, Maharashtra', 0, '2026-07-29 13:14:05', NULL),
(15, 'Priya', 'Patel', 'STU002', 'priya.patel@example.com', 2147483647, 'Female', ' Ahmedabad, Gujarat', 1, '2026-07-29 13:14:05', '2026-08-04 19:58:44'),
(16, 'Amit', 'Verma', 'STU003', 'amit.verma@example.com', 2147483647, 'Male', 'Pune, Maharashtra', 1, '2026-07-29 13:14:05', NULL),
(17, 'Sneha', 'Joshi', 'STU004', 'sneha.joshi@example.com', 2147483647, 'Female', 'Nagpur, Maharashtra', 1, '2026-07-29 13:14:05', NULL),
(18, 'Rohan', 'Kulkarni', 'STU005', 'rohan.k@example.com', 2147483647, 'Male', 'Nashik, Maharashtra', 1, '2026-07-29 13:14:05', NULL),
(19, 'Anjali', 'Singh', 'STU006', 'anjali.singh@example.com', 2147483647, 'Female', 'Lucknow, Uttar Pradesh', 1, '2026-07-29 13:14:05', NULL),
(20, 'Karan', 'Mehta', 'STU007', 'karan.mehta@example.com', 2147483647, 'Male', 'Surat, Gujarat', 1, '2026-07-29 13:14:05', NULL),
(21, 'Pooja', 'Nair', 'STU008', 'pooja.nair@example.com', 2147483647, 'Female', 'Kochi, Kerala', 1, '2026-07-29 13:14:05', NULL),
(22, 'Vikas', 'Yadav', 'STU009', 'vikas.yadav@example.com', 2147483647, 'Male', 'Jaipur, Rajasthan', 1, '2026-07-29 13:14:05', NULL),
(23, 'Neha', 'Gupta', 'STU010', 'neha.gupta@example.com', 2147483647, 'Female', 'Delhi', 1, '2026-07-29 13:14:05', NULL),
(24, 'Arjun', 'Reddy', 'STU011', 'arjun.reddy@example.com', 2147483647, 'Male', 'Hyderabad, Telangana', 1, '2026-07-29 13:14:05', NULL),
(25, 'Kavya', 'Iyer', 'STU012', 'kavya.iyer@example.com', 2147483647, 'Female', 'Chennai, Tamil Nadu', 1, '2026-07-29 13:14:05', NULL),
(26, 'Saurabh', 'Mishra', 'STU013', 'saurabh.m@example.com', 2147483647, 'Male', 'Kanpur, Uttar Pradesh', 1, '2026-07-29 13:14:05', NULL),
(27, 'Meera', 'Desai', 'STU014', 'meera.desai@example.com', 2147483647, 'Female', 'Vadodara, Gujarat', 1, '2026-07-29 13:14:05', NULL),
(28, 'Aditya', 'Roy', 'STU015', 'aditya.roy@example.com', 2147483647, 'Male', 'Kolkata, West Bengal', 1, '2026-07-29 13:14:05', NULL),
(29, 'Simran', 'Kaur', 'STU016', 'simran.kaur@example.com', 2147483647, 'Female', 'Amritsar, Punjab', 1, '2026-07-29 13:14:05', NULL),
(30, 'Nikhil', 'Choudhary', 'STU017', 'nikhil.c@example.com', 2147483647, 'Male', 'Indore, Madhya Pradesh', 1, '2026-07-29 13:14:05', NULL),
(31, 'Ayesha', 'Khan', 'STU018', 'ayesha.khan@example.com', 2147483647, 'Female', 'Bhopal, Madhya Pradesh', 1, '2026-07-29 13:14:05', NULL),
(32, 'Harsh', 'Pandey', 'STU019', 'harsh.p@example.com', 2147483647, 'Male', 'Patna, Bihar', 1, '2026-07-29 13:14:05', NULL),
(33, 'Divya', 'Agarwal', 'STU020', 'divya.a@example.com', 2147483647, 'Female', 'Noida, Uttar Pradesh', 1, '2026-07-29 13:14:05', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

CREATE TABLE `subscription_plans` (
  `id` int(11) NOT NULL,
  `plan_name` varchar(100) NOT NULL,
  `duration_months` int(11) NOT NULL,
  `max_books` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `status` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`id`, `plan_name`, `duration_months`, `max_books`, `price`, `status`, `created_at`, `updated_at`) VALUES
(7, 'Basic', 2, 2, 500.00, 1, '2026-07-29 12:50:39', NULL),
(9, 'Premium', 6, 6, 60000.00, 1, '2026-07-29 17:13:57', '2026-07-31 17:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_purchases`
--

CREATE TABLE `subscription_purchases` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `expiry_date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` tinyint(4) DEFAULT 1 COMMENT '1=Paid,0=Pending',
  `status` tinyint(4) DEFAULT 1 COMMENT '1=Active,2=Expired',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscription_purchases`
--

INSERT INTO `subscription_purchases` (`id`, `student_id`, `plan_id`, `start_date`, `expiry_date`, `amount`, `payment_status`, `status`, `created_at`) VALUES
(1, 23, 9, '2026-07-31', '2026-07-31', 60000.00, 1, 1, '2026-07-31 19:36:58'),
(2, 14, 9, '2026-07-31', '2027-01-31', 60000.00, 1, 1, '2026-07-31 19:39:42'),
(3, 21, 9, '2026-07-31', '2027-01-31', 60000.00, 0, 1, '2026-07-31 19:40:19'),
(4, 25, 7, '2026-08-01', '2026-10-01', 500.00, 1, 1, '2026-08-01 07:49:52'),
(5, 28, 7, '2026-08-01', '2026-10-01', 500.00, 1, 1, '2026-08-01 12:17:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_pic` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `profile_pic`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@lms.com', '$2y$10$E2hCEV1Me9DwYhrRKMtFl.kIoYcm5UagckXHuKG5KScyKT.MXJ.jy', '', 1, '2026-08-04 11:20:57', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loans`
--
ALTER TABLE `loans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscription_purchases`
--
ALTER TABLE `subscription_purchases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `plan_id` (`plan_id`);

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
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `loans`
--
ALTER TABLE `loans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `subscription_purchases`
--
ALTER TABLE `subscription_purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `loans`
--
ALTER TABLE `loans`
  ADD CONSTRAINT `loans_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `loans_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`);

--
-- Constraints for table `subscription_purchases`
--
ALTER TABLE `subscription_purchases`
  ADD CONSTRAINT `subscription_purchases_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`),
  ADD CONSTRAINT `subscription_purchases_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
