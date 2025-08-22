-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 20 Mar 2025 pada 05.54
-- Versi server: 10.4.25-MariaDB
-- Versi PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `buku_tamu_dprd`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `agenda`
--

CREATE TABLE `agenda` (
  `id` int(11) NOT NULL,
  `deskripsi` text NOT NULL,
  `date_from` datetime DEFAULT NULL,
  `date_to` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `agenda`
--

INSERT INTO `agenda` (`id`, `deskripsi`, `date_from`, `date_to`, `created_at`) VALUES
(1, 'Agenda minggu 1 bulan februari', '2025-02-24 16:30:00', '2025-02-28 15:00:00', '2025-02-24 14:00:12'),
(2, 'Agenda awal maret, yo puasa', '2025-03-03 00:00:00', '2025-03-07 00:00:00', '2025-02-24 14:27:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kunjungan`
--

CREATE TABLE `data_kunjungan` (
  `id` int(11) NOT NULL,
  `id_tamu` int(11) NOT NULL,
  `id_kesan` int(11) NOT NULL,
  `jabatan` varchar(20) NOT NULL,
  `jml_tamu` int(3) NOT NULL,
  `tgl_kunjungan` date NOT NULL,
  `jam` time NOT NULL,
  `tujuan` varchar(30) NOT NULL,
  `topik` varchar(50) NOT NULL,
  `surat_file` varchar(50) DEFAULT NULL,
  `status` enum('pending','approved','rejected','done') DEFAULT 'pending',
  `tanggapan` text NOT NULL DEFAULT 'Belum ditanggapi',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `data_kunjungan`
--

INSERT INTO `data_kunjungan` (`id`, `id_tamu`, `id_kesan`, `jabatan`, `jml_tamu`, `tgl_kunjungan`, `jam`, `tujuan`, `topik`, `surat_file`, `status`, `tanggapan`, `created_at`) VALUES
(3, 3, 0, 'Owner CRAFTIE hehe', 2, '2025-03-03', '11:12:21', 'kunker', '', '1741014447_Surat_Keterangan_Domisili_Lembaga.pdf', 'done', 'Silakan konfirmasi setelah kunjungan selesai', '2025-03-03 15:07:27'),
(4, 4, 0, 'owner graphic que', 4, '2025-03-05', '11:12:21', 'mainn saja', '', '1741143956_Profil_LPQ.pdf', 'approved', 'Silakan konfirmasi setelah kunjungan selesai', '2025-03-05 03:05:56'),
(5, 5, 0, 'meneger', 15, '2025-03-10', '11:12:21', 'Kunker', '', '1741154645_Piagam_LPQ__terbaru.pdf', 'done', 'diterima', '2025-03-05 06:04:05'),
(6, 6, 0, 'gjhkjk', 6, '2025-03-13', '11:12:21', 'Kunker', '', '1741154953_FC_Ijazah_Kepala_dan_Tenaga_Pengajar_.p', 'done', 'trima', '2025-03-05 06:09:13'),
(7, 3, 0, 'Owner CRAFTIE hehe', 8, '2025-03-06', '11:12:21', 'mainn saja', '', '1741232051_1601-Article_Text-10254-6-10-20230207.p', 'done', 'okeee', '2025-03-06 03:34:11'),
(8, 3, 0, 'Owner CRAFTIE hehe', 5, '2025-03-06', '11:12:21', 'rapat komisi', '', '1741232135_2583-Article_Text-9615-1-10-20220823.pd', 'done', 'Belum ditanggapi', '2025-03-06 03:35:35'),
(9, 3, 0, 'Owner CRAFTIE hehe', 5, '2025-03-06', '11:12:21', 'rapat komisi', '', '1741232176_2583-Article_Text-9615-1-10-20220823.pd', 'pending', 'Belum ditanggapi', '2025-03-06 03:36:16'),
(10, 3, 0, 'Owner CRAFTIE hehe', 3, '2025-03-13', '11:12:21', 'rapat', '', '1741232358_Piagam_Penyelenggaraan__Profil_LPQ.pdf', 'done', 'silakan dtang sesuai jadwal kunjungan', '2025-03-06 03:39:18'),
(11, 3, 0, 'Mahasiswa', 3, '2025-03-10', '11:12:21', 'Kunker', '', '1741313754_1601-Article_Text-10254-6-10-20230207.p', 'done', 'Diterima', '2025-03-07 02:15:54'),
(12, 4, 0, 'Mahasiswa', 9, '2025-03-14', '11:12:21', 'Kunker', '', '1741359960_2024_Termin_3_Usulan_Penerima_Bantuan_I', 'approved', 'okey', '2025-03-07 15:06:00'),
(13, 3, 0, 'Mahasiswa', 7, '2025-03-12', '11:12:21', 'Kunker', '', '1741764376_SK_Izin_Operasional_Profil_LPQ.pdf', 'done', 'oke', '2025-03-12 07:26:16'),
(14, 3, 0, 'Mahasiswa', 6, '2025-03-29', '00:00:00', 'Ruang Rapat', 'Rapat Internal', '1742445820_Dashboard.pdf', 'pending', 'Belum ditanggapi', '2025-03-20 04:43:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kegiatan`
--

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(50) DEFAULT NULL,
  `tgl_kegiatan` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kegiatan`
--

INSERT INTO `kegiatan` (`id`, `judul`, `deskripsi`, `foto`, `tgl_kegiatan`, `created_at`) VALUES
(1, 'kegiatan 1', 'contoh kegiatan 1 edit new', 'WhatsApp_Image_2025-02-18_at_18_01_492.jpeg', '2025-02-23', '2025-02-23 13:30:48'),
(2, 'kegiatan 2', 'contoh kegiatan 2', 'WhatsApp_Image_2025-02-18_at_18_05_35.jpeg', '2025-02-23', '2025-02-23 13:32:04'),
(3, 'kegiatan 3', 'contoh kegitaan 3', '1.png', '2025-02-23', '2025-02-23 14:26:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kesan`
--

CREATE TABLE `kesan` (
  `id_kesan` int(11) NOT NULL,
  `kesan` varchar(50) NOT NULL,
  `pesan` varchar(50) NOT NULL,
  `hasil` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kesan`
--

INSERT INTO `kesan` (`id_kesan`, `kesan`, `pesan`, `hasil`) VALUES
(2, 'baik', 'tingkatkan pelayananya', '1741666356_1601-Article_Text-10254-6-10-20230207.pdf'),
(3, 'baik', 'baik bgtt', '1742442225_FC_Ijazah_Kepala_dan_Tenaga_Pengajar_(1).pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `alamat` text NOT NULL,
  `no_telp` varchar(20) NOT NULL,
  `email` varchar(30) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`alamat`, `no_telp`, `email`, `created_at`) VALUES
('Jl. Pemuda No.4, Tegalsari, Kec. Tegal Bar., Kota Tegal, Jawa Tengah', '(0283) 321505', 'dprd@tegalkota.go.id', '2025-02-24 14:41:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `profile`
--

CREATE TABLE `profile` (
  `id` int(11) NOT NULL,
  `about_us` text NOT NULL,
  `visi` text NOT NULL,
  `misi` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `profile`
--

INSERT INTO `profile` (`id`, `about_us`, `visi`, `misi`, `created_at`) VALUES
(1, 'Ini adalah portal resmi dari Sekretariat DPRD Kota Tegal, diharap dengan adanya website ini, kami bisa memberikan informasi mengenai kegiatan yang adan di Sekretariat DPRD Kota Tegal dan juga kegiatan yang dilaksanakan oleh Anggota DPRD Kota Tegal', '\" Terwujudnya Pemerintahan yang Berdedikasi Menuju Kota Tegal yang Bersih, Demokratis, Disiplin dan Inovatif \"', '1.	Mewujudkan Pemerintahan yang Bersih, Profesional, Akuntabel, Berwibawah \r\n 	dan Inovatif, Berbasis Teknologi Informasi /n\r\n2.	Menciptakan atmosfir kehidupan Kota Tegal yang lebih agamis, aman, kreatif, berbudaya, demokrasi, \r\n 	Melindungi hak-hak anak dan perempuan untuk kesetaraan serta keadilan gender /n\r\n3.	Meningkatkan pembangunan dibidang pendidikan, kesehatan, kesahteraan pekerja dan masyarakat tidak mampu /n\r\n4.	Meningkatkan infrastruktur, transportasi publik, lingkungan hidup yang bersih dan sehat serta pembangunan  \r\n 	berkelanjutan yang berorientasi pada energi terbarukan /n\r\n5.	Meningkatkan Kepariwisataan, investasi dan daya saing daerah serta mengembangkan ekonomi kerakyatan \r\n 	dan Ekonomi Kreatif /n\r\n6.	Mengoptimalkan peran pemuda, pembinaan olah raga dan seni budaya /n', '2025-02-24 14:41:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tamu`
--

CREATE TABLE `tamu` (
  `id_tamu` int(11) NOT NULL,
  `nama` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  `instansi` varchar(30) NOT NULL,
  `no_telp` int(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `tamu`
--

INSERT INTO `tamu` (`id_tamu`, `nama`, `username`, `email`, `password`, `instansi`, `no_telp`, `created_at`) VALUES
(3, 'Mila', 'mila', 'milatulqoyyimah@gmail.com', '$2y$10$cXJx1yM7t02K/cZQzw7uyeshLNgRux6GK1MJ9c0XSerIlsl0Uiv6G', 'Purbaya', 886754464, '2025-03-19 03:33:38'),
(4, 'Riris', 'riris', 'riris@gmail.com', '$2y$10$H69ECwo/AfAMpNaJjE0PN.Q/PzZRToErp4ucoQlIhLo5UYnU0KguW', 'Purbaya', 28932838, '2025-02-15 13:34:35'),
(5, 'sittaamaluna', 'luna', 'sittaamaluna0506@gmail.com', '$2y$10$FV8xuBfrIxKXNGdnRqziC.fT3QSocEbFO3ptOLKyS0J6AsLZBWBje', 'purbaya', 2147483647, '2025-03-05 06:02:09'),
(6, 'firyal ', 'firyal', 'firyal@gmail.com', '$2y$10$8ghScJhAzsTg3OB93U7c.u1bUP6.BsQqsknyrzRtgzZLQYDjuYjF.', 'desa', 23456, '2025-03-05 06:07:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `users_id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('admin','kepala_admin','pengunjungt') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`users_id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', 'admin', '2025-02-04 02:20:18'),
(2, 'kepala_admin', 'bc5a38e3e44e9b563ae520a74e5a2160', 'kepala_admin', '2025-02-04 02:20:18');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `agenda`
--
ALTER TABLE `agenda`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `data_kunjungan`
--
ALTER TABLE `data_kunjungan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_tamu` (`id_tamu`);

--
-- Indeks untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kesan`
--
ALTER TABLE `kesan`
  ADD PRIMARY KEY (`id_kesan`);

--
-- Indeks untuk tabel `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tamu`
--
ALTER TABLE `tamu`
  ADD PRIMARY KEY (`id_tamu`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`users_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `agenda`
--
ALTER TABLE `agenda`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `data_kunjungan`
--
ALTER TABLE `data_kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `kegiatan`
--
ALTER TABLE `kegiatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kesan`
--
ALTER TABLE `kesan`
  MODIFY `id_kesan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tamu`
--
ALTER TABLE `tamu`
  MODIFY `id_tamu` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `users_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `data_kunjungan`
--
ALTER TABLE `data_kunjungan`
  ADD CONSTRAINT `data_kunjungan_ibfk_1` FOREIGN KEY (`id_tamu`) REFERENCES `tamu` (`id_tamu`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
