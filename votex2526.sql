-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 04:56 PM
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
-- Database: `votex2526`
--

-- --------------------------------------------------------

--
-- Table structure for table `calon`
--

CREATE TABLE `calon` (
  `id_calon` int(11) NOT NULL,
  `kod_jawatan` int(11) DEFAULT NULL,
  `nama_calon` varchar(150) DEFAULT NULL,
  `gambar` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `calon`
--

INSERT INTO `calon` (`id_calon`, `kod_jawatan`, `nama_calon`, `gambar`) VALUES
(1, 1, 'sudin bin sudan', '20250915_164346.png'),
(2, 1, 'sarimah binti sariman', '20250915_164401.png'),
(3, 2, 'Ahmad Najib', '20250915_164416.png'),
(4, 2, 'Sulaiman ELFONSO', '20250915_164429.png'),
(5, 3, 'Ahmad Jeli', '20250915_164452.png'),
(6, 3, 'Amani binti aman', '20250915_164522.png'),
(7, 4, 'budin bin din', '20250915_164556.png');

-- --------------------------------------------------------

--
-- Table structure for table `jawatan`
--

CREATE TABLE `jawatan` (
  `kod_jawatan` int(11) NOT NULL,
  `nama_jawatan` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jawatan`
--

INSERT INTO `jawatan` (`kod_jawatan`, `nama_jawatan`) VALUES
(1, 'Pengerusi'),
(2, 'Naib Pengerusi'),
(3, 'Setiausaha'),
(4, 'Bendahari');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `notel` varchar(15) NOT NULL,
  `nama` varchar(150) DEFAULT NULL,
  `katalaluan` varchar(30) DEFAULT NULL,
  `jenis_pengguna` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--

INSERT INTO `pengguna` (`notel`, `nama`, `katalaluan`, `jenis_pengguna`) VALUES
('111', 'Abun', '111', 'pengundi'),
('123', 'Alia', '123', 'admin'),
('123123123123', '123', '123', 'pengundi'),
('222', 'Alias', '222', 'pengundi');

-- --------------------------------------------------------

--
-- Table structure for table `undian`
--

CREATE TABLE `undian` (
  `notel` varchar(15) NOT NULL,
  `id_calon` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `calon`
--
ALTER TABLE `calon`
  ADD PRIMARY KEY (`id_calon`),
  ADD KEY `kod_jawatan` (`kod_jawatan`);

--
-- Indexes for table `jawatan`
--
ALTER TABLE `jawatan`
  ADD PRIMARY KEY (`kod_jawatan`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`notel`);

--
-- Indexes for table `undian`
--
ALTER TABLE `undian`
  ADD PRIMARY KEY (`notel`,`id_calon`),
  ADD KEY `id_calon` (`id_calon`),
  ADD KEY `notel` (`notel`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `calon`
--
ALTER TABLE `calon`
  MODIFY `id_calon` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jawatan`
--
ALTER TABLE `jawatan`
  MODIFY `kod_jawatan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `calon`
--
ALTER TABLE `calon`
  ADD CONSTRAINT `calon_ibfk_1` FOREIGN KEY (`kod_jawatan`) REFERENCES `jawatan` (`kod_jawatan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `undian`
--
ALTER TABLE `undian`
  ADD CONSTRAINT `undian_ibfk_1` FOREIGN KEY (`id_calon`) REFERENCES `calon` (`id_calon`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `undian_ibfk_2` FOREIGN KEY (`notel`) REFERENCES `pengguna` (`notel`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
