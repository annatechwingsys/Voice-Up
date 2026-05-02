-- phpMyAdmin SQL Dump
-- version 4.6.6
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 10, 2025 at 09:03 AM
-- Server version: 5.7.17-log
-- PHP Version: 5.6.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `casc_voiceup`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `cid` int(100) NOT NULL,
  `cname` varchar(56) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`cid`, `cname`) VALUES
(2, 'Infrastructure'),
(3, 'Electricity'),
(4, 'Washroom'),
(5, 'Faculty Misconduct'),
(9, 'Other');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_comp`
--

CREATE TABLE `tbl_comp` (
  `complaint_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `com_type` varchar(100) NOT NULL,
  `date` date NOT NULL,
  `status` varchar(110) NOT NULL,
  `content` longtext NOT NULL,
  `proof` longtext NOT NULL,
  `anonymous` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_comp`
--

INSERT INTO `tbl_comp` (`complaint_id`, `student_id`, `com_type`, `date`, `status`, `content`, `proof`, `anonymous`, `created_at`) VALUES
(1, 1, 'Infrastructure', '2025-09-10', 'Pending', 'update', '../uploads/Screenshot (2).png', 1, '2025-10-10 07:01:46'),
(2, 1, 'Infrastructure', '2025-10-10', 'resolved', 'There are 4 to 5 hours the electricity was cut by any problem or issue. So, please try to give electricity fast to fast because of many reasons.\r\n\r\nHere is the shortage of water due to cut of electricity', '../uploads/elc.jpg', 0, '2025-10-10 08:12:58');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_confidential`
--

CREATE TABLE `tbl_confidential` (
  `confidential_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `com_type` varchar(110) NOT NULL,
  `date` date NOT NULL,
  `content` longtext NOT NULL,
  `accust` varchar(100) NOT NULL,
  `status` varchar(110) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_confidential`
--

INSERT INTO `tbl_confidential` (`confidential_id`, `student_id`, `com_type`, `date`, `content`, `accust`, `status`, `created_at`) VALUES
(1, 1, 'harassment', '2025-09-12', 'dddd', 'Vasu Annan s6', 'processing', '2025-10-10 08:33:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_faculty`
--

CREATE TABLE `tbl_faculty` (
  `faculty_id` int(11) NOT NULL,
  `faculty_name` varchar(100) NOT NULL,
  `age` int(50) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `address` longtext NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` varchar(11) NOT NULL,
  `fac_img` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_faculty`
--

INSERT INTO `tbl_faculty` (`faculty_id`, `faculty_name`, `age`, `gender`, `email`, `phone_no`, `address`, `department`, `semester`, `fac_img`) VALUES
(1, 'faculty one', 34, 'on', 'facultyone@gmail.com', '7745896532', 'lkuiytdjh', 'computer application', '0', '../uploads/instagram-footer-3.jpg'),
(2, 'Rolex Rajan', 38, 'Male', 'rolexraj@gmail.com', '7954651658', 'Rolex Bhavan, Rolex street , Rangerover, pondicherry  655478', 'computer application', 's3', '../uploads/Screenshot 2025-08-20 212121.png'),
(3, 'rameesaa', 30, 'Female', 'rameesa5@gmail.com', '3644465656', 'home', 'computer application', 's5', '../uploads/Screenshot (2).png'),
(4, 'divya ', 35, 'Female', 'divyabnair@gmail.com', '7745896532', 'home', 'computer application', 's5', '../uploads/Screenshot 2025-06-23 141701.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_login`
--

CREATE TABLE `tbl_login` (
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `user_type` varchar(100) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_login`
--

INSERT INTO `tbl_login` (`username`, `password`, `user_type`, `status`) VALUES
('admin', '123', 'admin', 0),
('divyabnair@gmail.com', 'Diyya@123', 'faculty', 1),
('facultyone@gmail.com', 'Fac12345', 'faculty', 0),
('rameesa5@gmail.com', '123', 'faculty', 1),
('revathy03@gmail.com', 'revathy@12', 'student', 1),
('revathy04@gmail.com', 'revathy@123', 'student', 0),
('rohitsharma@gmail.com', 'Rohit123', 'student', 0),
('rolexraj@gmail.com', 'Rolex1234', 'faculty', 1),
('sivadev@gmail.com', 's@1234567', 'student', 0),
('student1@gmail.com', 'Student123', 'student', 0),
('surasagar@gmail.com', '123', 'student', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_student`
--

CREATE TABLE `tbl_student` (
  `student_id` int(11) NOT NULL,
  `stud_name` varchar(100) NOT NULL,
  `age` int(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(20) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `address` longtext NOT NULL,
  `department` varchar(100) NOT NULL,
  `semester` varchar(50) NOT NULL,
  `std_img` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_student`
--

INSERT INTO `tbl_student` (`student_id`, `stud_name`, `age`, `email`, `phone_no`, `gender`, `address`, `department`, `semester`, `std_img`) VALUES
(1, 'sagr suray', 25, 'surasagar@gmail.com', '8453479053', 'on', 'aewgdghsd', 'computer application', 's3', '../uploads/Screenshot (1).png'),
(2, 'Rohit sharma', 23, 'rohitsharma@gmail.com', '7654651289', 'on', 'rohit bhavan , kochi', 'computer application', 's3', '../uploads/instagram-footer-2.jpg'),
(3, 'studentone', 23, 'student1@gmail.com', '6554687768', 'on', 'address, student one', 'commerce', 's2', '../uploads/blog-2.png'),
(4, 'revathy', 19, 'revathy04@gmail.com', '1465854568', 'Female', 'jhgkkgkjjhkjg', 'computer application', 's5', '../uploads/Screenshot (1).png'),
(5, 'revathy', 20, 'revathy03@gmail.com', '5555555555', 'Female', 'fghjj', 'computer application', 's5', '../uploads/Screenshot 2025-06-23 141529.png'),
(6, 'Sivadev ss', 19, 'sivadev@gmail.com', '7356293466', 'Male', 'svjhbfvjdfb', 'computer application', 's5', '../uploads/Screenshot 2025-06-23 141529.png');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_suggestion`
--

CREATE TABLE `tbl_suggestion` (
  `sug_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `fac_name` varchar(200) NOT NULL,
  `suggestion` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `tbl_suggestion`
--

INSERT INTO `tbl_suggestion` (`sug_id`, `staff_id`, `fac_name`, `suggestion`) VALUES
(6, 2, 'divya ', 'impprove the css');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `tbl_comp`
--
ALTER TABLE `tbl_comp`
  ADD PRIMARY KEY (`complaint_id`);

--
-- Indexes for table `tbl_confidential`
--
ALTER TABLE `tbl_confidential`
  ADD PRIMARY KEY (`confidential_id`);

--
-- Indexes for table `tbl_faculty`
--
ALTER TABLE `tbl_faculty`
  ADD PRIMARY KEY (`faculty_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tbl_login`
--
ALTER TABLE `tbl_login`
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `tbl_student`
--
ALTER TABLE `tbl_student`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone_no` (`phone_no`);

--
-- Indexes for table `tbl_suggestion`
--
ALTER TABLE `tbl_suggestion`
  ADD PRIMARY KEY (`sug_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `cid` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT for table `tbl_comp`
--
ALTER TABLE `tbl_comp`
  MODIFY `complaint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tbl_confidential`
--
ALTER TABLE `tbl_confidential`
  MODIFY `confidential_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tbl_faculty`
--
ALTER TABLE `tbl_faculty`
  MODIFY `faculty_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `tbl_student`
--
ALTER TABLE `tbl_student`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `tbl_suggestion`
--
ALTER TABLE `tbl_suggestion`
  MODIFY `sug_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
