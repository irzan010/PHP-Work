-- ==========================================================================
-- Database Setup Script for CRUD Application
-- ==========================================================================

-- 1. Create the database if it doesn't already exist
CREATE DATABASE IF NOT EXISTS `crud`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

-- 2. Select the database
USE `crud`;

-- 3. Create the `crud010` table matching your PHP queries
CREATE TABLE IF NOT EXISTS `crud010` (
  `ID` INT(11) NOT NULL AUTO_INCREMENT,
  `First Name` VARCHAR(100) NOT NULL,
  `Last Name` VARCHAR(100) NOT NULL,
  `Email` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Optional sample records so your table isn't empty on first load
INSERT INTO `crud010` (`First Name`, `Last Name`, `Email`) VALUES
('Ada', 'Lovelace', 'ada.lovelace@analytical.io'),
('Alan', 'Turing', 'alan.turing@bletchley.org'),
('Grace', 'Hopper', 'grace.hopper@compiler.dev');