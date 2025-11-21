-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 20, 2025 at 06:52 PM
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
-- Database: `pharmasee`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `branch_id` int(11) NOT NULL,
  `branch_name` varchar(100) NOT NULL,
  `branch_address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`branch_id`, `branch_name`, `branch_address`) VALUES
(1, 'Branch 1', '123 Main Street, Downtown District, Makati City'),
(2, 'Branch 2', '456 Parian Road, Parian, Taguig City'),
(3, 'Branch 3', '789 National Highway, Crossing, Quiapo Manila'),
(4, 'Branch 4', '64 M. Naval Daanghari, Navotas City');

-- --------------------------------------------------------

--
-- Table structure for table `branch_inventory`
--

CREATE TABLE `branch_inventory` (
  `inventory_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `stock_quantity` int(11) NOT NULL,
  `stocks_status` enum('available','low stock','out of stock') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branch_inventory`
--

INSERT INTO `branch_inventory` (`inventory_id`, `medicine_id`, `stock_quantity`, `stocks_status`) VALUES
(2, 7, 10, 'available'),
(3, 8, 50, 'out of stock'),
(4, 9, 50, 'out of stock'),
(5, 10, 80, 'out of stock'),
(6, 11, 50, 'out of stock'),
(7, 12, 25, 'out of stock');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `user_id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `subject` varchar(190) NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','replied','closed') NOT NULL DEFAULT 'new',
  `admin_reply` mediumtext DEFAULT NULL,
  `replied_by` int(11) DEFAULT NULL,
  `replied_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`user_id`, `name`, `email`, `subject`, `message`, `status`, `admin_reply`, `replied_by`, `replied_at`, `created_at`, `updated_at`) VALUES
(1, 'shofia', 'mslmagpayo@tip.edu.ph', 'Medicine', 'Hi', 'new', NULL, NULL, NULL, '2025-10-24 11:13:16', '2025-10-24 11:13:16'),
(12, 'hceae', 'erikadrys@gmail.com', 'QUESTION ABOUT MEDICINE', 'try', 'replied', 'Hello! Based on your question, .......', 11, '2025-10-27 16:15:07', '2025-10-27 16:06:27', '2025-10-27 16:15:07'),
(13, 'hceae', 'erikadrys@gmail.com', 'TEST EMAIL', 'test', 'replied', 'test reply', 11, '2025-10-28 00:34:16', '2025-10-28 00:18:43', '2025-10-28 00:34:16');

-- --------------------------------------------------------

--
-- Table structure for table `forms`
--

CREATE TABLE `forms` (
  `form_id` int(11) NOT NULL,
  `inventory_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `branch_id` int(11) NOT NULL,
  `branch` enum('1','2','3') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medicine`
--

CREATE TABLE `medicine` (
  `medicine_id` int(11) NOT NULL,
  `medicine_name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `branch` varchar(100) NOT NULL,
  `prescription_required` enum('yes','no') NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine`
--

INSERT INTO `medicine` (`medicine_id`, `medicine_name`, `category`, `price`, `branch`, `prescription_required`, `quantity`, `image_path`, `created_at`) VALUES
(7, 'Loratadine Allerta 10mg', 'Antihistamines', 23.50, 'Branch 1', 'no', 10, 'uploads/1761568911_LORATADINE ALLERTA.png', '2025-10-27 12:41:51'),
(8, 'Paracetamol Biogesic 500mg', 'Pain Relievers', 5.00, 'Branch 1', 'no', 50, 'uploads/1761579725_Paracetamol Biogesic 500mg.png', '2025-10-27 15:42:05'),
(9, 'Ibuprofen Advil 200mg', 'Pain Relievers', 10.00, 'Branch 1', 'no', 50, 'uploads/1761580004_Ibuprofen Advil 200mg.png', '2025-10-27 15:46:44'),
(10, 'Albuterol 2.5mg', 'Rescue Inhalers', 200.00, 'Branch 2', 'yes', 80, 'uploads/1761580374_Albuterol 2.5mg.png', '2025-10-27 15:52:54'),
(11, 'Losartan Potassium Hypertan 100mg', 'Hypertension', 13.25, 'Branch 2', 'yes', 50, 'uploads/1761580701_Losartan Potassium Hypertan 100mg.png', '2025-10-27 15:58:21'),
(12, 'Phenobarbital 100mg (100 tablets)', 'Antiepileptic', 736.00, 'Branch 3', 'yes', 25, 'uploads/1761581044_Phenobarbital Antiepileptic 100mg.png', '2025-10-27 16:04:04');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `notification_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `type` enum('customer_action','admin_action') NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `reset_token` varchar(255) NOT NULL,
  `reset_token_expiration` datetime NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `reset_token`, `reset_token_expiration`, `created_at`) VALUES
(3, 7, 'b0b09b8ebe964a479e01b353e824784f2502690b0c7f695087382f72305c747620877896c23bb50e9a3aa9fd022755c5c145', '2025-10-06 06:46:01', '2025-10-06 12:41:01'),
(4, 7, '30618cd1efa304e128a7755813a52b7a85728f91a6bb5e8ef7e269d907ae89beb67292e5b4b807f59cf287ca41ae488b5660', '2025-10-06 06:46:04', '2025-10-06 12:41:04'),
(5, 7, '2740c6f0cb3b71e9ce6afa68642af7a9746006173c38300c3964bcec48b3ba418daafd3483f544aed05c957f947df95ee8df', '2025-10-06 06:46:07', '2025-10-06 12:41:07'),
(6, 7, '37e90568ca1a6af0cc1b277bbec2f28703ad46559fafbb230021174f5ec16ae3c42f1524c8e8efc4ed65a1917eddd91c33b8', '2025-10-06 06:46:10', '2025-10-06 12:41:10'),
(7, 7, 'fb86075c8b6c9fd0858e535276080b5e8a4ae8ed453b0487495eced4e2d3b0679432858d8fbb150d2121ddab032636250251', '2025-10-06 06:46:13', '2025-10-06 12:41:13'),
(9, 7, 'd5ccfb89d69676f4a96946a9075b3ca373f7c57d6b51fab50b9c78a649026ccfff258d1f496426463c680d91f3769cc6c1b7', '2025-10-06 06:48:31', '2025-10-06 12:43:31'),
(10, 7, 'f89ca437bd204e5b8fa850c3d4dc5931fdfda569490c19da1e392b9304404edde1d36c7f4e71b6bbfb1e4be8a023792b0df5', '2025-10-06 07:52:07', '2025-10-06 13:47:07'),
(11, 7, 'c6672d19a6339dd759b789afc5d00972d4edd6c1217fdb7a619da77a31b54fdfcbbaee14a5ced04e186a1f1747e21cf60471', '2025-10-06 07:54:10', '2025-10-06 13:49:10'),
(12, 8, 'cf900c527f1e1007e0a37b4ed66485dbfc57c669093b02b42f6c9ee49a576c024702a548e2a4f9fff59f0d9f0d7f05af7a8f', '2025-10-06 07:55:36', '2025-10-06 13:50:36'),
(14, 12, '049be623c9a3106d0779c255ff6aff7de2bed6dd963d8b105e49abc914a95228ef70face8cb3443c1ea5b3ab53f5ff57113d', '2025-10-27 09:26:23', '2025-10-27 16:21:23'),
(15, 12, '1d68a4efbe98dcfd67bcd0e3b0f6de3689d779ecfe2f7d8ca698527b790ea01f6e8211ce3a7c2a31e42307709b21c1010895', '2025-10-27 09:39:11', '2025-10-27 16:34:11'),
(16, 12, 'ed2688150f500fcfe7729bf964e85468a719148c741a7bcc127599790147cbcbbc6eee9ec851e33132cc0f6715376d69941b', '2025-10-27 10:20:09', '2025-10-27 17:15:09');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `medicine` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `prescription_photo` varchar(255) DEFAULT NULL,
  `contact_no` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date_reserved` datetime NOT NULL DEFAULT current_timestamp(),
  `time_slot` varchar(50) NOT NULL,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `code` varchar(50) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `is_deleted` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`reservation_id`, `user_id`, `fullname`, `medicine`, `price`, `quantity`, `notes`, `prescription_photo`, `contact_no`, `email`, `date_reserved`, `time_slot`, `status`, `code`, `remarks`, `is_deleted`, `created_at`) VALUES
(1, 3, 'shofia loise magpayo', 'Apixaban', 410.00, 2, '', NULL, '09687589612', '', '2025-10-06 13:07:56', '', 'Approved', 'C7B898A9', NULL, 0, '2025-10-06 05:07:56'),
(2, 3, 'shofia loise magpayo', 'Isocarboxazid', 220.00, 1, 's', NULL, '09686023813', '', '2025-10-07 21:30:38', '', 'Approved', '91BE2E41', NULL, 0, '2025-10-07 13:30:38'),
(3, 3, 'janelle renee reyes', 'Amoxicillin', 150.00, 1, '', NULL, '09686023813', '', '2025-10-08 13:04:39', '', 'Rejected', NULL, 'incomplete information', 0, '2025-10-08 05:04:39'),
(13, 12, 'Erika Ablola', 'Loratadine Allerta 10mg', 23.50, 1, '0', NULL, '09614929303', '', '2025-10-27 20:52:27', '', 'Pending', NULL, NULL, 0, '2025-10-27 12:52:27'),
(14, 12, 'Erika Ablola', 'Loratadine Allerta 10mg', 23.50, 1, '0', NULL, '09614929303', '', '2025-10-27 22:42:17', '', 'Approved', 'RES-2025-014', NULL, 0, '2025-10-27 14:42:17'),
(15, 3, 'shofia loise magpayo', 'Losartan Potassium Hypertan 100mg', 13.25, 1, '', '1763653441_691f37412d39d.png', '09686023813', 'sample@gmail.com', '2025-11-20 23:44:01', '', 'Pending', NULL, NULL, 0, '2025-11-20 15:44:01'),
(16, 3, 'shofia loise magpayo', 'Albuterol 2.5mg', 200.00, 1, '', '1763653478_691f3766cb4e2.png', '09686023813', 'sample@gmail.com', '2025-11-20 23:44:38', '', 'Pending', NULL, NULL, 0, '2025-11-20 15:44:38');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `fullname`, `username`) VALUES
(3, 'sample@gmail.com', '$2y$10$FIQp/IuPkznsl4o2BEXlYOTuYVOFNgkdB9N1/aL7O7G1Cr0LoaW76', 'customer', 'shofia loise magpayo', 'shofia'),
(6, 'loki@gmail.com', '$2y$10$EWPjm6o0GsHR.0ceySrMyOW8ri3uxlFhp9Dw27wNIJlg6lrfVzh3i', 'customer', 'loki', 'lokiret'),
(7, 'mslmagpayo@tip.edu.ph', '$2y$10$fazk6ZWkG2OTgJyqxYUXdOzQPjUYRqNdIlBFcuHaHGaS1AYUJBxha', 'customer', 'Shofia Loise Magpayo', 'shofialoise'),
(8, 'meablola@tip.edu.ph', '$2y$10$kuPrEKS3w6jo5qQG1s6/5uy4k.Yvf8tz5I97MLgdeQdTf3gxAGup6', 'customer', 'Erika Ablola', 'erika'),
(9, 'cheska@Gmail.com', '$2y$10$KQaJn/yzGVV0ufFR8YLehez2RHb9Ahz9U3ILkICBtOHZVup.28d3K', 'customer', 'cheska diaz', 'cheska'),
(10, 'janelle@gmail.com', '$2y$10$D1oZoEoLT00XLtug8DDq1.1ZlMDuyYeN..sv9oy/cgvGxe4PTHSdu', 'customer', 'janelle renee reyes', 'janelle'),
(11, 'a.pharmasee@gmail.com', '$2y$10$hjJ6bilsL7ZwAYckP2gk8eSXnU.mdlFfsSl6BZnH8.zb7rl2Hj4E.', 'admin', 'Admin', 'PharmaSee'),
(12, 'erikadrys@gmail.com', '$2y$10$iG2g0NnHosXBYbogAJt5g.mNyBK6JsffA05n57Rrwa4tF0UcCG.sq', 'customer', 'Erika', 'hceae'),
(13, 'racelis@gmail.com', '$2y$10$pSIB1K6Qy0v25428iJuKEe6mCvIkvK/ZRPu1Mf4ZVmrSOxC2vnL3m', 'customer', 'racelis', 'racelis');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`branch_id`);

--
-- Indexes for table `branch_inventory`
--
ALTER TABLE `branch_inventory`
  ADD PRIMARY KEY (`inventory_id`),
  ADD UNIQUE KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `forms`
--
ALTER TABLE `forms`
  ADD PRIMARY KEY (`form_id`);

--
-- Indexes for table `medicine`
--
ALTER TABLE `medicine`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reset_token` (`reset_token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`reservation_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `branch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `branch_inventory`
--
ALTER TABLE `branch_inventory`
  MODIFY `inventory_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `forms`
--
ALTER TABLE `forms`
  MODIFY `form_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medicine`
--
ALTER TABLE `medicine`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `reservation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `notifications` (`notification_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
