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
-- Table structure for table `wp2_Resource`
--

CREATE TABLE `wp2_Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `ResourceType` varchar(30) NOT NULL,
  `ResourceURL` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp2_Resource`
--

INSERT INTO `wp2_Resource` (`ResourceID`, `CourseID`, `Title`, `ResourceType`, `ResourceURL`) VALUES
(1, 1, 'MDN Web Docs - HTML5 Guide', 'Documentation', 'https://developer.mozilla.org/en-US/docs/Web/HTML'),
(2, 1, 'MDN Web Docs - Modern CSS Reference', 'Documentation', 'https://developer.mozilla.org/en-US/docs/Web/CSS'),
(3, 1, 'CSS-Tricks - Complete Guide to Flexbox', 'Documentation', 'https://css-tricks.com/snippets/css/a-guide-to-flexbox/'),
(4, 1, 'CSS-Tricks - Complete Guide to CSS Grid', 'Documentation', 'https://css-tricks.com/snippets/css/complete-guide-grid/'),
(5, 1, 'PHP Manual - Array Functions', 'Documentation', 'https://www.php.net/manual/en/ref.array.php'),
(6, 1, 'HTML Full Course for Beginners', 'Video', 'https://www.youtube.com/watch?v=UB1O30fR-EE'),
(7, 1, 'CS50 Introduction to Computer Science (Excerpt)', 'Audio', 'media/cs50-lecture-10min.mp3'),
(8, 3, 'MDN Web Docs - JavaScript Guide', 'Documentation', 'https://developer.mozilla.org/en-US/docs/Web/JavaScript');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wp2_Resource`
--
ALTER TABLE `wp2_Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wp2_Resource`
--
ALTER TABLE `wp2_Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wp2_Resource`
--
ALTER TABLE `wp2_Resource`
  ADD CONSTRAINT `wp2_Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp2_Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
