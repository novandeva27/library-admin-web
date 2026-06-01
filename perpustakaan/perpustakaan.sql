-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 22 Okt 2019 pada 09.54
-- Versi server: 10.3.16-MariaDB
-- Versi PHP: 7.3.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `perpustakaan`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `id_nama` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`id_nama`, `username`, `password`) VALUES
(1, 'admin', '123456'),
(2, 'novan', '123456'),
(3, 'vinaazahra@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Struktur dari tabel `databuku`
--

CREATE TABLE `databuku` (
  `id_databuku` int(11) NOT NULL,
  `judulbuku` varchar(255) NOT NULL,
  `penerbit` varchar(255) NOT NULL,
  `tahunterbit` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `databuku`
--

INSERT INTO `databuku` (`id_databuku`, `judulbuku`, `penerbit`, `tahunterbit`) VALUES
(1, 'Laskar Pelangi : Nidji version', 'Juna bil adhitya', '2009'),
(2, 'Panduan Cara Memasak Nasi Goreng Tanpa Nasi(limited edition)', 'Chef Juna', '2012'),
(3, 'Atlas dunia : Kata kata penjuru dunia', 'Bill Gates', '2019'),
(4, 'Gombalan maut anak SMA (bisa ditulis tapi tak bisa di ucap)', 'Vina Zahra', '2018'),
(5, 'Dilan: Dia Adalah Dilanku tahun 1991', 'Ayah Saya', '2016');

-- --------------------------------------------------------

--
-- Struktur dari tabel `datapeminjaman`
--

CREATE TABLE `datapeminjaman` (
  `id_datapeminjaman` int(11) NOT NULL,
  `id_databuku` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `tanggalmeminjam` date NOT NULL,
  `bataskembalian` date NOT NULL,
  `tanggalkembalian` date NOT NULL,
  `statuspeminjaman` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `datapeminjaman`
--

INSERT INTO `datapeminjaman` (`id_datapeminjaman`, `id_databuku`, `nama`, `tanggalmeminjam`, `bataskembalian`, `tanggalkembalian`, `statuspeminjaman`) VALUES
(40, 4, 'Achmad Septian Nabawi', '2019-08-01', '2019-08-07', '2019-10-22', 'Sudah Dikembalikan'),
(41, 3, 'Vina Zahra', '2019-09-19', '2019-09-25', '2019-10-22', 'Sudah Dikembalikan'),
(43, 1, 'Fadya Nurulia', '2019-10-15', '2019-10-21', '2019-10-22', 'Sudah Dikembalikan'),
(44, 2, 'Ahmad Sulthan Habsyi', '2019-10-01', '2019-10-07', '2019-10-22', 'Sudah Dikembalikan'),
(45, 3, 'Novan Deva Ramad', '2019-10-21', '2019-10-27', '2019-10-22', 'Sudah Dikembalikan'),
(46, 5, 'Abu Janda', '2019-09-29', '2019-10-05', '2019-10-22', 'Sudah Dikembalikan');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_nama`);

--
-- Indeks untuk tabel `databuku`
--
ALTER TABLE `databuku`
  ADD PRIMARY KEY (`id_databuku`);

--
-- Indeks untuk tabel `datapeminjaman`
--
ALTER TABLE `datapeminjaman`
  ADD PRIMARY KEY (`id_datapeminjaman`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admin`
--
ALTER TABLE `admin`
  MODIFY `id_nama` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `databuku`
--
ALTER TABLE `databuku`
  MODIFY `id_databuku` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `datapeminjaman`
--
ALTER TABLE `datapeminjaman`
  MODIFY `id_datapeminjaman` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
