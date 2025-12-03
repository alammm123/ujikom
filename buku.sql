-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 04:51 PM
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
-- Table structure for table `buku`
--

CREATE TABLE `buku` (
  `id_buku` int(20) NOT NULL,
  `judul_buku` varchar(50) NOT NULL,
  `penulis` varchar(50) NOT NULL,
  `harga` int(50) NOT NULL,
  `tanggal_input` date NOT NULL,
  `gambar` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `buku`
--

INSERT INTO `buku` (`id_buku`, `judul_buku`, `penulis`, `harga`, `tanggal_input`, `gambar`) VALUES
(14, 'Cantik Itu Luka', 'Eka Kurniawan', 110000, '2025-12-03', '9786020366517_Cantik-Itu-Luka-Hard-Cover---Limited-Edition.jpg'),
(15, 'The Alchemist (Sang Alkemis)', 'Paulo Coelho', 89000, '2025-12-03', '9786020656069_Sang_Alkemis_cov.jpg'),
(16, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 165000, '2025-12-03', '75a6b5120b9e7c1fa267bb1d9267f31e.jpeg'),
(17, 'Negeri 5 Menara', 'Ahmad Fuadi', 95000, '2025-12-03', 'OIP.jpeg'),
(18, 'Rich Dad Poor Dad', 'Robert Kiyosaki', 109000, '2025-12-03', 'OIP (1).jpeg'),
(19, 'Pulang', 'Tere Liye', 90000, '2025-12-03', 'OIP (2).jpeg'),
(20, 'Serangkai', 'Valerie Patkar', 105000, '2025-12-03', 'OIP (3).jpeg'),
(21, 'Seni Hidup Minimalis', 'Fumio Sasaki', 85000, '2025-12-03', '1.jpg'),
(22, 'Dilan 1990', 'Pidi Baiq', 79000, '2025-12-03', '74492_f.jpg'),
(23, 'Sebuah Seni untuk Bersikap Bodo Amat', 'Mark Manson', 88000, '2025-12-03', 'OIP (4).jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id_buku`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buku`
--
ALTER TABLE `buku`
  MODIFY `id_buku` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
