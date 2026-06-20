-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 21, 2025 at 08:46 PM
-- Server version: 8.0.43-0ubuntu0.22.04.1
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arteefabricsandhome1`
--

-- --------------------------------------------------------

--
-- Table structure for table `catalog_category_entity`
--

CREATE TABLE `catalog_category_entity` (
  `entity_id` int UNSIGNED NOT NULL COMMENT 'Entity ID',
  `attribute_set_id` smallint UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Attribute Set ID',
  `parent_id` int UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Parent Category ID',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Creation Time',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Update Time',
  `path` varchar(255) NOT NULL COMMENT 'Tree Path',
  `position` int NOT NULL COMMENT 'Position',
  `level` int NOT NULL DEFAULT '0' COMMENT 'Tree Level',
  `children_count` int NOT NULL COMMENT 'Child Count'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Catalog Category Table';

--
-- Dumping data for table `catalog_category_entity`
--

INSERT INTO `catalog_category_entity` (`entity_id`, `attribute_set_id`, `parent_id`, `created_at`, `updated_at`, `path`, `position`, `level`, `children_count`) VALUES
(1, 0, 0, '2012-05-08 21:02:30', '2023-06-23 21:53:17', '1', 0, 0, 45),
(2, 3, 1, '2012-08-05 21:02:30', '2025-05-01 14:48:41', '1/2', 1, 1, 44),
(19, 3, 48, '2012-09-04 20:35:28', '2023-05-12 11:27:25', '1/2/48/19', 1, 3, 0),
(20, 3, 48, '2012-09-09 08:58:19', '2023-05-12 11:28:47', '1/2/48/20', 9, 3, 3),
(21, 3, 20, '2012-08-10 08:58:19', '2023-05-12 11:28:47', '1/2/48/20/21', 2, 4, 0),
(22, 3, 20, '2012-08-10 08:58:19', '2023-05-12 11:28:47', '1/2/48/20/22', 1, 4, 0),
(23, 3, 20, '2012-08-10 08:58:20', '2023-05-12 11:28:47', '1/2/48/20/23', 3, 4, 0),
(24, 3, 48, '2012-09-09 08:58:20', '2023-05-12 11:28:31', '1/2/48/24', 7, 3, 2),
(25, 3, 24, '2012-08-10 08:58:20', '2023-05-12 11:28:31', '1/2/48/24/25', 1, 4, 0),
(26, 3, 24, '2012-08-10 08:58:20', '2023-05-12 11:28:31', '1/2/48/24/26', 2, 4, 0),
(27, 3, 48, '2012-09-09 08:58:20', '2023-05-12 11:28:10', '1/2/48/27', 5, 3, 5),
(28, 3, 27, '2012-09-09 08:58:20', '2023-05-12 11:28:10', '1/2/48/27/28', 1, 4, 0),
(29, 3, 27, '2012-08-10 08:58:20', '2023-05-12 11:28:10', '1/2/48/27/29', 3, 4, 0),
(30, 3, 27, '2012-08-10 08:58:21', '2023-05-12 11:28:10', '1/2/48/27/30', 2, 4, 0),
(31, 3, 48, '2012-08-10 08:58:21', '2023-05-12 11:28:20', '1/2/48/31', 6, 3, 2),
(32, 3, 31, '2012-08-10 08:58:21', '2023-05-12 11:28:20', '1/2/48/31/32', 2, 4, 0),
(33, 3, 31, '2012-08-10 08:58:21', '2023-05-12 11:28:20', '1/2/48/31/33', 1, 4, 0),
(34, 3, 48, '2013-02-22 17:26:07', '2023-05-12 11:28:39', '1/2/48/34', 8, 3, 0),
(35, 3, 48, '2013-04-05 16:32:30', '2023-05-12 11:32:06', '1/2/48/35', 4, 3, 0),
(36, 3, 48, '2014-06-03 00:02:15', '2023-05-12 11:27:43', '1/2/48/36', 3, 3, 3),
(37, 3, 36, '2014-06-03 00:02:50', '2023-05-12 11:27:43', '1/2/48/36/37', 3, 4, 0),
(38, 3, 36, '2014-06-03 00:03:15', '2023-05-12 11:27:43', '1/2/48/36/38', 1, 4, 0),
(39, 3, 36, '2014-06-03 00:03:35', '2023-05-12 11:27:43', '1/2/48/36/39', 2, 4, 0),
(41, 3, 27, '2014-02-07 01:04:49', '2023-05-12 11:28:10', '1/2/48/27/41', 4, 4, 0),
(42, 3, 27, '2014-06-03 00:05:16', '2023-05-12 11:28:10', '1/2/48/27/42', 5, 4, 0),
(43, 3, 46, '2014-10-10 19:29:05', '2023-05-12 11:28:56', '1/2/48/46/43', 1, 4, 0),
(44, 3, 48, '2015-04-28 01:11:06', '2023-05-12 11:29:05', '1/2/48/44', 11, 3, 1),
(45, 3, 44, '2015-04-28 01:21:16', '2023-05-12 11:29:05', '1/2/48/44/45', 1, 4, 0),
(46, 3, 48, '2015-07-13 23:36:26', '2023-05-12 11:28:56', '1/2/48/46', 10, 3, 1),
(47, 3, 48, '2019-08-06 10:28:13', '2023-05-12 11:27:33', '1/2/48/47', 2, 3, 0),
(48, 3, 2, '2023-05-12 11:27:14', '2023-06-23 21:53:17', '1/2/48', 1, 2, 43),
(49, 3, 48, '2023-06-23 00:33:12', '2023-06-23 21:53:17', '1/2/48/49', 12, 3, 14),
(50, 3, 49, '2023-06-23 00:44:22', '2023-06-23 00:44:22', '1/2/48/49/50', 1, 4, 0),
(51, 3, 49, '2023-06-23 00:47:48', '2023-06-23 00:47:48', '1/2/48/49/51', 2, 4, 0),
(52, 3, 49, '2023-06-23 00:49:58', '2023-06-23 00:49:58', '1/2/48/49/52', 3, 4, 0),
(53, 3, 49, '2023-06-23 01:15:24', '2023-06-23 01:15:24', '1/2/48/49/53', 4, 4, 0),
(54, 3, 49, '2023-06-23 01:15:51', '2023-06-23 02:04:17', '1/2/48/49/54', 5, 4, 0),
(55, 3, 49, '2023-06-23 21:44:06', '2023-06-23 21:44:06', '1/2/48/49/55', 6, 4, 0),
(56, 3, 49, '2023-06-23 21:46:13', '2023-06-23 21:46:13', '1/2/48/49/56', 7, 4, 0),
(57, 3, 49, '2023-06-23 21:46:44', '2023-06-23 21:46:44', '1/2/48/49/57', 8, 4, 0),
(58, 3, 49, '2023-06-23 21:47:09', '2023-06-23 21:47:09', '1/2/48/49/58', 9, 4, 0),
(59, 3, 49, '2023-06-23 21:47:34', '2023-06-23 21:47:34', '1/2/48/49/59', 10, 4, 0),
(60, 3, 49, '2023-06-23 21:51:14', '2023-06-23 21:51:14', '1/2/48/49/60', 11, 4, 0),
(62, 3, 49, '2023-06-23 21:51:53', '2023-06-23 21:51:53', '1/2/48/49/62', 12, 4, 0),
(63, 3, 49, '2023-06-23 21:52:40', '2023-06-23 21:52:40', '1/2/48/49/63', 13, 4, 0),
(64, 3, 49, '2023-06-23 21:53:17', '2023-06-23 21:53:17', '1/2/48/49/64', 14, 4, 0);

--
-- Triggers `catalog_category_entity`
--
DELIMITER $$
CREATE TRIGGER `trg_catalog_category_entity_after_delete` AFTER DELETE ON `catalog_category_entity` FOR EACH ROW BEGIN
INSERT IGNORE INTO `catalog_category_product_cl` (`entity_id`) VALUES (OLD.`entity_id`);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_catalog_category_entity_after_insert` AFTER INSERT ON `catalog_category_entity` FOR EACH ROW BEGIN
INSERT IGNORE INTO `catalog_category_product_cl` (`entity_id`) VALUES (NEW.`entity_id`);
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_catalog_category_entity_after_update` AFTER UPDATE ON `catalog_category_entity` FOR EACH ROW BEGIN
IF (NOT(NEW.`entity_id` <=> OLD.`entity_id`) OR NOT(NEW.`attribute_set_id` <=> OLD.`attribute_set_id`) OR NOT(NEW.`parent_id` <=> OLD.`parent_id`) OR NOT(NEW.`created_at` <=> OLD.`created_at`) OR NOT(NEW.`path` <=> OLD.`path`) OR NOT(NEW.`position` <=> OLD.`position`) OR NOT(NEW.`level` <=> OLD.`level`) OR NOT(NEW.`children_count` <=> OLD.`children_count`)) THEN INSERT IGNORE INTO `catalog_category_product_cl` (`entity_id`) VALUES (NEW.`entity_id`); END IF;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `catalog_category_entity`
--
ALTER TABLE `catalog_category_entity`
  ADD PRIMARY KEY (`entity_id`),
  ADD KEY `CATALOG_CATEGORY_ENTITY_LEVEL` (`level`),
  ADD KEY `CATALOG_CATEGORY_ENTITY_PATH` (`path`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `catalog_category_entity`
--
ALTER TABLE `catalog_category_entity`
  MODIFY `entity_id` int UNSIGNED NOT NULL AUTO_INCREMENT COMMENT 'Entity ID', AUTO_INCREMENT=65;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
