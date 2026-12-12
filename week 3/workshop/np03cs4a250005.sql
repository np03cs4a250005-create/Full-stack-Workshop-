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
-- Table structure for table `CG3_Customers`
--

CREATE TABLE `CG3_Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CG3_Customers`
--

INSERT INTO `CG3_Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');

-- --------------------------------------------------------

--
-- Stand-in structure for view `CG3_KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `CG3_KathmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(100)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhones`
--

CREATE TABLE `CustomerPhones` (
  `CustomerID` varchar(10) NOT NULL,
  `Phone` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhones`
--

INSERT INTO `CustomerPhones` (`CustomerID`, `Phone`) VALUES
('C01', '9841000001'),
('C01', '9841000009'),
('C02', '9862000002'),
('C03', '9803000004');

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(101, 'C01', 'P01'),
(102, 'C01', 'P02'),
(103, 'C02', 'P01');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
('P01', 'Wireless Mouse', 850.00),
('P02', 'USB-C Cable', 350.00);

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

-- --------------------------------------------------------

--
-- Stand-in structure for view `wp2_course_resources`
-- (See below for the actual view)
--
CREATE TABLE `wp2_course_resources` (
`CourseTitle` varchar(100)
,`LevelName` varchar(30)
,`ResourceTitle` varchar(150)
,`ResourceType` varchar(30)
,`ResourceURL` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `wp2_Level`
--

CREATE TABLE `wp2_Level` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `wp2_Level`
--

INSERT INTO `wp2_Level` (`LevelID`, `LevelName`) VALUES
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Systems');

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
-- Indexes for table `CG3_Customers`
--
ALTER TABLE `CG3_Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `wp2_Announcement`
--
ALTER TABLE `wp2_Announcement`
  ADD PRIMARY KEY (`AnnouncementID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- Indexes for table `wp2_Course`
--
ALTER TABLE `wp2_Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `wp2_Level`
--
ALTER TABLE `wp2_Level`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `wp2_Resource`
--
ALTER TABLE `wp2_Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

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
-- AUTO_INCREMENT for table `wp2_Announcement`
--
ALTER TABLE `wp2_Announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wp2_Course`
--
ALTER TABLE `wp2_Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `wp2_Level`
--
ALTER TABLE `wp2_Level`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `wp2_Resource`
--
ALTER TABLE `wp2_Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `wp2_Topic`
--
ALTER TABLE `wp2_Topic`
  MODIFY `TopicID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `CG3_KathmanduOrders`
--
DROP TABLE IF EXISTS `CG3_KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250005`@`localhost` SQL SECURITY DEFINER VIEW `CG3_KathmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`CG3_Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

-- --------------------------------------------------------

--
-- Structure for view `wp2_course_resources`
--
DROP TABLE IF EXISTS `wp2_course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250005`@`localhost` SQL SECURITY DEFINER VIEW `wp2_course_resources`  AS SELECT `c`.`Title` AS `CourseTitle`, `l`.`LevelName` AS `LevelName`, `r`.`Title` AS `ResourceTitle`, `r`.`ResourceType` AS `ResourceType`, `r`.`ResourceURL` AS `ResourceURL` FROM ((`wp2_Course` `c` join `wp2_Level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `wp2_Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `CG3_Customers` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `CG3_Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);

--
-- Constraints for table `wp2_Announcement`
--
ALTER TABLE `wp2_Announcement`
  ADD CONSTRAINT `wp2_Announcement_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp2_Course` (`CourseID`);

--
-- Constraints for table `wp2_Course`
--
ALTER TABLE `wp2_Course`
  ADD CONSTRAINT `wp2_Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `wp2_Level` (`LevelID`);

--
-- Constraints for table `wp2_Resource`
--
ALTER TABLE `wp2_Resource`
  ADD CONSTRAINT `wp2_Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp2_Course` (`CourseID`);

--
-- Constraints for table `wp2_Topic`
--
ALTER TABLE `wp2_Topic`
  ADD CONSTRAINT `wp2_Topic_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `wp2_Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
