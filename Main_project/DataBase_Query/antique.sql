-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 11:12 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `antiqestore`
--
CREATE DATABASE IF NOT EXISTS `antiqestore` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `antiqestore`;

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
  `Phone` varchar(14) NOT NULL,
  `City` varchar(25) NOT NULL,
  `NationalId` varchar(35) NOT NULL,
  `TypeUser` varchar(10) NOT NULL,
  `AccountStatus` varchar(45) DEFAULT NULL,
  `ApprovedByAdmin` varchar(40) DEFAULT NULL
) ;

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
  ADD UNIQUE KEY `UQ_T_KeyWord` (`KeyWord`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserId`),
  ADD UNIQUE KEY `UQ_U_Email` (`Email`),
  ADD UNIQUE KEY `UQ_U_NationalId` (`NationalId`),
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
--
-- Database: `antique`
--
CREATE DATABASE IF NOT EXISTS `antique` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `antique`;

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

--
-- Dumping data for table `bid`
--

INSERT INTO `bid` (`BidId`, `Amount`, `TimeTamp`, `CollectorId`, `ItemId`) VALUES
('BID-6b0f230fd1d78', 970, '2026-12-01 21:42:07', 'COL-001', 'ITM-006'),
('BID-6b0f28a93c632', 1003, '2026-12-01 22:06:01', 'COL-001', 'ITM-006'),
('BID-6b0f2d3aa9f2a', 1037, '2026-12-01 22:25:30', 'COL-001', 'ITM-006'),
('BID-INIT-001', 420, '2026-12-01 15:30:00', 'COL-001', 'ITM-002');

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

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`ItemId`, `Description`, `Title`, `InitialPrice`, `AuctionStartTime`, `AuctionEndTime`, `Status`, `Image`, `Curator_Id`, `Admin_Id`, `Category`) VALUES
('ITM-001', 'Rare glazed ceramic vase with traditional geometric motifs', 'Ancient Pottery Vase', 1500, '2026-12-02 10:00:00', '2026-12-09 22:00:00', 'Active', 'images/pottery_vase.jpg', 'CUR-001', NULL, 'POTTERY'),
('ITM-002', 'Hand-struck silver coin from the late 19th century with clear royal inscription.', 'Silver Ottoman Coin', 400, '2026-12-01 08:00:00', '2026-12-10 23:59:00', 'Active', 'images/ottoman_coin.jpg', 'CUR-001', NULL, 'COINS'),
('ITM-003', 'Illuminated Arabic calligraphy page on aged rag paper with gold leaf accents.', 'Calligraphy Manuscript', 2200, '2026-11-30 12:00:00', '2026-12-08 20:00:00', 'Active', 'images/manuscript_page.jpg', 'CUR-002', NULL, 'MANUSCRIPT'),
('ITM-004', 'Vintage 18k gold filigree brooch set with a natural turquoise cabochon.', 'Turquoise Gold Brooch', 1850, '2026-12-01 10:00:00', '2026-12-12 18:00:00', 'Active', 'images/gold_brooch.jpg', 'CUR-002', NULL, 'JEWELRY'),
('ITM-005', 'Carved walnut side table with mother-of-pearl inlay and classic turned legs.', 'Inlaid Walnut Table', 3100, '2026-11-29 09:00:00', '2026-12-15 21:00:00', 'Active', 'images/walnut_table.jpg', 'CUR-001', NULL, 'FURNITURE'),
('ITM-006', 'Archaeological terracotta amphora with twin handles and mineral patina.', 'Terracotta Amphora', 950, '2026-12-01 00:00:00', '2026-12-07 23:00:00', 'Active', 'images/terracotta_amphora.jpg', 'CUR-001', NULL, 'POTTERY'),
('ITM-010', 'Hand-engraved brass astrolabe with Arabic star markings and fine graduation lines.', 'Brass Astrolabe', 2800, '2026-12-01 09:00:00', '2026-12-14 22:00:00', 'Active', 'images/brass_astrolabe.jpg', 'CUR-003', NULL, 'COINS'),
('ITM-011', 'Antique hand-painted ceramic bowl featuring cobalt blue glaze and floral motifs.', 'Cobalt Ceramic Bowl', 1250, '2026-11-30 10:00:00', '2026-12-11 20:00:00', 'Active', 'images/cobalt_bowl.jpg', 'CUR-003', NULL, 'POTTERY');

-- --------------------------------------------------------

--
-- Table structure for table `item_tags`
--

CREATE TABLE `item_tags` (
  `TagId` varchar(45) NOT NULL,
  `ItemId` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_tags`
--

INSERT INTO `item_tags` (`TagId`, `ItemId`) VALUES
('TAG-01', 'ITM-002'),
('TAG-02', 'ITM-003'),
('TAG-03', 'ITM-004'),
('TAG-04', 'ITM-005'),
('TAG-05', 'ITM-006'),
('TAG-10', 'ITM-010'),
('TAG-11', 'ITM-010'),
('TAG-11', 'ITM-011'),
('TAG-12', 'ITM-010'),
('TAG-13', 'ITM-011'),
('TAG-14', 'ITM-011');

-- --------------------------------------------------------

--
-- Table structure for table `tag`
--

CREATE TABLE `tag` (
  `TagId` varchar(45) NOT NULL,
  `KeyWord` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tag`
--

INSERT INTO `tag` (`TagId`, `KeyWord`) VALUES
('TAG-12', 'astronomy'),
('TAG-10', 'brass'),
('TAG-02', 'calligraphy'),
('TAG-13', 'cobalt'),
('TAG-14', 'glazed'),
('TAG-03', 'gold'),
('TAG-01', 'silver'),
('TAG-05', 'terracotta'),
('TAG-11', 'vintage'),
('TAG-04', 'walnut');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserId` varchar(40) NOT NULL,
  `Name` varchar(70) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `ThePassword` varchar(255) NOT NULL,
  `Phone` varchar(14) NOT NULL,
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
('COL-001', 'Omar Farouk', 'omar.collector@example.com', 'hashed_password_789', '01298765432', 'Giza', '29811201800456', 'Collector', 'Active', NULL),
('CUR-001', 'Khaled Mansour', 'khaled.curator@example.com', 'hashed_password_123', '01012345678', 'Cairo', '29501011234567', 'Curator', 'Active', NULL),
('CUR-002', 'Nadia El-Sayed', 'nadia.curator@example.com', 'hashed_password_456', '01122334455', 'Alexandria', '29205140102345', 'Curator', 'Active', NULL),
('CUR-003', 'Tariq Hassan', 'tariq.curator@example.com', 'hashed_password_321', '01055667788', 'Cairo', '29004120100987', 'Curator', 'Active', NULL);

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
--
-- Database: `commercial`
--
CREATE DATABASE IF NOT EXISTS `commercial` DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE `commercial`;
--
-- Database: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Table structure for table `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Table structure for table `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Table structure for table `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Table structure for table `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Table structure for table `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Table structure for table `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Table structure for table `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

-- --------------------------------------------------------

--
-- Table structure for table `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Table structure for table `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Table structure for table `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Table structure for table `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Dumping data for table `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2019-10-21 13:37:09', '{\"Console\\/Mode\":\"collapse\"}');

-- --------------------------------------------------------

--
-- Table structure for table `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Table structure for table `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Indexes for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Indexes for table `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Indexes for table `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Indexes for table `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Indexes for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Indexes for table `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Indexes for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Indexes for table `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Indexes for table `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Indexes for table `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Indexes for table `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Indexes for table `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Indexes for table `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Indexes for table `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Database: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
