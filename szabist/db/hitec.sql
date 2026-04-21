-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2021 at 06:08 PM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `szabist`
--

-- --------------------------------------------------------

--
-- Table structure for table `administrator`
--
create database szabist;
use szabist;

CREATE TABLE `administrator` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `Pin` int(11) NOT NULL,
  `RegID` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `administrator`
--

INSERT INTO `administrator` (`id`, `role`, `Pin`, `RegID`) VALUES
(1, 'Admin', 123456, 'admin'),
(2, 'ComputerLab', 123456, 'Computerlab'),
(3, 'Edc', 123456, 'Edc'),
(4, 'FinanceOffice', 123456, 'FinanceOffice'),
(5, 'RecordOffice', 123456, 'RecordOffice'),
(6, 'Library', 123456, 'library');

-- --------------------------------------------------------

--
-- Table structure for table `degrees`
--

CREATE TABLE `degrees` (
  `id` int(11) NOT NULL,
  `std_id` int(11) NOT NULL,
  `Intermediate` varchar(200) NOT NULL,
  `Internship` varchar(200) NOT NULL,
  `MS` varchar(200) NOT NULL,
  `Masters` varchar(200) NOT NULL,
  `GAT` varchar(200) NOT NULL,
  `SoftwareCopyright` varchar(200) NOT NULL,
  `StudentIDCard` varchar(200) NOT NULL,
  `surveyform` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `degrees`
--

INSERT INTO `degrees` (`id`, `std_id`, `Intermediate`, `Internship`, `MS`, `Masters`, `GAT`, `SoftwareCopyright`, `StudentIDCard`, `surveyform`) VALUES
(1, 1, '0047122021052828427.pdf', '0047122021052885231.pdf', '0047122021052836609.pdf', '0047122021052883417.pdf', '0047122021052865593.pdf', '0047122021052878331.pdf', '0047122021052847275.pdf', '0047122021052854772.pdf'),
(2, 2, '1932152021052918398.jpg', '1932152021052972263.', '1932152021052913814.', '1932152021052928687.', '1932152021052967741.jpg', '1932152021052934553.', '1932152021052954723.jpg', '1932152021052973403.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `form`
--

CREATE TABLE `form` (
  `id` int(11) NOT NULL,
  `std_id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Relation` varchar(100) NOT NULL,
  `Status` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `form`
--

INSERT INTO `form` (`id`, `std_id`, `Name`, `Relation`, `Status`) VALUES
(1, 1, 'Ahmad Shah', 'Father', 'Cleared'),
(2, 2, 'Javed Khan', 'Father', 'Cleared');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `date` varchar(30) NOT NULL,
  `Department` varchar(100) NOT NULL,
  `RegID` varchar(100) NOT NULL,
  `Email` varchar(200) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `Pin` int(11) NOT NULL,
  `Edc` varchar(50) NOT NULL,
  `Edc_comment` text NOT NULL,
  `FinanceOffice` varchar(50) NOT NULL,
  `FinanceOffice_comment` text NOT NULL,
  `Computerlab` varchar(50) NOT NULL,
  `Computerlab_comment` text NOT NULL,
  `library` varchar(50) NOT NULL,
  `library_comment` text NOT NULL,
  `RecordOffice` varchar(50) NOT NULL,
  `RecordOffice_comment` text NOT NULL,
  `Status` varchar(50) NOT NULL,
  `Deptstatus` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `date`, `Department`, `RegID`, `Email`, `Name`, `Phone`, `Pin`, `Edc`, `Edc_comment`, `FinanceOffice`, `FinanceOffice_comment`, `Computerlab`, `Computerlab_comment`, `library`, `library_comment`, `RecordOffice`, `RecordOffice_comment`, `Status`, `Deptstatus`) VALUES
(1, '28-05-2021', 'Computer Science', '111222', 'hamza@gmail.com', 'Hamza', '03001234567', 123456, 'Cleared', '', 'Cleared', '', 'Cleared', '', 'Cleared', '', 'Cleared', '', 'Approved', 'Cleared'),
(2, '28-05-2021', 'Computer Science', '111333', 'jazib@gmail.com', 'Syed Jazib', '030012334445', 123456, 'Pending', '', 'Pending', '', 'Cleared', 'Completed', 'Pending', '', 'Pending', '', 'Approved', 'Pending');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `administrator`
--
ALTER TABLE `administrator`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `degrees`
--
ALTER TABLE `degrees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `form`
--
ALTER TABLE `form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `administrator`
--
ALTER TABLE `administrator`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `degrees`
--
ALTER TABLE `degrees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `form`
--
ALTER TABLE `form`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
