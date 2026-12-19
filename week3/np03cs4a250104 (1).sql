-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 19, 2026 at 11:14 AM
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
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `ImagePath` varchar(100) DEFAULT NULL,
  `ImageAlt` varchar(255) DEFAULT NULL,
  `LengthWeeks` int(11) NOT NULL,
  `CourseLink` varchar(255) DEFAULT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `ImagePath`, `ImageAlt`, `LengthWeeks`, `CourseLink`, `LevelID`) VALUES
(1, 'HTML Basics', 'Learn headings, paragraphs, links, lists and images.', 'html.png', 'A hand holding a glowing HTML sign', 2, 'https://developer.mozilla.org/en-US/docs/Learn/HTML', 1),
(2, 'CSS Styling', 'Add colors, fonts and spacing to make a page look good.', 'css.png', 'The letters CSS on a blue background', 3, 'https://developer.mozilla.org/en-US/docs/Learn/CSS', 1),
(3, 'Page Layout', 'Flexbox and Grid, explained step by step.', 'layout.png', 'Sketches of different page layouts', 2, 'https://developer.mozilla.org/en-US/docs/Learn/CSS/CSS_layout', 2),
(4, 'JavaScript Basics', 'Make your pages react to clicks with variables and functions.', 'js.png', 'The yellow JavaScript logo', 5, 'https://developer.mozilla.org/en-US/docs/Learn/JavaScript', 1),
(5, 'PHP Basics', 'Arrays, loops and functions on the server side.', 'php.png', 'The word PHP next to a code example', 4, 'https://www.php.net/manual/en/getting-started.php', 2),
(6, 'Databases with MySQL', 'Store and search your data using tables and queries.', 'database.png', 'A blue database icon with the MySQL logo', 4, 'https://dev.mysql.com/doc/', 3);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseTitle` varchar(100)
,`LevelName` varchar(30)
,`ResourceTitle` varchar(150)
,`TypeName` varchar(50)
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
(1, 'Beginner'),
(2, 'Intermediate'),
(3, 'Advanced');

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
(2, 'Video', 'Video that shows how a website works.', 'https://www.youtube.com/embed/c9Wg6Cb_YlU', 1, 4),
(3, 'CSS properties cheat sheet', 'Quick reference for common CSS properties.', NULL, 2, 2),
(4, 'Selectors quick notes', 'Notes on class, id and element selectors.', NULL, 2, 1),
(5, 'Flexbox and Grid quick guide', 'One-page guide to Flexbox and Grid.', NULL, 3, 3),
(6, 'Grid practice sheet', 'Exercises for building grid layouts.', NULL, 3, 3),
(7, 'Audio: Circe', 'Music to put on while you read or code.', 'https://audiomack.com/embed/song/tjafari507/circe', NULL, 5);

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
(1, 'Notes'),
(2, 'Cheat Sheet'),
(3, 'Guide'),
(4, 'Video'),
(5, 'Audio');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`),
  ADD KEY `TypeID` (`TypeID`);

--
-- Indexes for table `ResourceType`
--
ALTER TABLE `ResourceType`
  ADD PRIMARY KEY (`TypeID`);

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

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250104`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `c`.`Title` AS `CourseTitle`, `l`.`LevelName` AS `LevelName`, `r`.`Title` AS `ResourceTitle`, `rt`.`TypeName` AS `TypeName` FROM (((`Course` `c` join `Level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `Resource` `r` on(`r`.`CourseID` = `c`.`CourseID`)) join `ResourceType` `rt` on(`r`.`TypeID` = `rt`.`TypeID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `Level` (`LevelID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`),
  ADD CONSTRAINT `Resource_ibfk_2` FOREIGN KEY (`TypeID`) REFERENCES `ResourceType` (`TypeID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
