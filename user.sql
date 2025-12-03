-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 04:56 PM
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
-- Database: `simds`
--

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`) VALUES
(1, 'amil', 'amil@gmail.com', '$2y$10$PULlfwdA3DAmvnS7uaNb6ev/PU/8fSMoh2DSlpqp242'),
(2, 'amil', 'hdcjhhj@gmail.com', '$2y$10$L3SOtfwnFPqYMgixK4sxwukTylIwo6lYY8OjdzjfuD0'),
(3, 'kley', 'amil@gmail.com', '$2y$10$qLqNulpfIy9vinxa.pzMTuepnHgpbEjLnaj8OAzZv8K'),
(4, 'luy', '', '$2y$10$SOodKX9mlO5xMuD1GB6S3.TIc4u.4WaYMU3m4My9m/P'),
(6, 'akol', 'akol@gmail.com', '$2y$10$kwooMF6h7gc3rjis0kR2/OMwIFAOg9wp75sgbH17/9A'),
(7, 'amay', 'amay@gmail.com', '$2y$10$/iENpZMLRcLJuwEZTSpK5.5E0X6wPjzTe.Q8RJZaLNY'),
(8, 'melo', 'melo@gmail.com', '$2y$10$J0Bc9MmYl4Y8ei/qQhQameINEmgP/3OpuXytlID/xn.');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
