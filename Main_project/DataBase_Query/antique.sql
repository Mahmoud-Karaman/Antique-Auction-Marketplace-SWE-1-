-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 08:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `antique`
--

-- --------------------------------------------------------

--
-- Table structure for table `bid`
--

CREATE TABLE `bid` (
  `BidId` varchar(40) NOT NULL,
  `Amount` int(11) NOT NULL,
  `TimeTamp` datetime NOT NULL,
  `CollectorId` varchar(40) NOT NULL,
  `ItemId` varchar(40) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

CREATE TABLE `item` (
  `ItemId` varchar(40) NOT NULL,
  `Description` varchar(500) NOT NULL,
  `Title` varchar(30) NOT NULL,
  `InitialPrice` int(11) NOT NULL,
  `AuctionStartTime` datetime NOT NULL,
  `AuctionEndTime` datetime NOT NULL,
  `Status` varchar(15) DEFAULT NULL,
  `Image` varchar(250) DEFAULT NULL,
  `Curator_Id` varchar(40) NOT NULL,
  `Admin_Id` varchar(40) DEFAULT NULL,
  `Category` varchar(20) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Table structure for table `item_tags`
--

CREATE TABLE `item_tags` (
  `TagId` varchar(45) NOT NULL,
  `ItemId` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tag`
--

CREATE TABLE `tag` (
  `TagId` varchar(45) NOT NULL,
  `KeyWord` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserId` varchar(40) NOT NULL,
  `Name` varchar(70) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `ThePassword` varchar(255) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `City` varchar(25) NOT NULL,
  `NationalId` varchar(35) NOT NULL,
  `TypeUser` varchar(10) NOT NULL,
  `AccountStatus` varchar(45) DEFAULT NULL,
  `ApprovedByAdmin` varchar(40) DEFAULT NULL
) ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`UserId`, `Name`, `Email`, `ThePassword`, `Phone`, `City`, `NationalId`, `TypeUser`, `AccountStatus`, `ApprovedByAdmin`) VALUES
('ADM-001', 'Mahmoud Admin', 'admin@antique.com', 'admin123', '01000000000', 'Cairo', '29901010100001', 'Admin', 'Active', NULL),
('COL-001', 'Youssef Al-Khalidi', 'youssef@mail.com', '123456', '01012345671', 'Cairo', '30105120100112', 'Collector', 'Active', 'ADM-001'),
('COL-002', 'Mona Ahmed', 'mona@mail.com', '123456', '01123456782', 'Alexandria', '30208150200334', 'Collector', 'Active', 'ADM-001'),
('COL-003', 'Omar Khaled', 'omar@mail.com', '123456', '01234567893', 'Giza', '30011202100556', 'Collector', 'Active', 'ADM-001'),
('CUR-001', 'Sara Hassan', 'sara@antique.com', '123456', '01555555554', 'Cairo', '29803100100778', 'Curator', 'Pending', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bid`
--
ALTER TABLE `bid`
  ADD PRIMARY KEY (`BidId`),
  ADD KEY `FK_B_C` (`CollectorId`),
  ADD KEY `FK_B_I` (`ItemId`);

--
-- Indexes for table `item`
--
ALTER TABLE `item`
  ADD PRIMARY KEY (`ItemId`),
  ADD KEY `FK_I_C` (`Curator_Id`),
  ADD KEY `FK_I_A` (`Admin_Id`);

--
-- Indexes for table `item_tags`
--
ALTER TABLE `item_tags`
  ADD PRIMARY KEY (`TagId`,`ItemId`),
  ADD KEY `FK_IT_I` (`ItemId`);

--
-- Indexes for table `tag`
--
ALTER TABLE `tag`
  ADD PRIMARY KEY (`TagId`),
  ADD UNIQUE KEY `KeyWord` (`KeyWord`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserId`),
  ADD UNIQUE KEY `Email` (`Email`),
  ADD UNIQUE KEY `NationalId` (`NationalId`),
  ADD KEY `FK_C_A` (`ApprovedByAdmin`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bid`
--
ALTER TABLE `bid`
  ADD CONSTRAINT `FK_B_C` FOREIGN KEY (`CollectorId`) REFERENCES `users` (`UserId`),
  ADD CONSTRAINT `FK_B_I` FOREIGN KEY (`ItemId`) REFERENCES `item` (`ItemId`) ON DELETE CASCADE;

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `FK_I_A` FOREIGN KEY (`Admin_Id`) REFERENCES `users` (`UserId`),
  ADD CONSTRAINT `FK_I_C` FOREIGN KEY (`Curator_Id`) REFERENCES `users` (`UserId`);

--
-- Constraints for table `item_tags`
--
ALTER TABLE `item_tags`
  ADD CONSTRAINT `FK_IT_I` FOREIGN KEY (`ItemId`) REFERENCES `item` (`ItemId`),
  ADD CONSTRAINT `FK_IT_T` FOREIGN KEY (`TagId`) REFERENCES `tag` (`TagId`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `FK_C_A` FOREIGN KEY (`ApprovedByAdmin`) REFERENCES `users` (`UserId`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
