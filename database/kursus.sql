-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 28, 2026 at 07:22 PM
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
-- Database: `kursus`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_kegiatan`
--

CREATE TABLE `jadwal_kegiatan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kegiatan` varchar(255) NOT NULL,
  `nama_kegiatan` varchar(255) NOT NULL,
  `jenis_kegiatan` varchar(255) NOT NULL,
  `tgl_mulai` date NOT NULL,
  `tgl_akhir` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2022_12_13_143924_create_profile_users_table', 1),
(6, '2022_12_13_144132_create_jadwal_kegiatans_table', 1),
(7, '2022_12_14_131321_create_social_accounts_table', 1),
(8, '2022_12_14_143829_create_program_studis_table', 1),
(9, '2022_12_14_143946_create_sekolahs_table', 1),
(10, '2022_12_14_144008_create_timelines_table', 1),
(11, '2022_12_14_144036_create_pendaftarans_table', 1),
(12, '2022_12_14_144051_create_pembayarans_table', 1),
(13, '2022_12_14_144114_create_pengumuman_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran`
--

CREATE TABLE `pembayaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pembayaran` varchar(255) NOT NULL,
  `bukti_pembayaran` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL,
  `verifikasi` tinyint(1) NOT NULL,
  `total_bayar` int(11) DEFAULT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `tgl_pembayaran` date DEFAULT NULL,
  `id_pendaftaran` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran`
--

INSERT INTO `pembayaran` (`id`, `id_pembayaran`, `bukti_pembayaran`, `status`, `verifikasi`, `total_bayar`, `jatuh_tempo`, `tgl_pembayaran`, `id_pendaftaran`, `created_at`, `updated_at`) VALUES
(3, 'TAG26001', NULL, 'Belum Bayar', 0, NULL, NULL, '2026-01-28', 3, NULL, NULL),
(5, 'TAG260005', NULL, 'Belum Bayar', 0, NULL, NULL, '2026-01-28', 12, NULL, NULL),
(6, 'TAG260013', NULL, 'Belum Bayar', 0, NULL, NULL, '2026-01-28', 13, NULL, NULL),
(8, 'TAG260014', NULL, 'Belum Bayar', 0, 150000, '2026-01-30', '2026-01-28', 15, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pendaftaran`
--

CREATE TABLE `pendaftaran` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pendaftaran` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nisn` varchar(255) NOT NULL,
  `nik` varchar(255) NOT NULL,
  `nama_siswa` varchar(255) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL,
  `pas_foto` varchar(255) DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `agama` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `hp` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `provinsi_id` varchar(255) DEFAULT NULL,
  `kabupaten_id` varchar(255) DEFAULT NULL,
  `kecamatan_id` varchar(255) DEFAULT NULL,
  `kelurahan_id` varchar(255) DEFAULT NULL,
  `tahun_masuk` varchar(255) NOT NULL,
  `pil1` bigint(20) UNSIGNED DEFAULT NULL,
  `pil2` bigint(20) UNSIGNED DEFAULT NULL,
  `nama_ayah` varchar(255) DEFAULT NULL,
  `nama_ibu` varchar(255) DEFAULT NULL,
  `pekerjaan_ayah` varchar(255) DEFAULT NULL,
  `pekerjaan_ibu` varchar(255) DEFAULT NULL,
  `pendidikan_ayah` varchar(255) DEFAULT NULL,
  `pendidikan_ibu` varchar(255) DEFAULT NULL,
  `nohp_ayah` varchar(255) DEFAULT NULL,
  `nohp_ibu` varchar(255) DEFAULT NULL,
  `penghasilan_ayah` varchar(255) DEFAULT NULL,
  `penghasilan_ibu` varchar(255) DEFAULT NULL,
  `berkas_ortu` varchar(255) NOT NULL,
  `sekolah` bigint(20) UNSIGNED NOT NULL,
  `smt1` double NOT NULL,
  `smt2` double NOT NULL,
  `smt3` double NOT NULL,
  `smt4` double NOT NULL,
  `smt5` double NOT NULL,
  `smt6` double DEFAULT NULL,
  `berkas_siswa` varchar(255) NOT NULL,
  `prestasi` varchar(255) DEFAULT NULL,
  `status_pendaftaran` varchar(255) NOT NULL,
  `tgl_pendaftaran` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendaftaran`
--

INSERT INTO `pendaftaran` (`id`, `id_pendaftaran`, `user_id`, `nisn`, `nik`, `nama_siswa`, `jenis_kelamin`, `pas_foto`, `tempat_lahir`, `tanggal_lahir`, `agama`, `email`, `hp`, `alamat`, `provinsi_id`, `kabupaten_id`, `kecamatan_id`, `kelurahan_id`, `tahun_masuk`, `pil1`, `pil2`, `nama_ayah`, `nama_ibu`, `pekerjaan_ayah`, `pekerjaan_ibu`, `pendidikan_ayah`, `pendidikan_ibu`, `nohp_ayah`, `nohp_ibu`, `penghasilan_ayah`, `penghasilan_ibu`, `berkas_ortu`, `sekolah`, `smt1`, `smt2`, `smt3`, `smt4`, `smt5`, `smt6`, `berkas_siswa`, `prestasi`, `status_pendaftaran`, `tgl_pendaftaran`, `created_at`, `updated_at`) VALUES
(3, '2026010001', 1, '234324324', '234324324', 'Iam Admin', 'Laki-laki', 'data pendaftar/2026010001/Pasfoto1769610606-login-logo.png', 'MEdan', '2022-03-28', 'Kristen', 'admin@gmail.com', '0834324234', 'dsfsdf', NULL, NULL, NULL, NULL, '2022', 5, NULL, 'rewrewr', 'fgdfgdf', 'Karyawan Swasta', 'Karyawan Swasta', NULL, NULL, '32434324', '234324324', '< 1.0000.000', '< 1.0000.000', 'data pendaftar/2026010001/BerkasOrtu1769610606-Pancasila-dan-Pengetahuan-Ilmiah.pdf', 6, 90, 90, 90, 90, 90, 90, 'data pendaftar/2026010001/BerkasSiswa1769610606-Pancasila-dan-Pengetahuan-Ilmiah.pdf', 'data pendaftar/2026010001/Prestasi1769610606-Pancasila-dan-Pengetahuan-Ilmiah.pdf', 'Terverifikasi', '2026-01-28 14:30:06', '2026-01-28 07:30:06', NULL),
(12, '20260110002', 1, '1111111111111111', '111111111111111111', 'Iam Admin', 'Laki-laki', 'data pendaftar/20260110002/Pasfoto1769613297-1-8-300x212.png', 'Medan', '2026-01-29', 'Islam', 'admin@gmail.com', '111111111111', 'amsterdam', NULL, NULL, NULL, NULL, '2022', 7, NULL, 'wwwwwwwwwww', 'dddddd', 'Seniman', 'PNS', NULL, NULL, '111111111111', '11111111111', '< 1.0000.000', '< 1.0000.000', 'data pendaftar/20260110002/BerkasOrtu1769613297-Beige & Navy Geometric Seminar Certificate (1).pdf', 8, 90, 90, 90, 90, 90, 90, 'data pendaftar/20260110002/BerkasSiswa1769613297-Beige & Navy Geometric Seminar Certificate (1).pdf', 'data pendaftar/20260110002/Prestasi1769613297-Beige & Navy Geometric Seminar Certificate (1).pdf', 'Terverifikasi', '2026-01-28 15:14:57', '2026-01-28 08:14:57', NULL),
(13, '20260100003', 1, '092813029183', '29837219837928173', 'Iam Admin', 'Laki-laki', 'data pendaftar/20260100003/Pasfoto1769613406-1-8-300x212.png', 'Medan', '2026-01-09', 'Kristen', 'admin@gmail.com', '11111111111', 'KABANJAHE', NULL, NULL, NULL, NULL, '2022', 7, NULL, 'sasad', 'wdwqe', 'Karyawan Honorer', 'PNS', NULL, NULL, '1111111111111', '11111111111111', '< 1.0000.000', '2.500.000 - 5.000.000', 'data pendaftar/20260100003/BerkasOrtu1769613406-Beige & Navy Geometric Seminar Certificate (1).pdf', 7, 90, 98, 87, 65, 54, 98, 'data pendaftar/20260100003/BerkasSiswa1769613406-Beige & Navy Geometric Seminar Certificate (1).pdf', 'data pendaftar/20260100003/Prestasi1769613406-Beige & Navy Geometric Seminar Certificate (1).pdf', 'Terverifikasi', '2026-01-28 15:16:46', '2026-01-28 08:16:46', NULL),
(15, '20260100004', 10, '092813029183', '29837219837928173', '88', 'Laki-laki', 'data pendaftar/20260100004/Pasfoto1769624459-1-8-300x212.png', 'Medan', '2026-01-22', 'Kristen', '88@gmail.com', '082279556390', 'MEDAN', NULL, NULL, NULL, NULL, '2022', 8, NULL, 'sasad', 'wdwqe', 'Karyawan BUMD', 'PNS', NULL, NULL, '1111111', '11111', '1.000.000 - 2.500.000', '2.500.000 - 5.000.000', 'data pendaftar/20260100004/BerkasOrtu1769624459-Laporan dan PPT UAS IOT Kelompok 9.pdf', 9, 90, 90, 90, 90, 90, 90, 'data pendaftar/20260100004/BerkasSiswa1769624459-Laporan dan PPT UAS IOT Kelompok 9.pdf', 'data pendaftar/20260100004/Prestasi1769624459-Laporan dan PPT UAS IOT Kelompok 9.pdf', 'Belum Terverifikasi', '2026-01-28 18:20:59', '2026-01-28 11:20:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pengumuman`
--

CREATE TABLE `pengumuman` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pengumuman` varchar(255) NOT NULL,
  `id_pendaftaran` varchar(255) NOT NULL,
  `user_id` varchar(255) DEFAULT NULL,
  `hasil_seleksi` varchar(255) DEFAULT NULL,
  `kursus_penerima` bigint(20) UNSIGNED DEFAULT NULL,
  `nilai_interview` int(11) DEFAULT NULL,
  `nilai_test` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengumuman`
--

INSERT INTO `pengumuman` (`id`, `id_pengumuman`, `id_pendaftaran`, `user_id`, `hasil_seleksi`, `kursus_penerima`, `nilai_interview`, `nilai_test`, `status`, `created_at`, `updated_at`) VALUES
(2, 'ANN260003', '2', NULL, 'Belum Seleksi', NULL, NULL, NULL, 0, NULL, NULL),
(3, 'ANN260004', '3', NULL, 'Belum Seleksi', NULL, NULL, NULL, 0, NULL, NULL),
(5, 'ANN260013', '12', NULL, 'Belum Seleksi', NULL, NULL, NULL, 0, NULL, NULL),
(6, 'ANN260014', '13', NULL, 'Belum Seleksi', NULL, NULL, NULL, 0, NULL, NULL),
(8, 'ANN260016', '15', NULL, 'Belum Seleksi', NULL, NULL, NULL, 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profile_user`
--

CREATE TABLE `profile_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `gender` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profile_user`
--

INSERT INTO `profile_user` (`id`, `user_id`, `nama`, `email`, `foto`, `tempat_lahir`, `tanggal_lahir`, `gender`, `no_hp`, `alamat`, `instagram`, `whatsapp`, `created_at`, `updated_at`) VALUES
(1, 1, 'Iam Admin', 'admin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-07-07 16:26:08', NULL),
(2, 2, 'Iam Admin', 'admin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-07-07 16:26:08', NULL),
(3, 3, 'Iam User', 'user@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2023-07-07 16:26:08', NULL),
(6, 6, 'Idris Oktavianus', 'idrisoktavianus@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 10, '88', '88@gmail.com', 'foto profil/1769615661-1-8-300x212.png', 'Medan', '2026-01-22', 'Laki-laki', '082279556390', 'MEDAN', '-', NULL, NULL, NULL),
(11, 11, 'ONIC IDRIS', 'onicidris@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `program_kursus`
--

CREATE TABLE `program_kursus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_kursus` varchar(255) NOT NULL,
  `nama_kursus` varchar(255) NOT NULL,
  `jenjang_kursus` varchar(255) DEFAULT NULL,
  `foto_kursus` varchar(255) DEFAULT NULL,
  `pengajar` varchar(255) DEFAULT NULL,
  `jam` varchar(255) DEFAULT NULL,
  `hari` varchar(255) DEFAULT NULL,
  `contoh_game` varchar(255) DEFAULT NULL,
  `harga_kursus` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `program_kursus`
--

INSERT INTO `program_kursus` (`id`, `id_kursus`, `nama_kursus`, `jenjang_kursus`, `foto_kursus`, `pengajar`, `jam`, `hari`, `contoh_game`, `harga_kursus`, `created_at`, `updated_at`) VALUES
(5, 'KRS001', 'Persiapan UTBK-SNBT', 'Siswa/Siswi SMA/SMK/MA/Sederajat kelas 10, 11, atau 12', 'foto kursus/kursus1769586489-WhatsApp Image 2026-01-28 at 14.46.06 (2).jpeg', 'Saut Dohot Siregar, S.Pd., M.Pd.', '09.00 WIB - 17.00 WIB', 'Senin - Jumat', '-', 'Rp.1.000.000 / Bulan', NULL, NULL),
(6, 'KRS006', 'Bimbingan Ujian Mandiri PTN', 'Siswa/Siswi SMA/SMK/MA/Sederajat kelas 10, 11, atau 12', 'foto kursus/kursus1769586548-WhatsApp Image 2026-01-28 at 14.46.06 (2).jpeg', 'Saut Dohot Siregar, S.Pd., M.Pd.', '09.00 WIB - 17.00 WIB', 'Senin - Jumat', '-', 'Rp.1.000.000 / Bulan', NULL, NULL),
(7, 'KRS007', 'Try Out Berkala', 'Siswa/Siswi SMA/SMK/MA/Sederajat kelas 10, 11, atau 12', 'foto kursus/kursus1769586576-WhatsApp Image 2026-01-28 at 14.46.06 (2).jpeg', 'Saut Dohot Siregar, S.Pd., M.Pd.', '09.00 WIB - 17.00 WIB', 'Senin - Jumat', '-', 'Rp.1.000.000 / Bulan', NULL, NULL),
(8, 'KRS008', 'Konsultasi Pemilihan Jurusan', 'Siswa/Siswi SMA/SMK/MA/Sederajat kelas 10, 11, atau 12', 'foto kursus/kursus1769586604-WhatsApp Image 2026-01-28 at 14.46.06 (2).jpeg', 'Saut Dohot Siregar, S.Pd., M.Pd.', '09.00 WIB - 17.00 WIB', 'Senin - Jumat', '-', 'Rp.1.000.000 / Bulan', NULL, NULL),
(9, 'KRS009', 'Bimbingan Masuk Kedinasan', 'Siswa/Siswi SMA/SMK/MA/Sederajat kelas 10, 11, atau 12', 'foto kursus/kursus1769590938-WhatsApp Image 2026-01-28 at 14.46.06.jpeg', 'Saut Dohot Siregar, S.Pd., M.Pd.', '09.00 WIB - 17.00 WIB', 'Senin - Jumat', '-', 'Rp.1.000.000 / Bulan', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sekolah`
--

CREATE TABLE `sekolah` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `NPSN` varchar(255) NOT NULL,
  `nama_sekolah` varchar(255) NOT NULL,
  `alamat` varchar(255) NOT NULL,
  `kota` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sekolah`
--

INSERT INTO `sekolah` (`id`, `NPSN`, `nama_sekolah`, `alamat`, `kota`, `created_at`, `updated_at`) VALUES
(3, '20100198', 'SMAS SANTA THERESIA JAKARTA', 'JL. HAJI AGUS SALIM 75 JAKARTA, Kec. Menteng', 'Kota Jakarta Pusat, Prov. D.K.I. Jakarta', '2026-01-27 04:21:37', '2026-01-27 04:21:37'),
(4, '20107250', 'SMAS PSKD MANDIRI', 'JL. GGSY RATULANGI NO.14, Kec. Menteng', 'Kota Jakarta Pusat, Prov. D.K.I. Jakarta', '2026-01-27 05:14:34', '2026-01-27 05:14:34'),
(5, '10261212', 'SMA NEGERI 1 KUTABULUH', 'DESA KUTABULUH, Kec. Kutabuluh', 'Kab. Karo, Prov. Sumatera Utara', '2026-01-28 07:20:16', '2026-01-28 07:20:16'),
(6, '10210873', 'SMAN 1 MEDAN', 'JL. TEUKU CIK DITIRO NO. 1 MEDAN, Kec. Medan Polonia', 'Kota Medan, Prov. Sumatera Utara', '2026-01-28 07:29:24', '2026-01-28 07:29:24'),
(7, '10201985', 'SMA NEGERI 1 KABANJAHE', 'JL.JAMIN GINTING NO 31 KABANJAHE, Kec. Kabanjahe', 'Kab. Karo, Prov. Sumatera Utara', '2026-01-28 07:32:39', '2026-01-28 07:32:39'),
(8, '20100216', 'SMAN 1 JAKARTA', 'JL. BUDI UTOMO NO. 7, Kec. Sawah Besar', 'Kota Jakarta Pusat, Prov. D.K.I. Jakarta', '2026-01-28 07:38:49', '2026-01-28 07:38:49'),
(9, '20108505', 'SMAS KRISTEN PEMBANGUNAN 2', 'JL. PEMBANGUNAN 2 NO. 18, Kec. Gambir', 'Kota Jakarta Pusat, Prov. D.K.I. Jakarta', '2026-01-28 07:45:41', '2026-01-28 07:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `social_accounts`
--

CREATE TABLE `social_accounts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `provider_id` varchar(255) NOT NULL,
  `provider_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `timeline`
--

CREATE TABLE `timeline` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `pesan` varchar(255) NOT NULL,
  `tgl_update` date NOT NULL DEFAULT '2023-07-07',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `timeline`
--

INSERT INTO `timeline` (`id`, `user_id`, `status`, `pesan`, `tgl_update`, `created_at`, `updated_at`) VALUES
(1, '1', 'Bergabung', 'Membuat Akun baru', '2023-07-07', '2023-07-07 16:26:08', NULL),
(2, '2', 'Bergabung', 'Membuat Akun baru', '2023-07-07', '2023-07-07 16:26:08', NULL),
(3, '3', 'Bergabung', 'Membuat Akun baru', '2023-07-07', '2023-07-07 16:26:08', NULL),
(4, '4', 'Bergabung', 'Membuat Akun baru', '2023-07-07', '2023-07-07 16:26:08', NULL),
(5, '5', 'Bergabung', 'Membuat Akun baru', '2023-07-07', '2023-07-07 16:26:08', NULL),
(6, '1', 'Pendaftaran', 'Melakukan perubahan verifikasi pendaftaran 20230100001 (Umumkan)', '2023-07-07', NULL, NULL),
(7, '1', 'Pendaftaran', 'Melakukan perubahan verifikasi pendaftaran 20230100001 (Belum Terverifikasi)', '2023-07-07', NULL, NULL),
(8, '1', 'Pembayaran', 'Memperbaharui Status Pembayaran (Belum Bayar)', '2023-07-07', NULL, NULL),
(9, '6', 'Bergabung', 'Membuat Akun baru', '2023-07-07', NULL, NULL),
(10, '7', 'Bergabung', 'Membuat Akun baru', '2023-07-07', NULL, NULL),
(11, '7', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL),
(12, '8', 'Bergabung', 'Membuat Akun baru', '2023-07-07', NULL, NULL),
(13, '9', 'Bergabung', 'Membuat Akun baru', '2023-07-07', NULL, NULL),
(14, '10', 'Bergabung', 'Membuat Akun baru', '2023-07-07', NULL, NULL),
(15, '11', 'Bergabung', 'Membuat Akun baru', '2023-07-07', NULL, NULL),
(16, '1', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL),
(17, '10', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL),
(18, '1', 'Pendaftaran', 'Melakukan verifikasi pendaftaran 2026010001', '2023-07-07', NULL, NULL),
(19, '1', 'Pendaftaran', 'Melakukan verifikasi pendaftaran 20260100002', '2023-07-07', NULL, NULL),
(20, '1', 'Pembayaran', 'Memperbaharui Status Pembayaran (Dibayar)', '2023-07-07', NULL, NULL),
(21, '1', 'Pembayaran', 'Memperbaharui Status Pembayaran (Belum Bayar)', '2023-07-07', NULL, NULL),
(22, '1', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL),
(23, '1', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL),
(24, '1', 'Pendaftaran', 'Melakukan verifikasi pendaftaran 20260110002', '2023-07-07', NULL, NULL),
(25, '1', 'Pendaftaran', 'Melakukan verifikasi pendaftaran 20260100003', '2023-07-07', NULL, NULL),
(26, '10', 'Memperbaharui Profile Akun', '10Memperbaharui Profile Akunnya', '2023-07-07', NULL, NULL),
(27, '10', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL),
(28, '1', 'Pendaftaran', 'Melakukan perubahan data pendaftaran 20260100004', '2023-07-07', NULL, NULL),
(29, '1', 'Pendaftaran', 'Melakukan perubahan data pendaftaran 20260100004', '2023-07-07', NULL, NULL),
(30, '1', 'Pendaftaran', 'Melakukan verifikasi pendaftaran 20260100004', '2023-07-07', NULL, NULL),
(31, '1', 'Pembayaran', 'Memperbaharui Status Pembayaran (Dibayar)', '2023-07-07', NULL, NULL),
(32, '1', 'Pembayaran', 'Memperbaharui Status Pembayaran (Belum Bayar)', '2023-07-07', NULL, NULL),
(33, '10', 'Pembayaran', 'Mengunggah Bukti Pembayaran', '2023-07-07', NULL, NULL),
(34, '1', 'Pembayaran', 'Memperbaharui Status Pembayaran (Dibayar)', '2023-07-07', NULL, NULL),
(35, '1', 'Pengumuman', 'Memperbaharui Pengumuman', '2023-07-07', NULL, NULL),
(36, '1', 'Memperbaharui Kata Sandi', '1Memperbaharui Kata Sandi Akunnya', '2023-07-07', NULL, NULL),
(37, '1', 'Memperbaharui Kata Sandi', '1Memperbaharui Kata Sandi Akunnya', '2023-07-07', NULL, NULL),
(38, '10', 'Memperbaharui Profile Akun', '10Memperbaharui Profile Akunnya', '2023-07-07', NULL, NULL),
(39, '10', 'Memperbaharui Kata Sandi', '10 Memperbaharui Kata Sandi Akunnya', '2023-07-07', NULL, NULL),
(40, '10', 'Memperbaharui Kata Sandi', '10 Memperbaharui Kata Sandi Akunnya', '2023-07-07', NULL, NULL),
(41, '1', 'Memperbaharui Kata Sandi', '1 Memperbaharui Kata Sandi Akunnya', '2023-07-07', NULL, NULL),
(42, '1', 'Memperbaharui Kata Sandi', '1 Memperbaharui Kata Sandi Akunnya', '2023-07-07', NULL, NULL),
(43, '10', 'Pendaftaran', 'Melakukan pendaftaran penerimaan peserta kursus baru', '2023-07-07', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Iam Admin', 'admin@gmail.com', '2023-07-07 16:26:08', '$2y$10$eekqE74sJFA0js.sNp2II.5aor7n7ALRMC.VOJeDYklNbw1HltqYW', 'Administrator', NULL, '2023-07-07 16:26:08', '2026-01-28 10:58:22'),
(2, 'Iam Admin 2', 'admin2@gmail.com', '2023-07-07 16:26:08', '$2y$10$dXhiCBQUUrmPBSrxn5e1SOLW7RdkHMNNpUzWIrHihlTWZqkHe2djW', 'Administrator', NULL, '2023-07-07 16:26:08', '2023-07-07 16:26:08'),
(3, 'Iam User', 'user@gmail.com', '2023-07-07 16:26:08', '$2y$10$m5GTJKXdoEId0JgyzCzqp.X7i7YLEdTvZc7Leg25Pe8yV0fLL7MlS', 'Calon Peserta', NULL, '2023-07-07 16:26:08', '2023-07-07 16:26:08'),
(6, 'Idris Oktavianus', 'idrisoktavianus@gmail.com', NULL, '$2y$10$1tDLt2ufLJcJJNf5nQ956OsAQP/dUpOvjeFnbIwWK7x067sANMEl.', 'Calon Peserta', NULL, '2026-01-26 07:10:09', '2026-01-26 07:10:09'),
(10, '88', '88@gmail.com', NULL, '$2y$10$4vhivBq7Br7qt4hC07trPOFzDUZBduyI6TXNkNKEAEepvubmQPrMy', 'Calon Peserta', NULL, '2026-01-27 22:43:01', '2026-01-28 10:54:13'),
(11, 'ONIC IDRIS', 'onicidris@gmail.com', NULL, '$2y$10$Wnne6/Nleww9FkzmQ7XOd.D3zp74xTzFVjtQ9OUyiHCjKYLYsFQsK', 'Calon Peserta', NULL, '2026-01-28 06:28:52', '2026-01-28 06:28:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jadwal_kegiatan`
--
ALTER TABLE `jadwal_kegiatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jadwal_kegiatan_id_kegiatan_unique` (`id_kegiatan`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembayaran_id_pembayaran_unique` (`id_pembayaran`),
  ADD KEY `pembayaran_id_pendaftaran_foreign` (`id_pendaftaran`);

--
-- Indexes for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pendaftaran_id_pendaftaran_unique` (`id_pendaftaran`),
  ADD KEY `pendaftaran_user_id_foreign` (`user_id`),
  ADD KEY `pendaftaran_pil1_foreign` (`pil1`),
  ADD KEY `pendaftaran_pil2_foreign` (`pil2`),
  ADD KEY `pendaftaran_sekolah_foreign` (`sekolah`);

--
-- Indexes for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pengumuman_id_pengumuman_unique` (`id_pengumuman`),
  ADD KEY `pengumuman_kursus_penerima_foreign` (`kursus_penerima`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `profile_user`
--
ALTER TABLE `profile_user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `profile_user_user_id_unique` (`user_id`);

--
-- Indexes for table `program_kursus`
--
ALTER TABLE `program_kursus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sekolah`
--
ALTER TABLE `sekolah`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sekolah_npsn_unique` (`NPSN`);

--
-- Indexes for table `social_accounts`
--
ALTER TABLE `social_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `social_accounts_provider_id_unique` (`provider_id`);

--
-- Indexes for table `timeline`
--
ALTER TABLE `timeline`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jadwal_kegiatan`
--
ALTER TABLE `jadwal_kegiatan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pembayaran`
--
ALTER TABLE `pembayaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pengumuman`
--
ALTER TABLE `pengumuman`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profile_user`
--
ALTER TABLE `profile_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `program_kursus`
--
ALTER TABLE `program_kursus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sekolah`
--
ALTER TABLE `sekolah`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `social_accounts`
--
ALTER TABLE `social_accounts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `timeline`
--
ALTER TABLE `timeline`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayaran`
--
ALTER TABLE `pembayaran`
  ADD CONSTRAINT `pembayaran_id_pendaftaran_foreign` FOREIGN KEY (`id_pendaftaran`) REFERENCES `pendaftaran` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pendaftaran`
--
ALTER TABLE `pendaftaran`
  ADD CONSTRAINT `pendaftaran_pil1_foreign` FOREIGN KEY (`pil1`) REFERENCES `program_kursus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftaran_pil2_foreign` FOREIGN KEY (`pil2`) REFERENCES `program_kursus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftaran_sekolah_foreign` FOREIGN KEY (`sekolah`) REFERENCES `sekolah` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pendaftaran_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pengumuman`
--
ALTER TABLE `pengumuman`
  ADD CONSTRAINT `pengumuman_kursus_penerima_foreign` FOREIGN KEY (`kursus_penerima`) REFERENCES `program_kursus` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `profile_user`
--
ALTER TABLE `profile_user`
  ADD CONSTRAINT `profile_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
