-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 24, 2026 at 07:39 PM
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
-- Database: `skinova_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `hospital_name` varchar(200) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `username`, `full_name`, `email`, `phone`, `password`, `specialization`, `license_number`, `hospital_name`, `experience_years`, `created_at`, `updated_at`) VALUES
(1, 'dr_john', 'Dr. John', 'dr.john@skinova.com', '9999999999', '$2y$10$hWcA0ZEj7zPjED4hk6ODlOCjgTLFAEtWlaEKpSlIsxfHsw5SUMYBa', 'Dermatology', NULL, 'Skinova Clinic', 10, '2026-02-23 16:54:22', '2026-02-23 17:07:58');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_advice`
--

CREATE TABLE `doctor_advice` (
  `advice_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `advice_text` text NOT NULL,
  `prescription` text DEFAULT NULL,
  `advice_date` date NOT NULL,
  `advice_time` time NOT NULL,
  `next_visit_date` date DEFAULT NULL,
  `status` enum('Pending','Ongoing','Completed') DEFAULT 'Pending',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_advice`
--

INSERT INTO `doctor_advice` (`advice_id`, `doctor_id`, `patient_id`, `advice_text`, `prescription`, `advice_date`, `advice_time`, `next_visit_date`, `status`, `is_read`, `created_at`) VALUES
(1, 1, 2, 'Clinical Notes: take rest \nMedication: dolo 650\nDosage: 2\nNext Visit: Feb 25, 2026', '', '2026-02-23', '18:08:56', NULL, 'Pending', 0, '2026-02-23 17:08:56'),
(2, 1, 2, 'Clinical Notes: done\nMedication: done\nDosage: 3\nNext Visit: Feb 27, 2026', '', '2026-02-23', '18:14:24', NULL, 'Pending', 0, '2026-02-23 17:14:24');

-- --------------------------------------------------------

--
-- Table structure for table `emergency_alerts`
--

CREATE TABLE `emergency_alerts` (
  `alert_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `image_id` int(11) DEFAULT NULL,
  `alert_message` text NOT NULL,
  `alert_date` date NOT NULL,
  `alert_time` time NOT NULL,
  `is_resolved` tinyint(1) DEFAULT 0,
  `resolved_by_doctor_id` int(11) DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `user_type` enum('patient','doctor') NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `notification_type` varchar(50) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`notification_id`, `user_id`, `user_type`, `title`, `message`, `notification_type`, `is_read`, `created_at`) VALUES
(1, 2, 'patient', 'New Doctor Advice', 'You have received new advice from your doctor.', 'advice', 0, '2026-02-23 17:08:56'),
(2, 2, 'patient', 'New Doctor Advice', 'You have received new advice from your doctor.', 'advice', 0, '2026-02-23 17:14:24');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `doctor_id`, `full_name`, `email`, `phone`, `password`, `age`, `gender`, `address`, `created_at`, `updated_at`) VALUES
(2, 1, 'Mohan babbu', '1234567890@temp.com', '1234567890', '$2y$10$ZZ9tEVV3ihDqibP/S.zfce.roIBiTaVRTuYtGvTXja8RGde4Gi6SG', 12, 'Male', NULL, '2026-02-23 17:03:14', '2026-02-23 17:03:14');

-- --------------------------------------------------------

--
-- Table structure for table `patient_alerts`
--

CREATE TABLE `patient_alerts` (
  `alert_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `alert_type` enum('wound','sugar_level','symptom','emergency') NOT NULL,
  `alert_message` text NOT NULL,
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `patient_alerts`
--

INSERT INTO `patient_alerts` (`alert_id`, `patient_id`, `doctor_id`, `alert_type`, `alert_message`, `priority`, `is_read`, `created_at`) VALUES
(1, 2, 1, 'wound', 'New wound image uploaded with Low risk level (43.4% confidence)', 'low', 0, '2026-02-23 17:04:03'),
(2, 2, 1, 'symptom', 'New symptoms reported: Itching, Redness/Inflammation, Blistering', 'high', 0, '2026-02-23 17:04:22');

-- --------------------------------------------------------

--
-- Table structure for table `patient_visits`
--

CREATE TABLE `patient_visits` (
  `visit_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `visit_date` date NOT NULL,
  `visit_time` time NOT NULL,
  `status` enum('pending','completed','canceled','rescheduled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_visits`
--

INSERT INTO `patient_visits` (`visit_id`, `patient_id`, `doctor_id`, `visit_date`, `visit_time`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '2026-02-27', '09:00:00', 'completed', 'Scheduled from advice #2', '2026-02-23 17:16:51', '2026-02-23 17:17:20');

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `reminder_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `reminder_title` varchar(200) NOT NULL,
  `reminder_message` text DEFAULT NULL,
  `reminder_date` date NOT NULL,
  `reminder_time` time NOT NULL,
  `is_recurring` tinyint(1) DEFAULT 0,
  `recurrence_pattern` varchar(50) DEFAULT NULL,
  `is_completed` tinyint(1) DEFAULT 0,
  `status` enum('pending','completed','missed','cancelled') DEFAULT 'pending',
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_condition_logs`
--

CREATE TABLE `skin_condition_logs` (
  `log_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `skin_score` int(11) NOT NULL,
  `log_date` date NOT NULL,
  `log_time` time NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skin_images`
--

CREATE TABLE `skin_images` (
  `image_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `risk_level` enum('Low','Medium','Moderate','High','') NOT NULL DEFAULT '',
  `ai_confidence` decimal(5,2) DEFAULT NULL,
  `analysis_details` text DEFAULT NULL,
  `upload_date` date NOT NULL,
  `upload_time` time NOT NULL,
  `is_emergency` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skin_images`
--

INSERT INTO `skin_images` (`image_id`, `patient_id`, `image_path`, `risk_level`, `ai_confidence`, `analysis_details`, `upload_date`, `upload_time`, `is_emergency`, `created_at`) VALUES
(1, 2, 'uploads/skin_images/patient_2_img_1_20260223180403.jpg', 'Low', 0.43, '{\"classification\":\"Low\",\"confidence\":0.43359375,\"timestamp\":\"2026-02-23 18:04:03\",\"is_emergency\":false}', '2026-02-23', '18:04:03', 0, '2026-02-23 17:04:03');

-- --------------------------------------------------------

--
-- Table structure for table `symptoms`
--

CREATE TABLE `symptoms` (
  `symptom_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `itching` tinyint(1) DEFAULT 0,
  `rash` tinyint(1) DEFAULT 0,
  `pain_discomfort` tinyint(1) DEFAULT 0,
  `swelling` tinyint(1) DEFAULT 0,
  `redness_inflammation` tinyint(1) DEFAULT 0,
  `additional_notes` text DEFAULT NULL,
  `symptom_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `blistering` tinyint(1) DEFAULT 0,
  `dry_flaky_skin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `symptoms`
--

INSERT INTO `symptoms` (`symptom_id`, `patient_id`, `itching`, `rash`, `pain_discomfort`, `swelling`, `redness_inflammation`, `additional_notes`, `symptom_date`, `created_at`, `blistering`, `dry_flaky_skin`) VALUES
(1, 2, 1, 0, 0, 0, 1, 'cold', '2026-02-23', '2026-02-23 17:04:22', 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_phone` (`phone`);

--
-- Indexes for table `doctor_advice`
--
ALTER TABLE `doctor_advice`
  ADD PRIMARY KEY (`advice_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `idx_patient_read` (`patient_id`,`is_read`);

--
-- Indexes for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  ADD PRIMARY KEY (`alert_id`),
  ADD KEY `wound_id` (`image_id`),
  ADD KEY `resolved_by_doctor_id` (`resolved_by_doctor_id`),
  ADD KEY `idx_patient_status` (`patient_id`,`is_resolved`),
  ADD KEY `idx_unresolved` (`is_resolved`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `idx_user_read` (`user_id`,`user_type`,`is_read`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `patient_alerts`
--
ALTER TABLE `patient_alerts`
  ADD PRIMARY KEY (`alert_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `idx_doctor_read` (`doctor_id`,`is_read`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_priority` (`priority`);

--
-- Indexes for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD PRIMARY KEY (`visit_id`),
  ADD KEY `idx_doctor_date` (`doctor_id`,`visit_date`),
  ADD KEY `idx_patient_date` (`patient_id`,`visit_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`reminder_id`),
  ADD KEY `idx_patient_date` (`patient_id`,`reminder_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_reminder_date` (`reminder_date`);

--
-- Indexes for table `skin_condition_logs`
--
ALTER TABLE `skin_condition_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `idx_patient_date` (`patient_id`,`log_date`);

--
-- Indexes for table `skin_images`
--
ALTER TABLE `skin_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `idx_patient_risk` (`patient_id`,`risk_level`),
  ADD KEY `idx_emergency` (`is_emergency`);

--
-- Indexes for table `symptoms`
--
ALTER TABLE `symptoms`
  ADD PRIMARY KEY (`symptom_id`),
  ADD KEY `idx_patient_date` (`patient_id`,`symptom_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctor_advice`
--
ALTER TABLE `doctor_advice`
  MODIFY `advice_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  MODIFY `alert_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patient_alerts`
--
ALTER TABLE `patient_alerts`
  MODIFY `alert_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `patient_visits`
--
ALTER TABLE `patient_visits`
  MODIFY `visit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `reminder_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skin_condition_logs`
--
ALTER TABLE `skin_condition_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `skin_images`
--
ALTER TABLE `skin_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `symptoms`
--
ALTER TABLE `symptoms`
  MODIFY `symptom_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `doctor_advice`
--
ALTER TABLE `doctor_advice`
  ADD CONSTRAINT `doctor_advice_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctor_advice_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `emergency_alerts`
--
ALTER TABLE `emergency_alerts`
  ADD CONSTRAINT `emergency_alerts_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `emergency_alerts_ibfk_3` FOREIGN KEY (`resolved_by_doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ea_skin_image` FOREIGN KEY (`image_id`) REFERENCES `skin_images` (`image_id`) ON DELETE SET NULL;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`);

--
-- Constraints for table `patient_alerts`
--
ALTER TABLE `patient_alerts`
  ADD CONSTRAINT `patient_alerts_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_alerts_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_visits`
--
ALTER TABLE `patient_visits`
  ADD CONSTRAINT `patient_visits_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_visits_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE;

--
-- Constraints for table `reminders`
--
ALTER TABLE `reminders`
  ADD CONSTRAINT `reminders_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `skin_condition_logs`
--
ALTER TABLE `skin_condition_logs`
  ADD CONSTRAINT `skin_condition_logs_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `skin_images`
--
ALTER TABLE `skin_images`
  ADD CONSTRAINT `skin_images_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `symptoms`
--
ALTER TABLE `symptoms`
  ADD CONSTRAINT `symptoms_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
