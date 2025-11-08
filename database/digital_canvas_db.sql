-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 08, 2025 at 09:34 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digital_canvas_db`
--

--
-- Dumping data for table `gambar_proyek`
--

INSERT INTO `gambar_proyek` (`id_gambar`, `id_proyek`, `url_gambar`, `keterangan`, `urutan`) VALUES
(1, 7, 'uploads/690e1e2b5bb90.png', 'gg', 1),
(2, 7, 'https://www.anabolio.com/', 'ana bolio', 2);

--
-- Dumping data for table `permintaan_klien`
--

INSERT INTO `permintaan_klien` (`id_permintaan`, `nama_lengkap`, `email`, `nomor_telp`, `jenis_website`, `budget`, `deskripsi_tambahan`, `status`, `tgl_masuk`) VALUES
(1, 'Ripa yanti', 'ripar405@gmail.com', '081356206507', 'Kustom', '< 5 Juta', 'lalala', 'Baru', '2025-11-07 18:28:39'),
(2, 'Ripa yanti', 'ripar405@gmail.com', '081356206507', 'E-commerce', '> 30 Juta', '', 'Baru', '2025-11-07 22:50:56'),
(3, 'digital_canvas_db', 'demitaaamitaaa@gmail.com', '08875510818', 'Profil Perusahaan', '< 5 Juta', 'gghh', 'Baru', '2025-11-08 13:52:24'),
(4, 'digital_canvas_db', 'demitaaamitaaa@gmail.com', '08875510818', 'Profil Perusahaan', '< 5 Juta', 'gg', 'Baru', '2025-11-08 15:12:23');

--
-- Dumping data for table `proyek`
--

INSERT INTO `proyek` (`id_proyek`, `judul`, `kategori`, `deskripsi_singkat`, `tantangan`, `solusi`, `url_live`, `tgl_selesai`) VALUES
(7, 'UI/UX ', '', NULL, NULL, NULL, NULL, NULL);

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'mita', 'demitaaamitaaa@gmail.com', '$2y$10$8d14SOe7gcFj7Qzr4WG4LulDIBMlFhZ/MmOVBWSvNLbmq.9EAGpcu', 'user', '2025-11-07 23:24:39');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
