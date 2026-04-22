-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 15 Des 2025 pada 10.11
-- Versi server: 10.4.24-MariaDB
-- Versi PHP: 7.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `depotair`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `alamat`, `telepon`, `email`, `created_at`) VALUES
(1, 'fadil', 'wqqdqd', '08753278245342', 'fadil@gmail.com', '2025-12-13 10:19:00'),
(2, 'joooo', 'jukikikikikikiki', '11213131141', NULL, '2025-12-15 03:44:02'),
(3, 'rosdiana', 'letsu', '087676767676', 'rsdn@gmail.com', '2025-12-15 03:51:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pesanan`
--

CREATE TABLE `pesanan` (
  `id` int(11) NOT NULL,
  `id_pelanggan` int(11) NOT NULL,
  `id_produk` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `total_harga` decimal(10,2) NOT NULL,
  `status` enum('baru','diproses','selesai','dibatalkan') DEFAULT 'baru',
  `prioritas` tinyint(1) DEFAULT 0,
  `alamat_pengiriman` text NOT NULL,
  `metode_pembayaran` enum('tunai','transfer','ewallet') DEFAULT 'tunai',
  `catatan` text DEFAULT NULL,
  `tanggal_pesan` datetime DEFAULT current_timestamp(),
  `tanggal_selesai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `pesanan`
--

INSERT INTO `pesanan` (`id`, `id_pelanggan`, `id_produk`, `jumlah`, `total_harga`, `status`, `prioritas`, `alamat_pengiriman`, `metode_pembayaran`, `catatan`, `tanggal_pesan`, `tanggal_selesai`) VALUES
(1, 1, 1, 1, '15000.00', 'selesai', 0, 'wqqdqd', 'tunai', 'qdwqdqd', '2025-12-13 17:19:00', '2025-12-13 17:35:02'),
(2, 1, 1, 2, '30000.00', 'dibatalkan', 0, 'adadadadw', 'tunai', 'adadadAQD', '2025-12-13 17:37:44', NULL),
(3, 1, 1, 4, '60000.00', 'dibatalkan', 0, 'sfsfsfs', 'tunai', '', '2025-12-13 17:43:34', NULL),
(4, 1, 1, 1, '15000.00', 'dibatalkan', 0, 'adad', 'tunai', 'adawd', '2025-12-13 17:51:59', NULL),
(5, 1, 1, 13, '195000.00', 'diproses', 0, 'jl.sm', 'tunai', '', '2025-12-15 08:33:30', NULL),
(6, 2, 1, 1, '15000.00', 'baru', 1, 'jukikikikikikiki', 'tunai', 'mau yang pedes bang', '2025-12-15 10:44:02', NULL),
(7, 2, 1, 10, '150000.00', 'diproses', 0, 'jukikikiki', 'tunai', 'mau yang pedes bang', '2025-12-15 10:46:30', NULL),
(8, 3, 1, 3, '45000.00', 'baru', 0, 'letsu', 'tunai', '', '2025-12-15 10:51:09', NULL),
(9, 1, 1, 12, '180000.00', 'diproses', 0, 'hviujkl,p', 'tunai', 'kij0ko', '2025-12-15 15:32:51', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `harga`, `satuan`, `deskripsi`, `created_at`) VALUES
(1, 'Air Galon 19L', '15000.00', 'galon', 'Air minum isi ulang galon 19 liter', '2025-12-10 13:10:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `riwayat_pengisian`
--

CREATE TABLE `riwayat_pengisian` (
  `id` int(11) NOT NULL,
  `tanggal` datetime DEFAULT current_timestamp(),
  `jenis` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `sumber` varchar(100) NOT NULL,
  `petugas` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `riwayat_pengisian`
--

INSERT INTO `riwayat_pengisian` (`id`, `tanggal`, `jenis`, `jumlah`, `satuan`, `sumber`, `petugas`) VALUES
(1, '2025-12-11 11:30:40', 'Air Galon Terisi', 12, 'galon', 'Manual', 'Admin'),
(2, '2025-12-11 11:31:33', 'Air Galon Terisi', 12, 'galon', 'Manual', 'Admin'),
(3, '2025-12-11 11:43:43', 'Air Galon Terisi', 11, 'galon', 'Manual', 'Admin'),
(4, '2025-12-15 08:35:19', 'Air Galon Terisi', 12, 'galon', 'Manual', 'Admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok`
--

CREATE TABLE `stok` (
  `id` int(11) NOT NULL,
  `jenis_stok` varchar(50) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `minimum_stok` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `stok`
--

INSERT INTO `stok` (`id`, `jenis_stok`, `jumlah`, `satuan`, `minimum_stok`, `updated_at`) VALUES
(1, 'Air Galon Terisi', 84, 'galon', 20, '2025-12-15 01:35:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `telepon` varchar(15) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `role` enum('admin','operator','pelanggan') DEFAULT 'pelanggan',
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `email`, `telepon`, `alamat`, `role`, `status`, `last_login`, `created_at`) VALUES
(5, 'rio', '$2y$10$eqHqrZ8qhBJhvXnwJxLH5ehh8jT0F8aR8qrMkR4dJ3PkJ3vMkR4dJ', 'Rio Setiawan', 'rio@gmail.com', '087532782119', NULL, 'pelanggan', 'active', NULL, '2025-12-13 04:39:38'),
(7, 'fadil', '$2y$10$VRXDfHHbNSJZJVGjGlh8buybg5ANPe8xWKURt4g1eJ/wVvevxRUE2', 'fadil', 'fadil@gmail.com', '08753278245342', '', 'pelanggan', 'active', '2025-12-15 15:59:14', '2025-12-13 07:37:07'),
(8, 'joe', '$2y$10$dmQQB.pLxKPtGGV9rJr1y.gFsV74D9BncGRqICJWc.4Aoa5uwb3zG', 'joenada pratama', 'joenadapratama14@gmail.com', '08753278245342', '', 'admin', 'active', '2025-12-15 15:58:44', '2025-12-13 07:43:31'),
(10, 'aman', '$2y$10$6TFifXgFsjf1r7zRAusZO.Jczli6pxj3AzJEC5jgaek2Cu.bMkz0G', 'nama', 'gnadap@gmail.com', '11213131141', 'jukikikiki', 'pelanggan', 'active', '2025-12-15 10:45:36', '2025-12-15 03:45:16'),
(11, 'rsdn', '$2y$10$u.ceo/U7EQxQ1XbYUIhv7edIc0.lsRSH0WZcf6SdC7rpwdfuXxUzW', 'rosdiana', 'rsdn@gmail.com', '087676767676', 'letsu', 'pelanggan', 'active', '2025-12-15 10:50:46', '2025-12-15 03:50:34');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `riwayat_pengisian`
--
ALTER TABLE `riwayat_pengisian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `stok`
--
ALTER TABLE `stok`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `riwayat_pengisian`
--
ALTER TABLE `riwayat_pengisian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `stok`
--
ALTER TABLE `stok`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`),
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
