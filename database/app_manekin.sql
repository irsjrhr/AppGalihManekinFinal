-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 13, 2025 at 08:31 PM
-- Server version: 5.7.31
-- PHP Version: 7.3.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `app_manekin`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_file`
--

DROP TABLE IF EXISTS `data_file`;
CREATE TABLE IF NOT EXISTS `data_file` (
  `id_file` int(11) NOT NULL AUTO_INCREMENT,
  `user_admin` varchar(100) NOT NULL,
  `tipe_penyimpanan` varchar(100) NOT NULL,
  `nama_file` varchar(100) NOT NULL,
  `source_file` text NOT NULL,
  `status` varchar(100) NOT NULL,
  `waktu` date NOT NULL,
  PRIMARY KEY (`id_file`)
) ENGINE=MyISAM AUTO_INCREMENT=136 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `data_level`
--

DROP TABLE IF EXISTS `data_level`;
CREATE TABLE IF NOT EXISTS `data_level` (
  `id_level` int(11) NOT NULL AUTO_INCREMENT,
  `nama_level` varchar(100) NOT NULL,
  `user_admin` varchar(100) NOT NULL,
  `waktu` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`id_level`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `data_level`
--

INSERT INTO `data_level` (`id_level`, `nama_level`, `user_admin`, `waktu`, `status`) VALUES
(18, 'admin', 'admin', '2025-07-10', 'ACTIVE'),
(19, 'mentor', 'admin', '2025-07-10', 'ACTIVE'),
(20, 'user', 'admin', '2025-07-10', 'ACTIVE');

-- --------------------------------------------------------

--
-- Table structure for table `data_manekin`
--

DROP TABLE IF EXISTS `data_manekin`;
CREATE TABLE IF NOT EXISTS `data_manekin` (
  `id_model` int(11) NOT NULL AUTO_INCREMENT,
  `nama_model` varchar(100) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `id_file_thumb` varchar(100) NOT NULL,
  `source_file_thumb` text NOT NULL,
  `id_file_model` varchar(100) NOT NULL,
  `source_file_model` text NOT NULL,
  `waktu` date NOT NULL,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`id_model`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `data_user`
--

DROP TABLE IF EXISTS `data_user`;
CREATE TABLE IF NOT EXISTS `data_user` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `user` varchar(100) NOT NULL,
  `user_pembuat` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `id_file_profile` varchar(100) NOT NULL,
  `source_file_profile` text NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `level` varchar(100) NOT NULL,
  `waktu` date NOT NULL,
  `status` varchar(100) NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `data_user`
--

INSERT INTO `data_user` (`id_user`, `user`, `user_pembuat`, `password`, `id_file_profile`, `source_file_profile`, `nama`, `alamat`, `email`, `level`, `waktu`, `status`) VALUES
(43, 'admin', 'REGISTER', 'admin', '122', 'http://localhost/My_Script/SCRIPT_PROJECT/client_product/Konsep_OOP/APP_BASE_CI_3/APP_GALIH_MANEKIN/service_file/asset_storage/admin/6899157cc2ca2_file_admin2025-08-10_6899157cc2ca6.jpg', 'Galih ', 'NULL', 'admin@gmail.com', 'admin', '2025-07-10', 'ACTIVE'),
(44, 'shandy2', 'REGISTER', 'admin', '', '', 'Irshandy Juniar Hardai', 'NULL', 'irsh@gmail.com', 'admin', '2025-07-20', 'ACTIVE'),
(45, 'shandy8888', 'USER_HEADER_LOGIN_TESTING', 'shandy28', '', '', 'Irshandy', 'NULL', 'ir@gmail.com', 'admin', '2025-07-27', 'ACTIVE'),
(46, 'jjknsdnasdn', 'USER_HEADER_LOGIN_TESTING', 'shandy28', '', '', 'Shand', 'NULL', 'irshandy@gmail.com', 'admin', '2025-07-27', 'ACTIVE'),
(47, 'asjfbdjhfbjhdfbjhdfb', 'USER_HEADER_LOGIN_TESTING', 'admin', '', '', 'shandy', 'NULL', 'irshandy@Gmail.', 'admin', '2025-07-28', 'ACTIVE'),
(48, 'trial', 'USER_HEADER_LOGIN_TESTING', 'admin', '', '', 'Akun Triaa', 'NULL', 'trial@gmail.com', 'admin', '2025-07-29', 'ACTIVE'),
(49, 'USER_HEADER_LOGIN_TESTING', 'USER_HEADER_LOGIN_TESTING', 'admin', '', '', 'USER_HEADER_LOGIN_TESTING', 'NULL', 'USER_HEADER_LOGIN_TESTING@gmail.com', 'admin', '2025-07-29', 'ACTIVE'),
(50, 'adfdf', 'USER_HEADER_LOGIN_TESTING', 'ad', '', '', 'saasd', 'NULL', 'dsf@dd', 'admin', '2025-07-29', 'ACTIVE'),
(51, 'asbdabs', 'USER_HEADER_LOGIN_TESTING', 'admin', '', '', 'asdasd', 'NULL', 'sd@gd', 'admin', '2025-07-29', 'ACTIVE'),
(52, 'asdad', 'USER_HEADER_LOGIN_TESTING', 'admin', '', '', 'sdasdadsdasd', 'NULL', 'sdasda@daasd', 'admin', '2025-07-29', 'ACTIVE'),
(53, 'shandy', '', 'admin', '', '', 'shandy', 'NULL', 'irshandy.juniar88@gmail.com', 'user', '2025-08-13', 'ACTIVE'),
(54, 'sandi', '', 'admin', '', '', 'shandy', 'NULL', 'irshandy.juniar88@gmail.com', 'user', '2025-08-13', 'ACTIVE'),
(55, 'sandi88', '', 'admin', '', '', 'sandi', 'NULL', 'sandi@gmail.com', 'user', '2025-08-13', 'ACTIVE'),
(56, 'galih', '', 'admin', '', '', 'galih', 'NULL', 'galih@gmail.com', 'user', '2025-08-13', 'ACTIVE');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
