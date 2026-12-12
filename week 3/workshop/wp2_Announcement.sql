-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 12:56 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250005`
--

-- --------------------------------------------------------

--
-- Table structure for table `wp2_Announcement`
--

CREATE TABLE `wp2_Announcement` (
  `AnnouncementID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `AnnouncementDate` date NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp2_Announcement`
--

INSERT INTO `wp2_Announcement` (`AnnouncementID`, `CourseID`, `AnnouncementDate`, `Title`, `Message`) VALUES
(1, 1, '2026-11-25', 'Workshop 1 Submission', 'Deploy your platform to Herald College server using SCP.'),
(2, 1, '2026-11-28', 'Lab Viva', 'Prepare to explain your semantic tags, Flexbox, and Grid choices.'),
(3, 1, '2026-12-02', 'Week 2 Workshop', 'Complete PHP arrays, built-in array functions, and reusable functions in functions.php.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wp2_Announcement`
--
ALTER TABLE `wp2_Announcement`
  ADD PRIMARY KEY (`AnnouncementID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wp2_Announcement`
--
ALTER TABLE `wp2_Announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wp2_Announcement`
--
ALTER TABLE `wp2_Announcement`
  ADD CONSTRAINT `wp2_Announcement_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp2_Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
