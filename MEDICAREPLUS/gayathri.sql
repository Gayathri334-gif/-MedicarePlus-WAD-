-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2025 at 09:44 AM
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
-- Database: `gayathri`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `doctor_fk_id` int(11) UNSIGNED NOT NULL,
  `service_type` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `user_id`, `doctor_fk_id`, `service_type`, `appointment_date`, `appointment_time`, `status`, `booking_date`) VALUES
(3, 11, 12, 'Cardiology', '2025-11-12', '09:41:00', 'confirmed', '2025-11-20 04:08:27'),
(4, 11, 18, 'Cardiology', '2025-11-19', '11:47:00', 'confirmed', '2025-11-20 06:13:09');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` int(11) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `specialization` varchar(100) NOT NULL,
  `profile_image_path` varchar(255) DEFAULT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `full_name`, `email`, `specialization`, `profile_image_path`, `license_number`, `phone_number`, `bio`) VALUES
(12, 'Dr. Kavishka Manohara', 'manikkavi49@gmail.com', 'Cardiology', 'includes/image/doctors/my.jpg', 'LN-10010', '0782906811', 'Expert consultant providing comprehensive cardiac care and interventional cardiology procedures.'),
(13, 'Dr. Nimal Perera', 'nimal.p@medicareplus.lk', 'Cardiology', 'includes/image/doctors/dm1.jpg', 'LN-10001', '0711234567', 'Experienced specialist in heart health and cardiovascular diagnosis.'),
(14, 'Dr. Rohan Fernando', 'rohan.f@medicareplus.lk', 'Neurology', 'includes/image/doctors/dm2.jpg', 'LN-10002', '0711234568', 'Specialist in disorders of the nervous system and brain.'),
(15, 'Dr. Suresh Bandara', 'suresh.b@medicareplus.lk', 'Orthopedics', 'includes/image/doctors/dm3.jpg', 'LN-10003', '0711234569', 'Focuses on bone, joint, and musculoskeletal injuries and surgery.'),
(16, 'Dr. Dilshan Jayawardena', 'dilshan.j@medicareplus.lk', 'Dental Surgery', 'includes/image/doctors/dm4.jpg', 'LN-10004', '0711234570', 'Expert in complex dental and oral surgical procedures.'),
(17, 'Dr. Chamara Seneviratne', 'chamara.s@medicareplus.lk', 'Pulmonary', 'includes/image/doctors/dm5.jpg', 'LN-10005', '0711234571', 'Provides diagnosis and treatment for lung and respiratory tract illnesses.'),
(18, 'Dr. Anusha Wickramasinghe', 'anusha.w@medicareplus.lk', 'Cardiology', 'includes/image/doctors/df1.jpg', 'LN-10006', '0711234572', 'Specializing in women\'s cardiac health and preventative cardiology.'),
(19, 'Dr. Samanthi Rajapakshe', 'samanthi.r@medicareplus.lk', 'Neurology', 'includes/image/doctors/df2.jpg', 'LN-10007', '0711234573', 'Manages chronic pain, seizures, and neurological rehabilitation.'),
(20, 'Dr. Vimala Devi', 'vimala.d@medicareplus.lk', 'Orthopedics', 'includes/image/doctors/df3.jpg', 'LN-10008', '0711234574', 'Dedicated orthopedic specialist providing care for spine and joint issues.'),
(21, 'Dr. Ishani Kiriella', 'ishani.k@medicareplus.lk', 'Dental Surgery', 'includes/image/doctors/df4.jpg', 'LN-10009', '0711234575', 'Experienced in routine dental procedures and minor oral surgeries.');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subs`
--

CREATE TABLE `newsletter_subs` (
  `sub_id` int(11) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) UNSIGNED NOT NULL,
  `patient_id` int(11) UNSIGNED NOT NULL,
  `doctor_id` int(11) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `created_by_staff_id` int(11) NOT NULL,
  `created_by` int(11) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `patient_id`, `doctor_id`, `title`, `content`, `attachment_path`, `created_by_staff_id`, `created_by`, `created_at`) VALUES
(4, 11, 12, 'blood test', 'kskks', 'uploads/reports/691e971d8b864_Screenshot_2025_11_10_233538.png', 10, NULL, '2025-11-20 04:20:45'),
(5, 11, 18, 'blood test', 'Based on the provided medical report, Mrs. Gayathri\'s Complete Blood Count (CBC) results are suggestive of mild anemia, as directly stated in the interpretation. Her key indicators for oxygen-carrying capacity are slightly below the healthy range, with Hemoglobin (Hb) at 11.8 g/dL (Reference: 13.0 - 17.0 g/dL) and her Packed Cell Volume (PCV) at 35.2% (Reference: 40 - 50%). All other components, including the total White Blood Cell (WBC) count and the differential count (Neutrophils, Lymphocytes, etc.), are within their respective normal ranges, indicating no immediate concern regarding infection or immune response. Her platelet count is 220,000/cumm, which is safely within the normal range. The doctor or medical professional will use these specific values, along with clinical symptoms, to further evaluate the type and cause of the mild anemia.', 'uploads/reports/691eb2423d3cf_reportb.jpg', 10, NULL, '2025-11-20 06:16:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `pwd` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','staff','patient','doctor') NOT NULL DEFAULT 'patient',
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `pwd`, `email`, `role`, `registration_date`) VALUES
(9, 'Gayathri', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'gayu@gmail.com', 'admin', '2025-11-20 04:00:43'),
(10, 'Gayathris', '$2y$10$.4KzL.YfpFutO/86tlxlEuQmQUdl1io/5KjFiywnKPQq0OToRaqiG', 'gayu1@gmail.com', 'staff', '2025-11-20 04:01:23'),
(11, 'Gayathrip', '$2y$10$U5teaM/sbmISOdmiCmnqjuEpj2BeOMamRNrN12ucquDHPvJ9BsQ/y', 'gyuu@gmail.com', 'patient', '2025-11-20 04:02:00'),
(12, 'drkavishka', '$2y$10$4921S.PeGQ2fRthSmSGhnexKKh0acqRYOB74dotPZneHrq6maPRqO', 'manikkavi49@gmail.com', 'doctor', '2025-11-20 04:06:31'),
(13, 'Dr.NPerera', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'nimal.p@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(14, 'Dr.RFernando', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'rohan.f@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(15, 'Dr.SBandara', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'suresh.b@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(16, 'Dr.DJayawardena', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'dilshan.j@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(17, 'Dr.CSeneviratne', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'chamara.s@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(18, 'Dr.AWickrama', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'anusha.w@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(19, 'Dr.SRajapakshe', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'samanthi.r@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(20, 'Dr.VDevi', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'vimala.d@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(21, 'Dr.IKiriella', '$2y$10$RTO39y8MKMqvdyklyTaDcePJe3.KmMUQLk64AkB9aKXWodld5zQZO', 'ishani.k@medicareplus.lk', 'doctor', '2025-11-20 05:39:52'),
(23, 'Gayathri1', '$2y$10$LEGOTmLmVZzuwBc3G2nb1e3ao1T7SGkuUMqUEjN036QKPXQTh2KVO', 'gayathri22madhushani@gmail.com', 'patient', '2025-11-21 17:16:29'),
(24, 'Lochini Attanayake', '$2y$10$FpPvaAwa4mfBpyUkqWcTwu8ar4PMrwjgtHCe1KSeiRx3Zbhf2HwZm', 'Lochini2attanayake@gmail.com', 'patient', '2025-12-01 12:41:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `doctor_fk_id` (`doctor_fk_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `license_number` (`license_number`);

--
-- Indexes for table `newsletter_subs`
--
ALTER TABLE `newsletter_subs`
  ADD PRIMARY KEY (`sub_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doctor_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `newsletter_subs`
--
ALTER TABLE `newsletter_subs`
  MODIFY `sub_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_fk_id`) REFERENCES `doctors` (`doctor_id`);

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
