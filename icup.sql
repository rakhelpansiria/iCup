-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 02:45 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `icup`
--

-- --------------------------------------------------------

--
-- Table structure for table `ikan`
--

CREATE TABLE `ikan` (
  `id_ikan` int NOT NULL,
  `nama_ikan` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci NOT NULL,
  `ciri_ciri` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `ukuran` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `asal` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `sifat` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `perawatan` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ikan`
--

INSERT INTO `ikan` (`id_ikan`, `nama_ikan`, `deskripsi`, `ciri_ciri`, `ukuran`, `asal`, `sifat`, `perawatan`, `gambar`, `created_at`) VALUES
(1, 'Halfmoon', 'Ekornya mekar membentuk setengah lingkaran 180 derajat. Favorit kontes, tapi siripnya mudah robek.', 'Sirip lebar', '6-7 cm', 'Persilangan', 'Aktif', 'Sedang', 'img/halfmoon.jpg', '2026-12-11 12:51:32'),
(2, 'Plakat', 'Sirip pendek dan badan kekar. Lincah dan tahan banting, cocok untuk pemula.', 'Sirip pendek', '5-6 cm', 'Thailand', 'Gesit', 'Mudah', 'img/plakat.jpg', '2026-12-11 12:51:32'),
(3, 'Crowntail', 'Sirip berjumbai seperti mahkota dengan ujung runcing yang khas.', 'Sirip mahkota', '6-7 cm', 'Indonesia', 'Tenang', 'Sedang', 'img/crowntail.jpg', '2026-12-11 12:51:32'),
(4, 'Giant', 'Tubuhnya jauh lebih besar dari cupang biasa, jadi butuh wadah yang lebih luas.', 'Ukuran besar', '10-12 cm', 'Hasil seleksi', 'Kalem', 'Sedang', 'img/giant.jpg', '2026-12-11 12:51:32'),
(5, 'Koi', 'Punya pola belang putih, oranye, dan hitam seperti ikan koi. Koi itu pola warna, bukan bentuk sirip.', 'Pola warna', '5-6 cm', 'Hasil seleksi', 'Ramah', 'Mudah', 'img/koi.jpg', '2026-12-11 12:51:32'),
(6, 'Double Tail', 'Ekornya bercabang dua dan sirip punggungnya lebih panjang dari cupang biasa.', 'Ekor ganda', '6-7 cm', 'Persilangan', 'Aktif', 'Sedang', 'img/doubletail.jpg', '2026-12-11 12:51:32'),
(7, 'Veiltail', 'Ekornya menjuntai ke bawah seperti kerudung. Paling gampang ditemui di toko.', 'Ekor kerudung', '5-6 cm', 'Tipe klasik', 'Kalem', 'Mudah', 'img/veiltail.jpg', '2026-12-11 12:51:32'),
(8, 'Dumbo Ear', 'Sirip dadanya besar dan melambai seperti telinga gajah, jadi kelihatan lucu.', 'Sirip dada besar', '6-7 cm', 'Persilangan', 'Santai', 'Sedang', 'img/dumbo.jpg', '2026-12-11 12:51:32');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `nama_lengkap` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `create_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `ikan`
--
ALTER TABLE `ikan`
  ADD PRIMARY KEY (`id_ikan`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `ikan`
--
ALTER TABLE `ikan`
  MODIFY `id_ikan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
