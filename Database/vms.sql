-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 17, 2024 at 11:42 AM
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
-- Database: `vms`
--

-- --------------------------------------------------------

--
-- Table structure for table `accpt_apt`
--

CREATE TABLE `accpt_apt` (
  `id` int(110) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `center` varchar(100) NOT NULL,
  `message` varchar(100) NOT NULL,
  `vaccine` varchar(20) NOT NULL,
  `date` text NOT NULL,
  `time` time NOT NULL,
  `accpet_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accpt_apt`
--

INSERT INTO `accpt_apt` (`id`, `name`, `email`, `center`, `message`, `vaccine`, `date`, `time`, `accpet_date`) VALUES
(8, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 'Patel Hospital', 'Your Request Has Been Approved', 'BCG', '2024-05-19', '11:26:00', '2024-05-17 06:23:35'),
(9, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 'Patel Hospital', 'Your Request Has Been Approved', 'BCG', '2024-06-07', '11:41:00', '2024-05-17 06:37:15');

-- --------------------------------------------------------

--
-- Table structure for table `accpt_test`
--

CREATE TABLE `accpt_test` (
  `id` int(250) NOT NULL,
  `name` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `center` varchar(1000) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accpt_test`
--

INSERT INTO `accpt_test` (`id`, `name`, `email`, `center`, `message`, `date`, `time`) VALUES
(5, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 'Patel Hospital', 'Your Covid Test Request Has Been Approved', '2024-05-02', '11:36:00'),
(6, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 'Patel Hospital', 'Your Covid Test Request Has Been Approved', '2024-05-14', '11:36:00');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(110) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `message` varchar(10000) NOT NULL,
  `send_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `covid_test_report`
--

CREATE TABLE `covid_test_report` (
  `id` int(110) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(110) NOT NULL,
  `phone` bigint(11) NOT NULL,
  `hospital` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `covid_result` varchar(500) NOT NULL,
  `issue_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `covid_test_report`
--

INSERT INTO `covid_test_report` (`id`, `name`, `email`, `phone`, `hospital`, `gender`, `covid_result`, `issue_date`) VALUES
(11, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 323, 'Patel Hospital', 'Male', 'Positive ', '2024-05-17 06:54:50'),
(12, 'Zayan Noman', 'zayannoman2442@gmail.com', 3022358010, 'Patel Hospital', 'Male', 'Negative ', '2024-05-17 07:03:30');

-- --------------------------------------------------------

--
-- Table structure for table `hos_signup`
--

CREATE TABLE `hos_signup` (
  `id` int(250) NOT NULL,
  `name` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `number` int(250) NOT NULL,
  `password` varchar(250) NOT NULL,
  `img_path` varchar(250) NOT NULL,
  `request` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hos_signup`
--

INSERT INTO `hos_signup` (`id`, `name`, `email`, `number`, `password`, `img_path`, `request`) VALUES
(1, 'Patel Hospital', 'Patelhospital@.com', 21, '123', '', 'reject'),
(2, 'Jinnah Hospital', 'jinnah@gmail.com', 21, '123 ', '', 'approve'),
(13, 'Aga khan Hospital', 'agakahnhospital@gmail.com', 21, '123', '', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `imagecrud`
--

CREATE TABLE `imagecrud` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` int(11) NOT NULL,
  `password` varchar(50) NOT NULL,
  `img_path` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `imagecrud`
--

INSERT INTO `imagecrud` (`id`, `name`, `email`, `number`, `password`, `img_path`) VALUES
(1, 'admin', 'zuhaibahmed2442@gmail.com ', 316108873, 'vms123', '');

-- --------------------------------------------------------

--
-- Table structure for table `pat_apt`
--

CREATE TABLE `pat_apt` (
  `id` int(250) NOT NULL,
  `name` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `gender` varchar(1000) NOT NULL,
  `age` int(250) NOT NULL,
  `mob_no` bigint(250) NOT NULL,
  `address` varchar(1000) NOT NULL,
  `vaccine` varchar(1000) NOT NULL,
  `vac_center` varchar(1000) NOT NULL,
  `request` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pat_apt`
--

INSERT INTO `pat_apt` (`id`, `name`, `email`, `gender`, `age`, `mob_no`, `address`, `vaccine`, `vac_center`, `request`) VALUES
(17, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 'Male', 20, 323, 'karachi', 'BCG', 'Patel Hospital', 'approve'),
(18, 'Zayan Noman', 'zayannoman2442@gmail.com', 'Male', 20, 323, 'l-98', 'Sinovax', 'Patel Hospital', 'reject');

-- --------------------------------------------------------

--
-- Table structure for table `pat_test`
--

CREATE TABLE `pat_test` (
  `id` int(250) NOT NULL,
  `name` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `gender` varchar(1000) NOT NULL,
  `age` int(250) NOT NULL,
  `mob_no` varchar(1000) NOT NULL,
  `address` varchar(1000) NOT NULL,
  `vac_center` varchar(1000) NOT NULL,
  `reason` varchar(1000) NOT NULL,
  `textarea` varchar(1000) NOT NULL,
  `request` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pat_test`
--

INSERT INTO `pat_test` (`id`, `name`, `email`, `gender`, `age`, `mob_no`, `address`, `vac_center`, `reason`, `textarea`, `request`) VALUES
(7, 'Zohaib ahmed', 'zuhaibahmed2442@gmail.com', 'Male', 20, '0323-5354356', 'karachi', 'Patel Hospital', 'Shortness of breath or difficulty breathing', 'fever', 'approve'),
(8, 'Zayan Noman', 'zayannoman2442@gmail.com', 'Male', 28, '03022358010', 'North Karachi ', 'Patel Hospital', 'Cough', 'fever ', 'approve');

-- --------------------------------------------------------

--
-- Table structure for table `reject_apt`
--

CREATE TABLE `reject_apt` (
  `id` int(110) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` varchar(100) NOT NULL,
  `rejected_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reject_apt`
--

INSERT INTO `reject_apt` (`id`, `name`, `email`, `message`, `rejected_date`) VALUES
(11, 'Zayan Noman', 'zayannoman2442@gmail.com', 'Your Request Has Been Rejected', '2024-05-17 06:27:54');

-- --------------------------------------------------------

--
-- Table structure for table `reject_test`
--

CREATE TABLE `reject_test` (
  `id` int(250) NOT NULL,
  `name` varchar(1000) NOT NULL,
  `email` varchar(1000) NOT NULL,
  `message` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone` int(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int(110) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `code` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `name`, `phone`, `email`, `password`, `code`) VALUES
(1, 'Zohaib ahmed', 3151156971, 'zuhaibahmed2442@gmail.com', '202cb962ac59075b964b07152d234b70', '0928d1b9c6f49d296f977ff378675598'),
(8, 'Zayan Noman', 3161208873, 'zayannoman2442@gmail.com', '202cb962ac59075b964b07152d234b70', '3a59755e703af0e75b00e01f29323dfe');

-- --------------------------------------------------------

--
-- Table structure for table `vaccination`
--

CREATE TABLE `vaccination` (
  `vac_id` int(50) NOT NULL,
  `vac_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vaccination`
--

INSERT INTO `vaccination` (`vac_id`, `vac_name`) VALUES
(4, 'Sinovax'),
(5, 'BCG'),
(6, 'OPV');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accpt_apt`
--
ALTER TABLE `accpt_apt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `accpt_test`
--
ALTER TABLE `accpt_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `covid_test_report`
--
ALTER TABLE `covid_test_report`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hos_signup`
--
ALTER TABLE `hos_signup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `imagecrud`
--
ALTER TABLE `imagecrud`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pat_apt`
--
ALTER TABLE `pat_apt`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`) USING HASH;

--
-- Indexes for table `pat_test`
--
ALTER TABLE `pat_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reject_apt`
--
ALTER TABLE `reject_apt`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reject_test`
--
ALTER TABLE `reject_test`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `vaccination`
--
ALTER TABLE `vaccination`
  ADD PRIMARY KEY (`vac_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accpt_apt`
--
ALTER TABLE `accpt_apt`
  MODIFY `id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `accpt_test`
--
ALTER TABLE `accpt_test`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(110) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `covid_test_report`
--
ALTER TABLE `covid_test_report`
  MODIFY `id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `hos_signup`
--
ALTER TABLE `hos_signup`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `imagecrud`
--
ALTER TABLE `imagecrud`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=542;

--
-- AUTO_INCREMENT for table `pat_apt`
--
ALTER TABLE `pat_apt`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pat_test`
--
ALTER TABLE `pat_test`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reject_apt`
--
ALTER TABLE `reject_apt`
  MODIFY `id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `reject_test`
--
ALTER TABLE `reject_test`
  MODIFY `id` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id` int(110) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `vaccination`
--
ALTER TABLE `vaccination`
  MODIFY `vac_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
