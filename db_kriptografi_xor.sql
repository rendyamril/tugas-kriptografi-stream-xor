-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 06, 2026 at 09:37 AM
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
-- Database: `db_kriptografi_xor`
--

-- --------------------------------------------------------

--
-- Table structure for table `data_rahasia`
--

CREATE TABLE `data_rahasia` (
  `id` int(11) NOT NULL,
  `nama_terenkripsi` text NOT NULL,
  `pesan_terenkripsi` text NOT NULL,
  `dibuat_pada` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `data_rahasia`
--

INSERT INTO `data_rahasia` (`id`, `nama_terenkripsi`, `pesan_terenkripsi`, `dibuat_pada`) VALUES
(2, 'Bys9LTg=', 'Hy89LiAxaz48IDVvNEdeUV91LCEoLzQqIWk0PW89U0dTXnUlJjsyNmshJjY1', '2026-12-06 08:33:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `data_rahasia`
--
ALTER TABLE `data_rahasia`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `data_rahasia`
--
ALTER TABLE `data_rahasia`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
