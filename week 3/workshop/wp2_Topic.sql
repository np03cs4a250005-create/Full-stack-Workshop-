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
-- Table structure for table `wp2_Topic`
--

CREATE TABLE `wp2_Topic` (
  `TopicID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `TopicText` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp2_Topic`
--

INSERT INTO `wp2_Topic` (`TopicID`, `CourseID`, `TopicText`) VALUES
(1, 1, 'Semantic Elements (header, nav, main, aside, footer)'),
(2, 1, 'Flexbox and CSS Grid Layout Architecture'),
(3, 1, 'HTML5 Audio and Video Integration');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wp2_Topic`
--
ALTER TABLE `wp2_Topic`
  ADD PRIMARY KEY (`TopicID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wp2_Topic`
--
ALTER TABLE `wp2_Topic`
  MODIFY `TopicID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wp2_Topic`
--
ALTER TABLE `wp2_Topic`
  ADD CONSTRAINT `wp2_Topic_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp2_Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
