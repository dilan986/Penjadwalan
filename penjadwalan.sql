-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2023 at 03:33 AM
-- Server version: 5.6.21
-- PHP Version: 5.6.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `penjadwalan`
--

-- --------------------------------------------------------

--
-- Table structure for table `advokat`
--

CREATE TABLE IF NOT EXISTS `advokat` (
`id_advokat` int(11) NOT NULL,
  `nama_advokat` text NOT NULL,
  `nia` text NOT NULL,
  `nomor_tlp` varchar(12) NOT NULL,
  `alamat` text NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `advokat`
--

INSERT INTO `advokat` (`id_advokat`, `nama_advokat`, `nia`, `nomor_tlp`, `alamat`) VALUES
(1, 'Jumanji', '2225122151', '08123456745', 'Oesapa'),
(2, 'Wandi', '2251231511215', '08123456745', 'Kayu Putih'),
(3, 'Karbu', '0212332123', '081237620921', 'Kota Kupang, Jalur 40'),
(4, 'Karbu1', '21265132', '081237620921', 'Kota Kupang, Jalur 40');

-- --------------------------------------------------------

--
-- Table structure for table `data_admin`
--

CREATE TABLE IF NOT EXISTS `data_admin` (
`id_admin` int(11) NOT NULL,
  `username` text NOT NULL,
  `password` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `data_admin`
--

INSERT INTO `data_admin` (`id_admin`, `username`, `password`) VALUES
(1, 'Wilngen', 12345),
(2, 'admin', 1),
(3, 'Yokep1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE IF NOT EXISTS `jadwal` (
`id_jadwal` int(11) NOT NULL,
  `id_ruangan` int(11) NOT NULL,
  `tanggal_sidang` date NOT NULL,
  `jam` time NOT NULL,
  `klien` text NOT NULL,
  `no_hp` varchar(12) NOT NULL,
  `id_kegiatan` int(11) NOT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id_jadwal`, `id_ruangan`, `tanggal_sidang`, `jam`, `klien`, `no_hp`, `id_kegiatan`, `status`) VALUES
(1, 2, '2023-07-13', '20:50:00', 'Epy', '081237620921', 1, 'Dibatalkan'),
(2, 1, '2023-08-04', '16:25:00', 'Yohan1', '081337664667', 2, 'Disetujui');

-- --------------------------------------------------------

--
-- Table structure for table `kegiatan`
--

CREATE TABLE IF NOT EXISTS `kegiatan` (
`id_kegiatan` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `perkara` text NOT NULL,
  `jenis_perkara` text NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `kegiatan`
--

INSERT INTO `kegiatan` (`id_kegiatan`, `tanggal`, `perkara`, `jenis_perkara`) VALUES
(1, '0000-00-00', 'Pemukulan', 'pemukulan'),
(2, '0000-00-00', 'Pencurian', 'penjambretan'),
(3, '2023-07-20', 'Pancuri', 'pencurian'),
(6, '2023-08-03', 'Penikaman', 'Pembunuhan');

-- --------------------------------------------------------

--
-- Table structure for table `konsultasi`
--

CREATE TABLE IF NOT EXISTS `konsultasi` (
`id_konsultasi` int(11) NOT NULL,
  `nama` text NOT NULL,
  `id_advokat` int(11) NOT NULL,
  `no_hp` varchar(12) NOT NULL,
  `tanggal_konsultasi` date NOT NULL,
  `waktu_konsultasi` time NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `konsultasi`
--

INSERT INTO `konsultasi` (`id_konsultasi`, `nama`, `id_advokat`, `no_hp`, `tanggal_konsultasi`, `waktu_konsultasi`, `status`) VALUES
(9, 'yokepp', 2, '085738899267', '2023-07-11', '13:01:00', 'menunggu'),
(10, 'Domingos Soares Martins', 0, '085738899267', '2023-07-28', '17:14:00', 'menunggu'),
(11, 'Domingos Soares Martins', 0, '081237620921', '2023-07-29', '12:33:00', 'aktif'),
(12, 'Wilgen', 1, '085738899264', '2023-06-28', '18:49:00', 'menunggu'),
(13, 'Domingos Soares Martins', 1, '085738899267', '2023-07-22', '12:58:00', 'Disetujui'),
(14, 'Jan', 1, '081237620921', '2023-07-18', '13:16:00', 'menunggu'),
(15, 'Wilngen2', 4, '081237620921', '2023-07-15', '14:22:00', 'menunggu'),
(16, 'yokep', 2, '081237620921', '2023-07-14', '15:23:00', 'menunggu'),
(17, 'Danson', 2, '081237620921', '2023-07-19', '14:22:00', 'Ditolak');

-- --------------------------------------------------------

--
-- Table structure for table `ruangan`
--

CREATE TABLE IF NOT EXISTS `ruangan` (
`id_ruangan` int(11) NOT NULL,
  `ruangan` text NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

--
-- Dumping data for table `ruangan`
--

INSERT INTO `ruangan` (`id_ruangan`, `ruangan`) VALUES
(1, 'Sidang'),
(2, 'Rumah');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `advokat`
--
ALTER TABLE `advokat`
 ADD PRIMARY KEY (`id_advokat`);

--
-- Indexes for table `data_admin`
--
ALTER TABLE `data_admin`
 ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
 ADD PRIMARY KEY (`id_jadwal`);

--
-- Indexes for table `kegiatan`
--
ALTER TABLE `kegiatan`
 ADD PRIMARY KEY (`id_kegiatan`);

--
-- Indexes for table `konsultasi`
--
ALTER TABLE `konsultasi`
 ADD PRIMARY KEY (`id_konsultasi`);

--
-- Indexes for table `ruangan`
--
ALTER TABLE `ruangan`
 ADD PRIMARY KEY (`id_ruangan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `advokat`
--
ALTER TABLE `advokat`
MODIFY `id_advokat` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `data_admin`
--
ALTER TABLE `data_admin`
MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `kegiatan`
--
ALTER TABLE `kegiatan`
MODIFY `id_kegiatan` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `konsultasi`
--
ALTER TABLE `konsultasi`
MODIFY `id_konsultasi` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `ruangan`
--
ALTER TABLE `ruangan`
MODIFY `id_ruangan` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=3;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
