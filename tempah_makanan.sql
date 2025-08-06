-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 13, 2025 at 05:13 PM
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
-- Database: `tempah_makanan`
--

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `idkategori` varchar(5) NOT NULL,
  `kategorimenu` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`idkategori`, `kategorimenu`) VALUES
('CM', 'KOMBO'),
('MK', 'MAKANAN'),
('MN', 'MINUMAN');

-- --------------------------------------------------------

--
-- Table structure for table `menu`
--

CREATE TABLE `menu` (
  `idmenu` varchar(50) NOT NULL,
  `namamenu` varchar(100) DEFAULT NULL,
  `idkategori` varchar(50) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `harga` double(5,2) DEFAULT NULL,
  `gambar` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu`
--

INSERT INTO `menu` (`idmenu`, `namamenu`, `idkategori`, `keterangan`, `harga`, `gambar`) VALUES
('10', 'Kombo E', 'CM', 'Avocado ten, coke', 8.00, '2025-02-17-230924.png'),
('11', 'Kombo 1', 'CM', 'Maguro, iced matcha latte', 9.50, '2025-02-17-231217.png'),
('12', 'Avocado Ten ', 'MK', 'Alpukat goreng , mayonis ,kepingan rumpai laut', 2.20, '2025-01-15-012538.jpg'),
('14', 'Coke', 'MN', 'Minuman berkabonat', 3.00, '2025-02-17-224146.jpeg'),
('15', 'Kombo 2', 'CM', 'salmon, iced matcha latte', 7.90, '2025-02-17-231256.png'),
('17', 'Iced Matcha Latte', 'MN', 'green tea with milk', 5.00, '2025-02-17-224646.webp'),
('18', 'Kombo 3', 'CM', 'Kanimaki, iced matcha latte', 9.90, '2025-02-17-231347.png'),
('19', 'Kombo 4', 'CM', 'Tempura ebi, iced matcha latte', 12.00, '2025-02-17-231437.png'),
('2', 'Kombo A', 'CM', 'salmon sushi, coke', 6.00, '2025-02-17-230005.png'),
('20', 'Kombo 5', 'CM', 'Avocado Ten, iced matcha latte', 10.00, '2025-02-17-231942.png'),
('21', 'Tempura ebi', 'MK', 'Udang salut tepung mayonis,ke pingan rumpai laut', 2.70, '2025-01-15-013810.jpeg'),
('3', 'Kombo B', 'CM', 'Maguro, coke', 5.50, '2025-02-17-230258.png'),
('4', 'Salmon', 'MK', 'Salmon mentah', 2.20, '2025-01-15-013344.jpeg'),
('5', 'Kombo C', 'CM', 'Tempura Ebi, coke', 7.00, '2025-02-17-230440.png'),
('6', 'Kombo D', 'CM', 'Kanimaki, coke', 6.00, '2025-02-17-230824.png'),
('7', 'Maguro ', 'MK', 'Tuna mentah', 2.50, '2025-01-15-013107.webp'),
('8', 'Kanimaki', 'MK', 'Batang ketam dan dibalut rumpai laut', 1.70, '2025-01-15-013619.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `pengguna`
--

CREATE TABLE `pengguna` (
  `notel` varchar(15) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(60) DEFAULT NULL,
  `tahap` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengguna`
--


INSERT INTO `pengguna` (`notel`, `password`, `nama`, `tahap`) VALUES
('123', '$2y$10$uLtmGkOQtWLQ3ASGjUTsQuCsBE13FvnkzXODLR1lYdXeWh8Q.iQE6', 'ALYA', 'PEMBELI'), 
('456', '$2y$10$uLtmGkOQtWLQ3ASGjUTsQuCsBE13FvnkzXODLR1lYdXeWh8Q.iQE6', 'Lily', 'ADMIN');


-- --------------------------------------------------------

--
-- Table structure for table `resit`
--

CREATE TABLE `resit` (
  `noresit` varchar(30) NOT NULL,
  `notel` varchar(15) DEFAULT NULL,
  `tarikh` timestamp NOT NULL DEFAULT current_timestamp(),
  `jenistemp` varchar(50) DEFAULT NULL,
  `statustemp` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resit`
--

INSERT INTO `resit` (`noresit`, `notel`, `tarikh`, `jenistemp`, `statustemp`) VALUES
('44413225213341', '123', '2025-02-13 13:33:41', 'BUNGKUS', 'Dalam Proses');

-- --------------------------------------------------------

--
-- Table structure for table `tempahan`
--

CREATE TABLE `tempahan` (
  `noresit` varchar(30) NOT NULL,
  `idmenu` varchar(50) NOT NULL,
  `hargaasal` double(5,2) DEFAULT NULL,
  `kuantiti` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tempahan`
--

INSERT INTO `tempahan` (`noresit`, `idmenu`, `hargaasal`, `kuantiti`) VALUES
('44413225213341', '21', 2.70, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`idkategori`);

--
-- Indexes for table `menu`
--
ALTER TABLE `menu`
  ADD PRIMARY KEY (`idmenu`),
  ADD KEY `id_kategori` (`idkategori`);

--
-- Indexes for table `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`notel`);

--
-- Indexes for table `resit`
--
ALTER TABLE `resit`
  ADD PRIMARY KEY (`noresit`),
  ADD KEY `notel` (`notel`);

--
-- Indexes for table `tempahan`
--
ALTER TABLE `tempahan`
  ADD PRIMARY KEY (`noresit`,`idmenu`),
  ADD KEY `id_menu` (`idmenu`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `menu`
--
ALTER TABLE `menu`
  ADD CONSTRAINT `menu_ibfk_1` FOREIGN KEY (`idkategori`) REFERENCES `kategori` (`idkategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `resit`
--
ALTER TABLE `resit`
  ADD CONSTRAINT `resit_ibfk_1` FOREIGN KEY (`notel`) REFERENCES `pengguna` (`notel`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tempahan`
--
ALTER TABLE `tempahan`
  ADD CONSTRAINT `tempahan_ibfk_1` FOREIGN KEY (`noresit`) REFERENCES `resit` (`noresit`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `tempahan_ibfk_2` FOREIGN KEY (`idmenu`) REFERENCES `menu` (`idmenu`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
