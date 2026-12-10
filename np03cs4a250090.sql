-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 10, 2026 at 03:07 PM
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
-- Database: `np03cs4a250090`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `Image` varchar(100) DEFAULT NULL,
  `Level` varchar(50) DEFAULT NULL,
  `Length` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CourseName`, `Description`, `Image`, `Level`, `Length`) VALUES
(1, 'Web Development', 'Learn HTML and CSS.', 'web.jpg', 'Beginner', 6),
(2, 'Programming', 'Learn coding skills.', 'programming.jpg', 'Beginner', 5),
(3, 'Mathematics', 'Improve your math skills.', 'math.jpg', 'Intermediate', 8);

-- --------------------------------------------------------

--
-- Stand-in structure for view `CourseResources`
-- (See below for the actual view)
--
CREATE TABLE `CourseResources` (
`CourseName` varchar(100)
,`Title` varchar(100)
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
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` varchar(10) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `CustomerCity`) VALUES
('C01', 'Sunita Rai', 'Kathmandu'),
('C02', 'Rajan Thapa', 'Pokhara'),
('C03', 'Anisha Gurung', 'Lalitpur');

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
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(100) DEFAULT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `URL`, `CourseID`) VALUES
(1, 'HTML Tutorials', 'https://www.w3schools.com/html/', 1),
(2, 'CSS Tutorials', 'https://www.w3schools.com/css/', 1),
(3, 'JavaScript Tutorials', 'https://www.w3schools.com/js/', 2),
(4, 'Khan Academy', 'https://www.khanacademy.org/', NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `vw_KAthmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `vw_KAthmanduOrders` (
`CustomerName` varchar(100)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD PRIMARY KEY (`CustomerID`,`Phone`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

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
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `CourseResources`
--
DROP TABLE IF EXISTS `CourseResources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250090`@`localhost` SQL SECURITY DEFINER VIEW `CourseResources`  AS SELECT `Course`.`CourseName` AS `CourseName`, `Resource`.`Title` AS `Title` FROM (`Course` join `Resource` on(`Course`.`CourseID` = `Resource`.`CourseID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `vw_KAthmanduOrders`
--
DROP TABLE IF EXISTS `vw_KAthmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250090`@`localhost` SQL SECURITY DEFINER VIEW `vw_KAthmanduOrders`  AS SELECT `c`.`CustomerName` AS `CustomerName`, `c`.`CustomerCity` AS `CustomerCity`, `o`.`OrderID` AS `OrderID`, `p`.`ProductName` AS `ProductName`, `p`.`Price` AS `Price` FROM ((`Customers` `c` join `Orders` `o` on(`o`.`CustomerID` = `c`.`CustomerID`)) join `Products` `p` on(`p`.`ProductID` = `o`.`ProductID`)) WHERE `c`.`CustomerCity` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhones`
--
ALTER TABLE `CustomerPhones`
  ADD CONSTRAINT `CustomerPhones_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Products` (`ProductID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
