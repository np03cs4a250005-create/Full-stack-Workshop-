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
-- Table structure for table `wp2_Course`
--

CREATE TABLE `wp2_Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text NOT NULL,
  `ImagePath` varchar(100) DEFAULT NULL,
  `ImageAlt` varchar(150) DEFAULT NULL,
  `DurationWeeks` tinyint(3) UNSIGNED NOT NULL,
  `Tag` varchar(50) DEFAULT NULL,
  `IconText` varchar(10) DEFAULT NULL,
  `IconClass` varchar(30) DEFAULT NULL,
  `IsFeatured` tinyint(1) NOT NULL DEFAULT 0,
  `LinkText` varchar(50) DEFAULT NULL,
  `LinkHref` varchar(100) DEFAULT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp2_Course`
--

INSERT INTO `wp2_Course` (`CourseID`, `Title`, `Description`, `ImagePath`, `ImageAlt`, `DurationWeeks`, `Tag`, `IconText`, `IconClass`, `IsFeatured`, `LinkText`, `LinkHref`, `LevelID`) VALUES
(1, '5CS045: Full Stack Web Development', 'Master semantic HTML5 markup, responsive layouts using modern Flexbox and CSS Grid, and deploy websites to the student server.', 'images/fullstack.svg', 'Full Stack Web Development course banner', 6, 'Featured Core Module', '</>', 'html-color', 1, 'View Learning Materials', 'resources.php', 1),
(2, 'Python Programming Fundamentals', 'Understand variables, conditional branching, loops, data structures, and foundational algorithms.', 'images/python.svg', 'Python Programming Fundamentals course banner', 5, 'Beginner', 'PY', 'python-color', 0, 'Enroll Track', 'modules.php', 1),
(3, 'Interactive JavaScript Basics', 'Learn DOM manipulation, event handling, responsive UI interactions, and modern ES6 syntax.', 'images/javascript.svg', 'Interactive JavaScript Basics course banner', 4, 'Intermediate', 'JS', 'js-color', 0, 'Enroll Track', 'modules.php', 2),
(4, 'C++ Object-Oriented Design', 'Explore pointers, memory management, classes, inheritance, and foundational data structures.', 'images/cpp.svg', 'C++ Object-Oriented Design course banner', 4, 'Systems', 'C++', 'cpp-color', 0, 'Enroll Track', 'modules.php', 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `wp2_Course`
--
ALTER TABLE `wp2_Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `wp2_Course`
--
ALTER TABLE `wp2_Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wp2_Course`
--
ALTER TABLE `wp2_Course`
  ADD CONSTRAINT `wp2_Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `wp2_Level` (`LevelID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
