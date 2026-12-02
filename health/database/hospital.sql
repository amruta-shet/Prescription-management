-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 04:03 AM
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
-- Database: `hospital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin@123');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointment_id` int(11) NOT NULL,
  `patient_id` varchar(15) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` varchar(50) NOT NULL,
  `symptoms` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doctor_id` varchar(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointment_id`, `patient_id`, `patient_name`, `doctor_name`, `appointment_date`, `appointment_time`, `symptoms`, `status`, `created_at`, `doctor_id`) VALUES
(37, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '11:00 AM', 'FEVER', 'Approved', '2026-06-01 04:09:45', 'D004'),
(38, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '11:00 AM', 'HEADACHE', 'Approved', '2026-06-01 04:10:32', 'D004'),
(39, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '10:00 AM', 'STOMACH PAIN', 'Approved', '2026-06-01 04:15:27', 'D004'),
(40, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '12:00 PM', 'VOMITTING', 'Approved', '2026-06-01 04:15:48', 'D004'),
(41, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '3:00 PM', 'DISCENTRTY', 'Approved', '2026-06-01 04:16:36', 'D004'),
(42, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '12:00 PM', 'HEADACHE', 'Approved', '2026-06-01 04:16:51', 'D004'),
(43, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '2:00 PM', 'HEADACHE', 'Approved', '2026-06-01 04:17:37', 'D004'),
(44, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '11:00 AM', 'FEVER', 'Approved', '2026-06-01 04:18:44', 'D004'),
(45, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '12:00 PM', 'VOMITTING', 'Approved', '2026-06-01 04:19:09', 'D004'),
(46, 'PAT4590', 'AAAA', 'devi ', '2026-06-01', '10:00 AM', 'FEVER', 'Approved', '2026-06-01 04:19:24', 'D004');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` varchar(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(11) NOT NULL,
  `hospital_name` varchar(100) NOT NULL,
  `department_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `name`, `email`, `password`, `hospital_name`, `department_name`) VALUES
('D002', 'keerti', 'manasapatagar@gmail.com', '87654321', 'city hospita', 'Neurology'),
('D003', 'manju', 'manju123@gmail.com', '11111111', 'city hospital', 'Neurology'),
('D004', 'devi ', 'devi111@gmail.com', '10101010', 'city hospital', 'general '),
('D005', 'mangala', 'mangalashet345@gmail.com', '090909', 'city hospital', 'general '),
('D006', 'komala', 'komala123@gmail.com', '99999999', 'city hospital', 'pediatrician'),
('D007', 'gurucharan', 'ggpalankar123@gmail.com', '23232323', 'city hospital', 'pediatrician'),
('D008', 'geeta', 'geetags111@gmail.com', '45454545', 'city hospital', 'gynacoloist'),
('DOO9', 'RAVI', 'ravi222@gmail.com', '56789', 'city hospital', 'gynacoloist');

-- --------------------------------------------------------

--
-- Table structure for table `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `patient_id` varchar(20) DEFAULT NULL,
  `doctor_id` varchar(20) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `advice` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `appointment_id` int(11) DEFAULT NULL,
  `next_visit_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescription_medicines`
--

CREATE TABLE `prescription_medicines` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(100) DEFAULT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `prescription_tests`
--

CREATE TABLE `prescription_tests` (
  `id` int(11) NOT NULL,
  `prescription_id` int(11) DEFAULT NULL,
  `test_name` varchar(100) DEFAULT NULL,
  `report_visibility` varchar(10) DEFAULT NULL,
  `report_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `regg`
--

CREATE TABLE `regg` (
  `patient_id` varchar(15) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `blood_group` varchar(20) NOT NULL,
  `adress` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `regg`
--

INSERT INTO `regg` (`patient_id`, `full_name`, `age`, `gender`, `phone`, `email`, `blood_group`, `adress`, `created_at`) VALUES
('PAT4590', 'AAAA', 12, 'Female', '1212121212', 'shet4700@gmail.com', 'A+', 'asndaukj', '2026-06-01 03:27:13');

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `id` int(11) NOT NULL,
  `patient_id` varchar(20) DEFAULT 'null',
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(100) DEFAULT 'null',
  `reminder_time` time DEFAULT NULL,
  `ampm` varchar(10) DEFAULT 'null',
  `reminder_date` date DEFAULT NULL,
  `total_days` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescription_medicines`
--
ALTER TABLE `prescription_medicines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescription_tests`
--
ALTER TABLE `prescription_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `regg`
--
ALTER TABLE `regg`
  ADD PRIMARY KEY (`patient_id`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `prescription_medicines`
--
ALTER TABLE `prescription_medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `prescription_tests`
--
ALTER TABLE `prescription_tests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `regg` (`patient_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
