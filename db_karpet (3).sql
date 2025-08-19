-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Feb 2025 pada 16.45
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_karpet`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin`
--

CREATE TABLE `admin` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `admin`
--

INSERT INTO `admin` (`kode`, `nama`, `username`, `password`) VALUES
('PENGGUNA - 25', 'Hanum', 'PGN25', 'hanumpwd'),
('PGN17', 'Nugrohoo', 'nugrohoff', 'pwd_nugroho');

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `kode_barang` varchar(20) NOT NULL,
  `nama_barang` varchar(80) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `harga_beli` float DEFAULT NULL,
  `harga_jual` float DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`kode_barang`, `nama_barang`, `stok`, `harga_beli`, `harga_jual`, `tanggal`, `foto`) VALUES
('12493122', 'Karpet Afrika 310/230', 12, 440000, 600000, '2025-02-18', '67b4a4cc81bfe.jpg'),
('15132558', 'Karpet Almaya 3x4', 20, 700000, 870000, '2025-02-18', '67b49e90063a2.jpg'),
('15869413', 'Karpet Ekstasi 120/160', 26, 190000, 250000, '2025-02-18', '67b4a8027f87f.jpg'),
('19818029', 'Karpet Malaysia 190/260', 35, 355000, 500000, '2025-01-14', '67b49ffd716e7.jpg'),
('19827377', 'Karpet Almaya 310x230', 28, 440000, 600000, '2025-01-14', '678614348c071.jpg'),
('19868970', 'Karpet Turki 160/180', 34, 150000, 200000, '2025-01-14', '67b496cfd110b.jpg'),
('22734219', 'Karpet Moderno 310x230', 19, 440000, 550000, '2025-02-18', '67b5ad800f659.jpg'),
('24176002', 'Karpet Ekstasi 170/230', 28, 400000, 500000, '2025-02-18', '67b4a6a8701d6.jpg'),
('29925497', 'Karpet Malaysia 120/180', 10, 130000, 250000, '2025-02-18', '67b49c550982f.jpg'),
('31561317', 'Karpet Concord 250x330', 4, 950000, 1250000, '2025-02-18', '67b4917b10068.jpg'),
('33156256', 'Karpet Afrika 260/330', 7, 540000, 700000, '2025-02-18', '67b4a496c569e.jpg'),
('33443011', 'Karpet Ekstasi 250x330', 7, 950000, 1200000, '2025-02-18', '67b4925ea21fb.jpg'),
('38519784', 'Karpet Afrika 3x4', 7, 700000, 870000, '2025-02-18', '67b4a4e63557b.jpg'),
('42560409', 'Karpet Concord 170/230', 10, 400000, 500000, '2025-02-18', '67b4a936076a5.jpg'),
('45382283', 'Karpet Ekstasi 3x4', 8, 1250000, 1800000, '2025-02-18', '67b4a754b84cc.jpg'),
('51463211', 'Karpet Concord 120/160', 15, 190000, 250000, '2025-02-18', '67b4a954a414b.jpg'),
('53994794', 'Karpet Afrika 160/210', 20, 190000, 250000, '2025-02-18', '67b49465d1c54.jpg'),
('55005379', 'Karpet Dubai 160/200', 20, 250000, 350000, '2025-01-14', '678614ec9379c.jpg'),
('58484101', 'Karpet Dubai 200/300', 12, 325000, 500000, '2025-02-18', '67b4a361750ee.jpg'),
('60899575', 'Karpet Moderno 3x4', 8, 700000, 870000, '2025-02-18', '67b4a16c7ac86.jpg'),
('70214925', 'Karpet Dubai 120/180', 15, 175000, 250000, '2025-02-18', '67b4a2c167904.jpg'),
('71145875', 'Karpet Almaya 260/330', 6, 540000, 750000, '2025-02-18', '67b49f1a314b3.jpg'),
('76964634', 'Karpet Turki 120/180', 9, 100000, 150000, '2025-01-14', '67b496c509471.jpg'),
('83456856', 'Karpet Turki 200x300', 22, 200000, 300000, '2025-02-18', '67b4978f45a02.jpg'),
('84346493', 'Karpet Malaysia 200/300', 25, 415000, 600000, '2025-02-18', '67b49ce4a6506.jpg'),
('85582171', 'Karpet Concord 3x4', 9, 1250000, 1800000, '2025-02-18', '67b4a9143b283.jpg'),
('85892591', 'Karpet Moderno 160/210', 14, 190000, 250000, '2025-02-18', '67b4a1261caec.jpg'),
('88743029', 'Karpet Turki 180/260', 21, 230000, 320000, '2025-02-18', '67b49af35e82b.jpg'),
('96079369', 'Karpet Almaya 160x210', 26, 190000, 250000, '2025-02-18', '67b49df1004e5.jpg'),
('98258131', 'Karpet Moderno 260/330', 9, 540000, 750000, '2025-02-18', '67b4a14771d47.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `customer`
--

CREATE TABLE `customer` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(80) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `customer`
--

INSERT INTO `customer` (`kode`, `nama`, `email`, `telepon`, `alamat`) VALUES
('CST237', 'Toko Magoya', '-', '083165332512', 'Jl. Jend. Sudirman No 12, Dumai, Riau'),
('CST254', 'Ahmed Karpet', 'rudibany2@gmail.com', '081264340387', 'Jl Azki Aris No. 05, Kambesko, Kec. Rengat, Kab. Indragiri Hulu, Riau'),
('CST290', 'Toko Rahmat', 'ilahirhmt32@gmail.com', '083872567155', 'Jl. Moh. Yatim No.04, Kp. Dalam, Kec. Senapelan, Kota Pekanbaru, Riau'),
('CST310', 'Nayyara Karpet', '-', '085657989610', 'Jl. Sembilang No.107, Limbungan, Kec. Rumbai Pesisir, Kota Pekanbaru, Riau'),
('CST458', 'Toko SB Karpet', '-', '082284676996', 'Jl Imam Bonjol, Sukaramai, Pasar Pusat, Kota Pekanbaru, Riau'),
('CST499', 'Toko Indomal', 'dinarmasyi89@gmail.com', '085215078161', 'Jl. Saleh Abbas No.33, Kp.Dalam, Kota Pekanbaru, Riau'),
('CST512', 'Prima Karpet', '-', '083845973846', 'Jl Lintas Sumatra No. 72, Pasar Baru, Kec. Pangkalan Kerinci, Kab. Pelalawan, Riau'),
('CST791', 'Ad Daar Karpet', '-', '081266987054', 'Jl Datuk Tabano, Bangkinang, Kec. Bangkinang, Kab. Kampar, Riau'),
('CST806', 'Mutiara 51 Karpet', 'megahanafi1787@gmail.com', '082156438270', 'Jl Maharaja Indra, Pangkalan Kerinci Kota, Kec. Pangkalam Kerinci, Kab. Pelalawan, Riau'),
('CST808', 'Karpet Savanah', 'hamdigumal@gmail.com', '081266286008', 'Jl. Jend Sudirman, Balik Alam, Kec. Mandau, Kab. Bengkalis, Riau'),
('CST890', 'Toko Karpet Cyla', '-', '089620400234', 'Jl SEI Kampar No. 4, Tanah Merah, Kec Siak Hulu, Kabupaten Kampar, Riau'),
('CST912', 'D\'lima Karpet', '-', '081374673245', 'Jl Hayam Wuruk, Buluh Kasap, Kec. Dumai Tim, Kota Dumai, Riau'),
('CST922', 'Mahkota Karpet', 'iwanmusi03@gmail.com', '085272341028', 'Jl Abdul Manaf, Tembilahan Kota, Kec. Tembilahan, Kab. Indragiri Hilir, Riau');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_keluar`
--

CREATE TABLE `detail_keluar` (
  `no_keluar` varchar(25) DEFAULT NULL,
  `nama_barang` varchar(80) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `sub_total` float DEFAULT NULL,
  `harga_jual` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_keluar`
--

INSERT INTO `detail_keluar` (`no_keluar`, `nama_barang`, `jumlah`, `sub_total`, `harga_jual`) VALUES
('TR1740116530', 'Karpet Turki 200x300', 8, 2400000, 300000),
('TR1740116530', 'Karpet Turki 120/180', 10, 1500000, 150000),
('TR1740116530', 'Karpet Turki 160/180', 6, 1200000, 200000),
('TR1740116530', 'Karpet Dubai 200/300', 6, 3000000, 500000),
('TR1740116530', 'Karpet Malaysia 190/260', 6, 3000000, 500000),
('TR1740116790', 'Karpet Turki 120/180', 7, 1050000, 150000),
('TR1740116790', 'Karpet Malaysia 120/180', 6, 1500000, 250000),
('TR1740116790', 'Karpet Dubai 160/200', 6, 2100000, 350000),
('TR1740116790', 'Karpet Malaysia 190/260', 6, 3000000, 500000),
('TR1740116790', 'Karpet Turki 200x300', 7, 2100000, 300000),
('TR1740116790', 'Karpet Dubai 200/300', 6, 3000000, 500000),
('TR1740117033', 'Karpet Ekstasi 120/160', 10, 2500000, 250000),
('TR1740117033', 'Karpet Moderno 160/210', 8, 2000000, 250000),
('TR1740117033', 'Karpet Almaya 160x210', 8, 2000000, 250000),
('TR1740117033', 'Karpet Ekstasi 250x330', 7, 8400000, 1200000),
('TR1740117033', 'Karpet Afrika 310/230', 7, 4200000, 600000),
('TR1740117033', 'Karpet Moderno 260/330', 7, 5250000, 750000),
('TR1740117502', 'Karpet Concord 3x4', 8, 14400000, 1800000),
('TR1740117502', 'Karpet Ekstasi 120/160', 8, 2000000, 250000),
('TR1740117502', 'Karpet Moderno 260/330', 8, 6000000, 750000),
('TR1740117502', 'Karpet Afrika 310/230', 8, 4800000, 600000),
('TR1740117831', 'Karpet Almaya 3x4', 10, 8700000, 870000),
('TR1740117831', 'Karpet Almaya 310x230', 8, 4800000, 600000),
('TR1740117831', 'Karpet Moderno 3x4', 10, 8700000, 870000),
('TR1740117831', 'Karpet Moderno 260/330', 8, 6000000, 750000),
('TR1740118084', 'Karpet Malaysia 120/180', 10, 2500000, 250000),
('TR1740118084', 'Karpet Turki 160/180', 10, 2000000, 200000),
('TR1740118084', 'Karpet Dubai 160/200', 10, 3500000, 350000),
('TR1740118084', 'Karpet Dubai 120/180', 12, 3000000, 250000),
('TR1740118781', 'Karpet Concor 250x330', 7, 8750000, 1250000),
('TR1740118781', 'Karpet Concord 3x4', 8, 14400000, 1800000),
('TR1740118781', 'Karpet Ekstasi 3x4', 5, 9000000, 1800000),
('TR1740121893', 'Karpet Almaya 3x4', 8, 6960000, 870000),
('TR1740121893', 'Karpet Almaya 260/330', 10, 7500000, 750000),
('TR1740121893', 'Karpet Moderno 3x4', 10, 8700000, 870000),
('TR1740121893', 'Karpet Moderno 260/330', 10, 7500000, 750000),
('TR1740121893', 'Karpet Afrika 310/230', 8, 4800000, 600000),
('TR1740121893', 'Karpet Afrika 260/330', 8, 5600000, 700000),
('TR1740121893', 'Karpet Ekstasi 250x330', 8, 9600000, 1200000),
('TR1740121893', 'Karpet Concor 250x330', 8, 10000000, 1250000),
('TR1740122241', 'Karpet Moderno 310x230', 8, 4400000, 550000),
('TR1740122241', 'Karpet Moderno 160/210', 10, 2500000, 250000),
('TR1740122241', 'Karpet Moderno 260/330', 8, 6000000, 750000),
('TR1740122241', 'Karpet Afrika 310/230', 8, 4800000, 600000),
('TR1740122241', 'Karpet Afrika 3x4', 6, 5220000, 870000),
('TR1740122241', 'Karpet Afrika 260/330', 8, 5600000, 700000),
('TR1740122241', 'Karpet Concor 250x330', 6, 7500000, 1250000),
('TR1740122241', 'Karpet Concord 170/230', 8, 4000000, 500000),
('TR1740122534', 'Karpet Dubai 160/200', 10, 3500000, 350000),
('TR1740122534', 'Karpet Dubai 200/300', 10, 5000000, 500000),
('TR1740122534', 'Karpet Dubai 120/180', 10, 2500000, 250000),
('TR1740122534', 'Karpet Turki 200x300', 10, 3000000, 300000),
('TR1740122534', 'Karpet Turki 180/260', 10, 3200000, 320000),
('TR1740122534', 'Karpet Malaysia 190/260', 10, 5000000, 500000),
('TR1740122534', 'Karpet Ekstasi 250x330', 8, 9600000, 1200000),
('TR1740122814', 'Karpet Malaysia 200/300', 10, 6000000, 600000),
('TR1740122814', 'Karpet Malaysia 120/180', 15, 3750000, 250000),
('TR1740122814', 'Karpet Dubai 200/300', 10, 5000000, 500000),
('TR1740122814', 'Karpet Dubai 120/180', 15, 3750000, 250000),
('TR1740122814', 'Karpet Turki 180/260', 8, 2560000, 320000),
('TR1740122814', 'Karpet Turki 120/180', 10, 1500000, 150000),
('TR1740123696', 'Karpet Almaya 260/330', 8, 6000000, 750000),
('TR1740123696', 'Karpet Almaya 160x210', 8, 2000000, 250000),
('TR1740123696', 'Karpet Moderno 160/210', 10, 2500000, 250000),
('TR1740123696', 'Karpet Moderno 260/330', 8, 6000000, 750000),
('TR1740123696', 'Karpet Moderno 3x4', 7, 6090000, 870000),
('TR1740124039', 'Karpet Afrika 3x4', 8, 6960000, 870000),
('TR1740124039', 'Karpet Afrika 160/210', 8, 2000000, 250000),
('TR1740124039', 'Karpet Almaya 260/330', 8, 6000000, 750000),
('TR1740124039', 'Karpet Almaya 310x230', 8, 4800000, 600000),
('TR1740124039', 'Karpet Concord 170/230', 5, 2500000, 500000),
('TR1740124039', 'Karpet Concord 120/160', 8, 2000000, 250000),
('TR1740149313', 'Karpet Almaya 3x4', 10, 8700000, 870000),
('TR1740149313', 'Karpet Almaya 310x230', 8, 4800000, 600000),
('TR1740149313', 'Karpet Moderno 3x4', 8, 6960000, 870000),
('TR1740149313', 'Karpet Moderno 160/210', 8, 2000000, 250000),
('TR1740149313', 'Karpet Ekstasi 120/160', 8, 2000000, 250000),
('TR1740149440', 'Karpet Almaya 3x4', 5, 4350000, 870000),
('TR1740149440', 'Karpet Almaya 160x210', 8, 2000000, 250000),
('TR1740149440', 'Karpet Afrika 310/230', 8, 4800000, 600000),
('TR1740149440', 'Karpet Moderno 3x4', 5, 4350000, 870000),
('TR1740149440', 'Karpet Concord 3x4', 5, 9000000, 1800000),
('TR1740149562', 'Karpet Concord 250x330', 5, 6250000, 1250000),
('TR1740149562', 'Karpet Almaya 310x230', 7, 4200000, 600000),
('TR1740149562', 'Karpet Turki 160/180', 8, 1600000, 200000),
('TR1740149562', 'Karpet Dubai 160/200', 8, 2800000, 350000),
('TR1740149562', 'Karpet Moderno 3x4', 5, 4350000, 870000),
('TR1740150386', 'Karpet Malaysia 120/180', 10, 2500000, 250000),
('TR1740150386', 'Karpet Malaysia 200/300', 8, 4800000, 600000),
('TR1740150386', 'Karpet Dubai 160/200', 10, 3500000, 350000),
('TR1740150386', 'Karpet Dubai 120/180', 8, 2000000, 250000),
('TR1740150386', 'Karpet Dubai 200/300', 10, 5000000, 500000),
('TR1740150386', 'Karpet Turki 160/180', 8, 1600000, 200000),
('TR1740150386', 'Karpet Turki 120/180', 10, 1500000, 150000),
('TR1740150386', 'Karpet Turki 200x300', 10, 3000000, 300000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_terima`
--

CREATE TABLE `detail_terima` (
  `no_terima` varchar(25) NOT NULL,
  `nama_barang` varchar(80) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `harga_beli` float DEFAULT NULL,
  `sub_total` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_terima`
--

INSERT INTO `detail_terima` (`no_terima`, `nama_barang`, `jumlah`, `harga_beli`, `sub_total`) VALUES
('TR1740120611', 'Karpet Turki 200x300', 35, 200000, 7000000),
('TR1740120611', 'Karpet Turki 180/260', 30, 230000, 6900000),
('TR1740120611', 'Karpet Turki 120/180', 20, 100000, 2000000),
('TR1740120611', 'Karpet Turki 160/180', 35, 150000, 5250000),
('TR1740120611', 'Karpet Dubai 200/300', 35, 325000, 11375000),
('TR1740120611', 'Karpet Dubai 160/200', 35, 250000, 8750000),
('TR1740120611', 'Karpet Dubai 120/180', 35, 175000, 6125000),
('TR1740120611', 'Karpet Malaysia 200/300', 35, 415000, 14525000),
('TR1740120611', 'Karpet Malaysia 190/260', 40, 355000, 14200000),
('TR1740120611', 'Karpet Malaysia 120/180', 30, 130000, 3900000),
('TR1740121042', 'Karpet Moderno 3x4', 20, 700000, 14000000),
('TR1740121042', 'Karpet Moderno 260/330', 30, 540000, 16200000),
('TR1740121042', 'Karpet Almaya 3x4', 25, 700000, 17500000),
('TR1740121042', 'Karpet Almaya 310x230', 25, 440000, 11000000),
('TR1740121042', 'Karpet Afrika 3x4', 20, 700000, 14000000),
('TR1740121042', 'Karpet Afrika 260/330', 20, 540000, 10800000),
('TR1740121042', 'Karpet Ekstasi 120/160', 20, 190000, 3800000),
('TR1740121042', 'Karpet Concord 120/160', 20, 190000, 3800000),
('TR1740121042', 'Karpet Moderno 160/210', 20, 190000, 3800000),
('TR1740121042', 'Karpet Almaya 160x210', 20, 190000, 3800000),
('TR1740121387', 'Karpet Afrika 310/230', 25, 440000, 11000000),
('TR1740121387', 'Karpet Afrika 160/210', 25, 190000, 4750000),
('TR1740121387', 'Karpet Almaya 260/330', 25, 540000, 13500000),
('TR1740121387', 'Karpet Concord 170/230', 20, 400000, 8000000),
('TR1740121387', 'Karpet Ekstasi 170/230', 25, 400000, 10000000),
('TR1740121387', 'Karpet Ekstasi 250x330', 20, 950000, 19000000),
('TR1740121387', 'Karpet Moderno 310x230', 25, 440000, 11000000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerimaan`
--

CREATE TABLE `penerimaan` (
  `no_terima` varchar(25) NOT NULL,
  `tgl_terima` date DEFAULT NULL,
  `nama_supplier` varchar(80) DEFAULT NULL,
  `nama_petugas` varchar(80) DEFAULT NULL,
  `total` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penerimaan`
--

INSERT INTO `penerimaan` (`no_terima`, `tgl_terima`, `nama_supplier`, `nama_petugas`, `total`) VALUES
('TR1740120611', '2024-12-02', 'Gizem Carpet', 'Hanum', NULL),
('TR1740121042', '2024-12-15', 'PT. Herculon Carpet', 'Hanum', NULL),
('TR1740121387', '2024-12-27', 'PT. Herculon Carpet', 'Hanum', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `no_keluar` varchar(25) NOT NULL,
  `tgl_keluar` date DEFAULT NULL,
  `nama_customer` varchar(80) DEFAULT NULL,
  `nama_petugas` varchar(80) DEFAULT NULL,
  `total` float DEFAULT NULL,
  `nama_sopir` varchar(25) DEFAULT NULL,
  `no_plat` varchar(20) DEFAULT NULL,
  `no_hp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengeluaran`
--

INSERT INTO `pengeluaran` (`no_keluar`, `tgl_keluar`, `nama_customer`, `nama_petugas`, `total`, `nama_sopir`, `no_plat`, `no_hp`) VALUES
('TR1740116530', '2024-12-03', 'D\'lima Karpet', 'Hanum', NULL, 'Ari', 'BM 3741 GC ', '085208944417'),
('TR1740116790', '2024-12-05', 'Toko SB Karpet', 'Hanum', NULL, 'Imaik', 'BM 2512 LM', '081365902782'),
('TR1740117033', '2024-12-05', 'Toko Indomal', 'Hanum', NULL, 'Ari', 'BM 3741 GC ', '085208944417'),
('TR1740117502', '2024-12-15', 'Ad Daar Karpet', 'Hanum', NULL, 'Tomi', 'BM 5737 LC', '085272341028'),
('TR1740117831', '2024-12-11', 'Mahkota Karpet', 'Hanum', NULL, 'Tomi', 'BM 5737 LC', '085272341028'),
('TR1740118084', '2024-12-12', 'Ahmed Karpet', 'Hanum', NULL, 'Junet', 'BM 1372 XK ', '081277260017'),
('TR1740118781', '2024-12-17', 'Prima Karpet', 'Hanum', NULL, 'Ari', 'BM 3741 GC ', '085208944417'),
('TR1740121893', '2024-12-24', 'Toko Karpet Cyla', 'Hanum', NULL, 'Junet', 'BM 1372 XK  ', '081277260017'),
('TR1740122241', '2024-12-24', 'Toko Rahmat', 'Hanum', NULL, 'Imaik', 'BM 2512 LM', '081365902782'),
('TR1740122534', '2024-12-27', 'Nayyara Karpet', 'Hanum', NULL, 'Ari', 'BM 3741 GC  ', '085208944417'),
('TR1740122814', '2024-01-20', 'Ad Daar Karpet', 'Hanum', NULL, 'Tomi', 'BM 5737 LC', '085272341028'),
('TR1740123696', '2025-01-03', 'Toko SB Karpet', 'Hanum', NULL, 'Ari', 'BM 3741 GC  ', '085208944417'),
('TR1740124039', '2025-01-07', 'Toko Indomal', 'Hanum', NULL, 'Ari', 'BM 3741 GC  ', '085208944417'),
('TR1740149313', '2025-01-10', 'Mutiara 51 Karpet', 'Hanum', NULL, 'Imaik', 'BM 2512 LM', '085272341028'),
('TR1740149440', '2025-01-11', 'Karpet Savanah', 'Hanum', NULL, 'Tomi', 'BM 5737 LC', '085272341028'),
('TR1740149562', '2025-01-15', 'Toko Magoya', 'Hanum', NULL, 'Imaik', 'BM 2512 LM', '085272341028'),
('TR1740150386', '2025-01-17', 'D\'lima Karpet', 'Hanum', NULL, 'Imaik', 'BM 2512 LM', '085272341028');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pimpinan`
--

CREATE TABLE `pimpinan` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `username` varchar(20) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pimpinan`
--

INSERT INTO `pimpinan` (`kode`, `nama`, `username`, `password`) VALUES
('PIMPINAN - 15', 'Pimpinan', 'PIM15', 'pimpinanpwd');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `kode` varchar(20) NOT NULL,
  `nama` varchar(80) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`kode`, `nama`, `email`, `telepon`, `alamat`) VALUES
('SPL217', 'PT Carpetland Sakti', 'carpetlandsakti.pt@gmail.com', '082341325610', 'Jl. Pasar Besar No.73 65118 Malang Jawa'),
('SPL583', 'Gizem Carpet', 'gizem.carpet@hotmail.com', '02159719080', 'Jl. Industri Raya I No.08 Blok D, RT.001/RW.004, Pasir Jaya, Kec. Jatiuwung Kota Tangerang, Banten 15135'),
('SPL604', 'PT. Herculon Carpet', '-', '0248662482', 'Jl. Raya Smrg Kendal Km 11,5, Semarang, Jawa Tengah'),
('SPL926', 'Ostrich Carpet', 'ostrichcarpet@gmail.com', '082216681955', 'Jl. Mekar Raya No.kav. 37, Mekar Mulya, Kec. Panyileukan Kota Bandung Jawa Barat');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`kode`);

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`kode_barang`);

--
-- Indeks untuk tabel `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`kode`);

--
-- Indeks untuk tabel `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD PRIMARY KEY (`no_terima`) USING BTREE;

--
-- Indeks untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`no_keluar`) USING BTREE;

--
-- Indeks untuk tabel `pimpinan`
--
ALTER TABLE `pimpinan`
  ADD PRIMARY KEY (`kode`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`kode`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
