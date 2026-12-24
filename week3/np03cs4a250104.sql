-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 11, 2026 at 02:12 AM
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
-- Database: `np03cs4a250104`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `ImageAlt` varchar(255) DEFAULT NULL,
  `LengthWeeks` int(11) NOT NULL,
  `CourseLink` varchar(255) DEFAULT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `ImageAlt`, `LengthWeeks`, `CourseLink`, `LevelID`) VALUES
(1, 'Lines of colorful code inside a dark window', 2, 'https://developer.mozilla.org/en-US/docs/Learn/HTML', 1),
(2, 'A painter\'s palette with different colors', 3, 'https://developer.mozilla.org/en-US/docs/Learn/CSS', 1),
(3, 'Colored boxes arranged like a web page layout', 2, 'https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout', 2),
(4, 'A dark square badge for JavaScript', 5, 'https://developer.mozilla.org/en-US/docs/Learn/JavaScript', 1),
(5, 'A dark oval badge for PHP', 4, 'https://www.php.net/manual/en/getting-started.php', 2),
(6, 'A stack of three database discs', 4, 'https://dev.mysql.com/doc/', 3);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
);

-- --------------------------------------------------------

--
-- Table structure for table `Level`
--

CREATE TABLE `Level` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Level`
--

INSERT INTO `Level` (`LevelID`, `LevelName`) VALUES
(3, 'Advanced'),
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(150) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `FilePath` varchar(255) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL,
  `TypeID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `Description`, `FilePath`, `CourseID`, `TypeID`) VALUES
(1, 'List of common HTML tags', 'Short list of the tags you will use most.', NULL, 1, 1),
(2, 'Video: How a Website Works', 'Introduction video about how websites work.', 'media/web-basics.mp4', 1, 4),
(3, 'CSS properties cheat sheet', 'Quick reference for common CSS properties.', NULL, 2, 2),
(4, 'Selectors quick notes', 'Notes on class, id and element selectors.', NULL, 2, 1),
(5, 'Flexbox and Grid quick guide', 'One-page guide to Flexbox and Grid.', NULL, 3, 3),
(6, 'Grid practice sheet', 'Exercises for building grid layouts.', NULL, 3, 3),
(7, 'Audio: Study Music', 'Music to put on while you read or code.', 'media/study-music.mp3', NULL, 5);

-- --------------------------------------------------------

--
-- Table structure for table `ResourceType`
--

CREATE TABLE `ResourceType` (
  `TypeID` int(11) NOT NULL,
  `TypeName` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `ResourceType`
--

INSERT INTO `ResourceType` (`TypeID`, `TypeName`) VALUES
(5, 'Audio'),
(2, 'Cheat Sheet'),
(3, 'Guide'),
(1, 'Notes'),
(4, 'Video');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `fk_course_level` (`LevelID`);

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `fk_resource_course` (`CourseID`),
  ADD KEY `fk_resource_type` (`TypeID`);

--
-- Indexes for table `ResourceType`
--
ALTER TABLE `ResourceType`
  ADD PRIMARY KEY (`TypeID`),
  ADD UNIQUE KEY `TypeName` (`TypeName`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `Level`
--
ALTER TABLE `Level`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ResourceType`
--
ALTER TABLE `ResourceType`
  MODIFY `TypeID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250104`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`Title` AS `CourseName`, `l`.`LevelName` AS `Level`, `r`.`Title` AS `ResourceTitle`, `rt`.`TypeName` AS `ResourceType` FROM (((`Course` `c` join `Level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `Resource` `r` on(`r`.`CourseID` = `c`.`CourseID`)) join `ResourceType` `rt` on(`r`.`TypeID` = `rt`.`TypeID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `fk_course_level` FOREIGN KEY (`LevelID`) REFERENCES `Level` (`LevelID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `fk_resource_course` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`),
  ADD CONSTRAINT `fk_resource_type` FOREIGN KEY (`TypeID`) REFERENCES `ResourceType` (`TypeID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
