-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: manajemen_bimbingan
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `bimbingans`
--

DROP TABLE IF EXISTS `bimbingans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bimbingans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tugas_akhir_id` bigint(20) unsigned NOT NULL,
  `mahasiswa_id` bigint(20) unsigned NOT NULL,
  `dosen_id` bigint(20) unsigned NOT NULL,
  `pertemuan_ke` int(10) unsigned DEFAULT NULL,
  `tanggal_bimbingan` date NOT NULL,
  `jam_mulai` varchar(5) NOT NULL,
  `jam_selesai` varchar(5) DEFAULT NULL,
  `metode` varchar(255) NOT NULL DEFAULT 'offline',
  `lokasi_atau_link` varchar(255) DEFAULT NULL,
  `topik` varchar(255) NOT NULL,
  `deskripsi_mahasiswa` text DEFAULT NULL,
  `berkas_mahasiswa` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'menunggu',
  `catatan_dosen` text DEFAULT NULL,
  `berkas_dosen` varchar(255) DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bimbingans_tugas_akhir_id_foreign` (`tugas_akhir_id`),
  KEY `bimbingans_mahasiswa_id_foreign` (`mahasiswa_id`),
  KEY `bimbingans_dosen_id_foreign` (`dosen_id`),
  CONSTRAINT `bimbingans_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bimbingans_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `bimbingans_tugas_akhir_id_foreign` FOREIGN KEY (`tugas_akhir_id`) REFERENCES `tugas_akhirs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bimbingans`
--

LOCK TABLES `bimbingans` WRITE;
/*!40000 ALTER TABLE `bimbingans` DISABLE KEYS */;
INSERT INTO `bimbingans` VALUES (1,1,6,2,1,'2026-11-07','10:00','11:00','offline','Ruang Dosen Lt. 2','Bab I - Latar Belakang & Rumusan Masalah','Konsultasi progres dan peninjauan draft.',NULL,'selesai','Sudah baik, lanjutkan ke tahap berikutnya.',NULL,'2026-11-08 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(2,1,6,3,2,'2026-11-13','10:00','11:00','offline','Ruang Dosen Lt. 2','Bab II - Studi Literatur Algoritma Genetika','Konsultasi progres dan peninjauan draft.',NULL,'selesai','Sudah baik, lanjutkan ke tahap berikutnya.',NULL,'2026-11-14 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(3,1,6,2,3,'2026-11-19','10:00','11:00','offline','Ruang Dosen Lt. 2','Bab III - Perancangan Basis Data & Kromosom','Konsultasi progres dan peninjauan draft.',NULL,'selesai','Sudah baik, lanjutkan ke tahap berikutnya.',NULL,'2026-11-20 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(4,1,6,3,4,'2026-11-25','10:00','11:00','offline','Ruang Dosen Lt. 2','Bab IV - Pengujian Akurasi & Performa Sistem','Konsultasi progres dan peninjauan draft.',NULL,'selesai','Sudah baik, lanjutkan ke tahap berikutnya.',NULL,'2026-11-26 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(5,2,7,2,1,'2026-11-16','13:00','14:00','online','https://meet.google.com/bimbingan-ta','Pertemuan 1 - Pembahasan Bab 1','Pengajuan review bab dan hasil eksperimen.',NULL,'selesai','Revisi minor sudah diperbaiki dengan baik.',NULL,'2026-11-17 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(6,2,7,2,2,'2026-11-20','13:00','14:00','online','https://meet.google.com/bimbingan-ta','Pertemuan 2 - Pembahasan Bab 2','Pengajuan review bab dan hasil eksperimen.',NULL,'selesai','Revisi minor sudah diperbaiki dengan baik.',NULL,'2026-11-21 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(7,2,7,2,3,'2026-11-24','13:00','14:00','online','https://meet.google.com/bimbingan-ta','Pertemuan 3 - Pembahasan Bab 3','Pengajuan review bab dan hasil eksperimen.',NULL,'selesai','Revisi minor sudah diperbaiki dengan baik.',NULL,'2026-11-25 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(8,2,7,2,4,'2026-11-28','13:00','14:00','online','https://meet.google.com/bimbingan-ta','Pertemuan 4 - Pembahasan Bab 4','Pengajuan review bab dan hasil eksperimen.',NULL,'selesai','Revisi minor sudah diperbaiki dengan baik.',NULL,'2026-11-29 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(9,2,7,2,NULL,'2026-12-09','14:00','15:00','offline','Ruang Dosen 1','Simulasi Presentasi Sidang Akhir','Mohon izin konsultasi persiapan slide presentasi sidang.',NULL,'menunggu',NULL,NULL,NULL,'2026-12-07 06:57:54','2026-12-07 06:57:54');
/*!40000 ALTER TABLE `bimbingans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ketersediaan_dosens`
--

DROP TABLE IF EXISTS `ketersediaan_dosens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ketersediaan_dosens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `dosen_id` bigint(20) unsigned NOT NULL,
  `tipe_jadwal` varchar(255) NOT NULL DEFAULT 'rutin',
  `hari_ke` tinyint(3) unsigned DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` varchar(5) NOT NULL,
  `jam_selesai` varchar(5) NOT NULL,
  `untuk_kegiatan` varchar(255) NOT NULL DEFAULT 'semua',
  `status` varchar(255) NOT NULL DEFAULT 'tersedia',
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ketersediaan_dosens_dosen_id_foreign` (`dosen_id`),
  CONSTRAINT `ketersediaan_dosens_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ketersediaan_dosens`
--

LOCK TABLES `ketersediaan_dosens` WRITE;
/*!40000 ALTER TABLE `ketersediaan_dosens` DISABLE KEYS */;
INSERT INTO `ketersediaan_dosens` VALUES (1,2,'rutin',2,NULL,'09:00','12:00','semua','tersedia','Ruang Dosen Lt. 2','2026-12-07 06:57:54','2026-12-07 06:57:54'),(2,2,'rutin',4,NULL,'13:00','16:00','bimbingan','tersedia','Daring / Google Meet','2026-12-07 06:57:54','2026-12-07 06:57:54'),(3,3,'rutin',3,NULL,'10:00','14:00','semua','tersedia','Lab RPL','2026-12-07 06:57:54','2026-12-07 06:57:54'),(4,4,'rutin',5,NULL,'08:30','11:30','sidang','tersedia','Gedung Fakultas Teknik','2026-12-07 06:57:54','2026-12-07 06:57:54'),(5,5,'tanggal',NULL,'2026-12-12','09:00','15:00','sidang','tersedia','Tersedia untuk menguji sidang','2026-12-07 06:57:54','2026-12-07 06:57:54');
/*!40000 ALTER TABLE `ketersediaan_dosens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000001_add_academic_fields_to_users_table',1),(5,'2026_01_01_000002_create_ruangans_table',1),(6,'2026_01_01_000003_create_tugas_akhirs_table',1),(7,'2026_01_01_000004_create_bimbingans_table',1),(8,'2026_01_01_000005_create_sidangs_table',1),(9,'2026_01_01_000006_create_penilaian_sidangs_table',1),(10,'2026_01_01_000007_create_ketersediaan_dosens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `penilaian_sidangs`
--

DROP TABLE IF EXISTS `penilaian_sidangs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `penilaian_sidangs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sidang_id` bigint(20) unsigned NOT NULL,
  `dosen_id` bigint(20) unsigned NOT NULL,
  `peran` varchar(255) NOT NULL,
  `nilai_presentasi` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_penguasaan` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_metodologi` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_penulisan` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_total` decimal(5,2) NOT NULL DEFAULT 0.00,
  `catatan` text DEFAULT NULL,
  `rekomendasi` varchar(255) NOT NULL DEFAULT 'lulus_revisi',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `penilaian_sidangs_sidang_id_dosen_id_unique` (`sidang_id`,`dosen_id`),
  KEY `penilaian_sidangs_dosen_id_foreign` (`dosen_id`),
  CONSTRAINT `penilaian_sidangs_dosen_id_foreign` FOREIGN KEY (`dosen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `penilaian_sidangs_sidang_id_foreign` FOREIGN KEY (`sidang_id`) REFERENCES `sidangs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `penilaian_sidangs`
--

LOCK TABLES `penilaian_sidangs` WRITE;
/*!40000 ALTER TABLE `penilaian_sidangs` DISABLE KEYS */;
/*!40000 ALTER TABLE `penilaian_sidangs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ruangans`
--

DROP TABLE IF EXISTS `ruangans`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ruangans` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(255) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `gedung` varchar(255) DEFAULT NULL,
  `kapasitas` int(10) unsigned NOT NULL DEFAULT 15,
  `tipe` varchar(255) NOT NULL DEFAULT 'offline',
  `link_meeting` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ruangans_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ruangans`
--

LOCK TABLES `ruangans` WRITE;
/*!40000 ALTER TABLE `ruangans` DISABLE KEYS */;
INSERT INTO `ruangans` VALUES (1,'RS-UTAMA','Ruang Sidang Utama Lt. 3','Gedung Fakultas Teknik',20,'offline',NULL,1,'2026-12-07 06:57:54','2026-12-07 06:57:54'),(2,'LAB-RPL','Ruang Seminar Lab RPL','Gedung B Lt. 2',12,'offline',NULL,1,'2026-12-07 06:57:54','2026-12-07 06:57:54'),(3,'ZOOM-TA-01','Ruang Sidang Daring 01','Virtual Conference',50,'online','https://meet.google.com/simta-sidang-01',1,'2026-12-07 06:57:54','2026-12-07 06:57:54');
/*!40000 ALTER TABLE `ruangans` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sidangs`
--

DROP TABLE IF EXISTS `sidangs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sidangs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tugas_akhir_id` bigint(20) unsigned NOT NULL,
  `mahasiswa_id` bigint(20) unsigned NOT NULL,
  `ruangan_id` bigint(20) unsigned DEFAULT NULL,
  `ketua_penguji_id` bigint(20) unsigned DEFAULT NULL,
  `anggota_penguji_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal_sidang` date DEFAULT NULL,
  `jam_mulai` varchar(5) DEFAULT NULL,
  `jam_selesai` varchar(5) DEFAULT NULL,
  `berkas_naskah` varchar(255) DEFAULT NULL,
  `berkas_pendukung` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'diajukan',
  `catatan_penjadwalan` text DEFAULT NULL,
  `nilai_akhir` decimal(5,2) DEFAULT NULL,
  `nilai_huruf` varchar(2) DEFAULT NULL,
  `catatan_revisi` text DEFAULT NULL,
  `batas_revisi` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sidangs_tugas_akhir_id_foreign` (`tugas_akhir_id`),
  KEY `sidangs_mahasiswa_id_foreign` (`mahasiswa_id`),
  KEY `sidangs_ruangan_id_foreign` (`ruangan_id`),
  KEY `sidangs_ketua_penguji_id_foreign` (`ketua_penguji_id`),
  KEY `sidangs_anggota_penguji_id_foreign` (`anggota_penguji_id`),
  CONSTRAINT `sidangs_anggota_penguji_id_foreign` FOREIGN KEY (`anggota_penguji_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sidangs_ketua_penguji_id_foreign` FOREIGN KEY (`ketua_penguji_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sidangs_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sidangs_ruangan_id_foreign` FOREIGN KEY (`ruangan_id`) REFERENCES `ruangans` (`id`) ON DELETE SET NULL,
  CONSTRAINT `sidangs_tugas_akhir_id_foreign` FOREIGN KEY (`tugas_akhir_id`) REFERENCES `tugas_akhirs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sidangs`
--

LOCK TABLES `sidangs` WRITE;
/*!40000 ALTER TABLE `sidangs` DISABLE KEYS */;
INSERT INTO `sidangs` VALUES (1,1,6,1,4,5,'2026-12-11','09:00','10:30',NULL,NULL,'terjadwal','Harap hadir 15 menit sebelum sidang dimulai.',NULL,NULL,NULL,NULL,'2026-12-07 06:57:54','2026-12-07 06:57:54'),(2,2,7,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,'diajukan',NULL,NULL,NULL,NULL,NULL,'2026-12-07 06:57:54','2026-12-07 06:57:54');
/*!40000 ALTER TABLE `sidangs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tugas_akhirs`
--

DROP TABLE IF EXISTS `tugas_akhirs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tugas_akhirs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `mahasiswa_id` bigint(20) unsigned NOT NULL,
  `pembimbing1_id` bigint(20) unsigned DEFAULT NULL,
  `pembimbing2_id` bigint(20) unsigned DEFAULT NULL,
  `judul` varchar(255) NOT NULL,
  `bidang_minat` varchar(255) NOT NULL,
  `abstrak` text NOT NULL,
  `berkas_proposal` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'menunggu',
  `catatan_admin` text DEFAULT NULL,
  `minimal_bimbingan` int(10) unsigned NOT NULL DEFAULT 8,
  `acc_sidang_p1` tinyint(1) NOT NULL DEFAULT 0,
  `acc_sidang_p2` tinyint(1) NOT NULL DEFAULT 0,
  `disetujui_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tugas_akhirs_mahasiswa_id_foreign` (`mahasiswa_id`),
  KEY `tugas_akhirs_pembimbing1_id_foreign` (`pembimbing1_id`),
  KEY `tugas_akhirs_pembimbing2_id_foreign` (`pembimbing2_id`),
  CONSTRAINT `tugas_akhirs_mahasiswa_id_foreign` FOREIGN KEY (`mahasiswa_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tugas_akhirs_pembimbing1_id_foreign` FOREIGN KEY (`pembimbing1_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tugas_akhirs_pembimbing2_id_foreign` FOREIGN KEY (`pembimbing2_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tugas_akhirs`
--

LOCK TABLES `tugas_akhirs` WRITE;
/*!40000 ALTER TABLE `tugas_akhirs` DISABLE KEYS */;
INSERT INTO `tugas_akhirs` VALUES (1,6,2,3,'Optimasi Penjadwalan Kuliah Menggunakan Algoritma Genetika Berbasis Web','Kecerdasan Buatan & Data Science','Penelitian ini merancang sistem penjadwalan otomatis berbasis algoritma genetika untuk meminimalkan bentrok ruang dan waktu dosen pada lingkungan fakultas teknik.',NULL,'disetujui',NULL,4,1,1,'2026-09-07 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(2,7,2,NULL,'Deteksi Anomali Lalu Lintas Jaringan Kampus Menggunakan Isolation Forest','Jaringan & Keamanan Siber','Sistem pemantauan anomali trafik jaringan secara real-time menggunakan metode unsupervised machine learning Isolation Forest untuk mendeteksi potensi serangan DDoS.',NULL,'disetujui',NULL,4,1,0,'2026-10-07 06:57:54','2026-12-07 06:57:54','2026-12-07 06:57:54'),(3,8,4,NULL,'Rancang Bangun Sistem Informasi Audit Mutu Internal Berbasis Laravel','Sistem Informasi & Enterprise','Digitalisasi proses audit mutu internal perguruan tinggi dengan fitur pelacakan temuan, tindak lanjut korektif, dan dashboard eksekutif.',NULL,'menunggu',NULL,8,0,0,NULL,'2026-12-07 06:57:54','2026-12-07 06:57:54');
/*!40000 ALTER TABLE `tugas_akhirs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'mahasiswa',
  `nim_nidn` varchar(255) DEFAULT NULL,
  `prodi` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) DEFAULT NULL,
  `kuota_bimbingan` int(10) unsigned NOT NULL DEFAULT 10,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_nim_nidn_unique` (`nim_nidn`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Koordinator Tugas Akhir','admin@simta.ac.id','admin','198501012010011001','Teknik Informatika','08111000100',10,NULL,'$2y$12$YV6pkForgoy7kUbzu9s/QOMv89tTylFZbm20PGNZjROz9gkJBN.3O',NULL,'2026-12-07 06:57:52','2026-12-07 06:57:52'),(2,'Dr. Budi Santoso, M.Kom.','budi.dosen@simta.ac.id','dosen','0412058001','Teknik Informatika','08123450001',12,NULL,'$2y$12$TkdtGdKLMD1GbLsmIDhyBOfT2hB/iXCWmG2QNC.bHzR6IavrtMVjW',NULL,'2026-12-07 06:57:52','2026-12-07 06:57:52'),(3,'Siti Aminah, S.T., M.T.','siti.dosen@simta.ac.id','dosen','0418098502','Teknik Informatika','08123450002',10,NULL,'$2y$12$x4l7bgpYjxZgXvNkWLfTCuDueVjhp3.5s8vtV60bJnbQ7NkSuHDlK',NULL,'2026-12-07 06:57:53','2026-12-07 06:57:53'),(4,'Prof. Hendra Wijaya, Ph.D.','hendra.dosen@simta.ac.id','dosen','0403017503','Sistem Informasi','08123450003',8,NULL,'$2y$12$vMIKwllasO08RUg5ZY1You0D6wrqL2XSqEEUx6DjihRr/RGxL/Ofa',NULL,'2026-12-07 06:57:53','2026-12-07 06:57:53'),(5,'Ratna Dewi, M.Cs.','ratna.dosen@simta.ac.id','dosen','0422078804','Teknik Informatika','08123450004',10,NULL,'$2y$12$Yv5Rfc6zDR/GJzPm/vV5Yume2blyfuruAaEtIWVsXhzdbnlj..NJq',NULL,'2026-12-07 06:57:53','2026-12-07 06:57:53'),(6,'Andi Pratama','andi.mhs@simta.ac.id','mahasiswa','210101001','Teknik Informatika','08561110001',10,NULL,'$2y$12$frMx09ARNohldBA1Vci97evT3LQObVy.iZ1eZAJrBb4W7mSVfjj8m',NULL,'2026-12-07 06:57:53','2026-12-07 06:57:53'),(7,'Nadia Kusuma','nadia.mhs@simta.ac.id','mahasiswa','210101002','Teknik Informatika','08561110002',10,NULL,'$2y$12$mMkNL6cXWbfQxrz0ngVm/OmiVYrubTJlJ9OECjE6vb/ruKlTm32tG',NULL,'2026-12-07 06:57:54','2026-12-07 06:57:54'),(8,'Rizky Ramadhan','rizky.mhs@simta.ac.id','mahasiswa','210101003','Sistem Informasi','08561110003',10,NULL,'$2y$12$0wVS.poYDGRl6bIqSCQglOXwP04q16C2DU0rXBLxdHD1SO6BHTDly',NULL,'2026-12-07 06:57:54','2026-12-07 06:57:54');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'manajemen_bimbingan'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 20:57:54
