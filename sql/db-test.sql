-- MySQL dump 10.13  Distrib 5.7.33, for Win64 (x86_64)
--
-- Host: localhost    Database: db-test
-- ------------------------------------------------------
-- Server version	5.7.33

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `asesmen`
--

DROP TABLE IF EXISTS `asesmen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asesmen` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kunjungan_id` bigint(20) unsigned NOT NULL,
  `perawat_id` bigint(20) unsigned DEFAULT NULL,
  `tekanan_darah_sistolik` smallint(5) unsigned DEFAULT NULL COMMENT 'mmHg',
  `tekanan_darah_diastolik` smallint(5) unsigned DEFAULT NULL COMMENT 'mmHg',
  `nadi` tinyint(3) unsigned DEFAULT NULL COMMENT 'kali/menit',
  `suhu` decimal(4,1) DEFAULT NULL COMMENT 'Celsius',
  `respirasi` tinyint(3) unsigned DEFAULT NULL COMMENT 'kali/menit',
  `saturasi_oksigen` tinyint(3) unsigned DEFAULT NULL COMMENT '%',
  `berat_badan` decimal(5,1) DEFAULT NULL COMMENT 'kg',
  `tinggi_badan` decimal(5,1) DEFAULT NULL COMMENT 'cm',
  `keluhan_utama` text COLLATE utf8mb4_unicode_ci,
  `riwayat_penyakit_sekarang` text COLLATE utf8mb4_unicode_ci,
  `riwayat_penyakit_dahulu` text COLLATE utf8mb4_unicode_ci,
  `riwayat_alergi` text COLLATE utf8mb4_unicode_ci,
  `riwayat_pengobatan` text COLLATE utf8mb4_unicode_ci,
  `pemeriksaan_fisik` text COLLATE utf8mb4_unicode_ci,
  `diagnosis_awal` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tindakan` text COLLATE utf8mb4_unicode_ci,
  `catatan_dokter` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `asesmen_kunjungan_id_unique` (`kunjungan_id`),
  KEY `asesmen_perawat_id_foreign` (`perawat_id`),
  CONSTRAINT `asesmen_kunjungan_id_foreign` FOREIGN KEY (`kunjungan_id`) REFERENCES `kunjungan` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asesmen_perawat_id_foreign` FOREIGN KEY (`perawat_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `asesmen`
--

LOCK TABLES `asesmen` WRITE;
/*!40000 ALTER TABLE `asesmen` DISABLE KEYS */;
INSERT INTO `asesmen` VALUES (1,1,NULL,50,120,NULL,38.5,NULL,NULL,56.8,NULL,'Demam',NULL,NULL,NULL,NULL,NULL,'Demam','-','-','2026-05-24 21:28:40','2026-05-24 21:28:40');
/*!40000 ALTER TABLE `asesmen` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `detail_resep`
--

DROP TABLE IF EXISTS `detail_resep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detail_resep` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `resep_id` bigint(20) unsigned NOT NULL,
  `obat_id` bigint(20) unsigned NOT NULL,
  `jumlah` int(10) unsigned NOT NULL,
  `aturan_pakai` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: 3x1 sesudah makan',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `harga_satuan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `detail_resep_resep_id_foreign` (`resep_id`),
  KEY `detail_resep_obat_id_foreign` (`obat_id`),
  CONSTRAINT `detail_resep_obat_id_foreign` FOREIGN KEY (`obat_id`) REFERENCES `obat` (`id`),
  CONSTRAINT `detail_resep_resep_id_foreign` FOREIGN KEY (`resep_id`) REFERENCES `resep` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detail_resep`
--

LOCK TABLES `detail_resep` WRITE;
/*!40000 ALTER TABLE `detail_resep` DISABLE KEYS */;
/*!40000 ALTER TABLE `detail_resep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `diagnosa`
--

DROP TABLE IF EXISTS `diagnosa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `diagnosa` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kunjungan_id` bigint(20) unsigned NOT NULL,
  `kode_icd` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Kode ICD-10',
  `nama_diagnosa` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe` enum('utama','sekunder') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'utama',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `diagnosa_kunjungan_id_foreign` (`kunjungan_id`),
  CONSTRAINT `diagnosa_kunjungan_id_foreign` FOREIGN KEY (`kunjungan_id`) REFERENCES `kunjungan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `diagnosa`
--

LOCK TABLES `diagnosa` WRITE;
/*!40000 ALTER TABLE `diagnosa` DISABLE KEYS */;
/*!40000 ALTER TABLE `diagnosa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `dokter`
--

DROP TABLE IF EXISTS `dokter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `dokter` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `poli_id` bigint(20) unsigned DEFAULT NULL,
  `nip` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `spesialisasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dokter_nip_unique` (`nip`),
  KEY `dokter_user_id_foreign` (`user_id`),
  KEY `dokter_poli_id_foreign` (`poli_id`),
  CONSTRAINT `dokter_poli_id_foreign` FOREIGN KEY (`poli_id`) REFERENCES `poli` (`id`) ON DELETE SET NULL,
  CONSTRAINT `dokter_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dokter`
--

LOCK TABLES `dokter` WRITE;
/*!40000 ALTER TABLE `dokter` DISABLE KEYS */;
INSERT INTO `dokter` VALUES (1,1,1,'NIP001','dr. Budi Santoso','Dokter Umum',NULL,1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(2,2,1,'NIP002','dr. Ratna Wulandari','Dokter Umum',NULL,1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(3,3,2,'NIP003','drg. Siti Rahayu','Dokter Gigi',NULL,1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(4,4,2,'NIP004','drg. Hendra Kusuma','Dokter Gigi',NULL,1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(5,5,3,'NIP005','dr. Ahmad Fauzi, Sp.A','Spesialis Anak',NULL,1,'2026-05-24 20:53:28','2026-05-24 20:53:28'),(6,6,4,'NIP006','dr. Maria Dewi, Sp.OG','Spesialis Obstetri & Ginekologi',NULL,1,'2026-05-24 20:53:28','2026-05-24 20:53:28'),(7,7,5,'NIP007','dr. Eko Prasetyo, Sp.M','Spesialis Mata',NULL,1,'2026-05-24 20:53:28','2026-05-24 20:53:28'),(8,8,6,'NIP008','dr. Dewi Lestari, Sp.THT','Spesialis THT',NULL,1,'2026-05-24 20:53:28','2026-05-24 20:53:28');
/*!40000 ALTER TABLE `dokter` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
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
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `kunjungan`
--

DROP TABLE IF EXISTS `kunjungan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `kunjungan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `no_kunjungan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nomor antrian / registrasi',
  `pasien_id` bigint(20) unsigned NOT NULL,
  `dokter_id` bigint(20) unsigned DEFAULT NULL,
  `poli_id` bigint(20) unsigned DEFAULT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `tipe` enum('rawat_jalan','rawat_inap','ugd') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rawat_jalan',
  `status` enum('menunggu','dipanggil','dalam_pemeriksaan','selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `keluhan_utama` text COLLATE utf8mb4_unicode_ci,
  `cara_bayar` enum('umum','bpjs','asuransi','gratis') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'umum',
  `no_asuransi` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kunjungan_no_kunjungan_unique` (`no_kunjungan`),
  KEY `kunjungan_pasien_id_foreign` (`pasien_id`),
  KEY `kunjungan_dokter_id_foreign` (`dokter_id`),
  KEY `kunjungan_poli_id_foreign` (`poli_id`),
  KEY `kunjungan_tanggal_kunjungan_index` (`tanggal_kunjungan`),
  KEY `kunjungan_status_index` (`status`),
  KEY `kunjungan_tanggal_kunjungan_status_index` (`tanggal_kunjungan`,`status`),
  CONSTRAINT `kunjungan_dokter_id_foreign` FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`) ON DELETE SET NULL,
  CONSTRAINT `kunjungan_pasien_id_foreign` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kunjungan_poli_id_foreign` FOREIGN KEY (`poli_id`) REFERENCES `poli` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kunjungan`
--

LOCK TABLES `kunjungan` WRITE;
/*!40000 ALTER TABLE `kunjungan` DISABLE KEYS */;
INSERT INTO `kunjungan` VALUES (1,'KJG202605250001',1,4,2,'2026-05-25','rawat_jalan','dalam_pemeriksaan',NULL,'bpjs',NULL,'2026-05-24 20:57:46','2026-05-24 21:28:40');
/*!40000 ALTER TABLE `kunjungan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_05_25_000001_add_role_to_users_table',2),(5,'2026_05_25_000002_create_poli_table',2),(6,'2026_05_25_000003_create_dokter_table',2),(7,'2026_05_25_000004_create_pasien_table',2),(8,'2026_05_25_000005_create_kunjungan_table',2),(9,'2026_05_25_000006_create_asesmen_table',2),(10,'2026_05_25_000007_create_diagnosa_table',2),(11,'2026_05_25_000008_create_obat_table',2),(12,'2026_05_25_000009_create_resep_table',2),(13,'2026_05_25_000010_create_tagihan_table',2),(14,'2026_05_25_000011_add_diagnosis_tindakan_to_asesmen_table',3),(15,'2026_05_25_000012_add_indexes_to_kunjungan_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `obat`
--

DROP TABLE IF EXISTS `obat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `obat` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode_obat` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `generik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama generik / kandungan',
  `satuan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'tablet, kapsul, botol, dll',
  `kategori` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'antibiotik, analgesik, dll',
  `stok` int(10) unsigned NOT NULL DEFAULT '0',
  `stok_minimum` int(10) unsigned NOT NULL DEFAULT '10',
  `harga_beli` decimal(12,2) NOT NULL DEFAULT '0.00',
  `harga_jual` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tanggal_kadaluarsa` date DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `obat_kode_obat_unique` (`kode_obat`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `obat`
--

LOCK TABLES `obat` WRITE;
/*!40000 ALTER TABLE `obat` DISABLE KEYS */;
/*!40000 ALTER TABLE `obat` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pasien`
--

DROP TABLE IF EXISTS `pasien`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pasien` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `no_rm` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Nomor Rekam Medis',
  `nik` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nomor Induk Kependudukan',
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `golongan_darah` enum('A','B','AB','O','tidak_diketahui') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_diketahui',
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `agama` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_pernikahan` enum('belum_kawin','kawin','cerai_hidup','cerai_mati') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_penjamin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nama penanggung jawab / keluarga darurat',
  `no_telepon_penjamin` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_bpjs` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pasien_no_rm_unique` (`no_rm`),
  UNIQUE KEY `pasien_nik_unique` (`nik`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pasien`
--

LOCK TABLES `pasien` WRITE;
/*!40000 ALTER TABLE `pasien` DISABLE KEYS */;
INSERT INTO `pasien` VALUES (1,'RM000001',NULL,'yazid kurnia ramadhan',NULL,'1999-01-10','L','tidak_diketahui','Pekenbaru jalan manunggal','082039802983',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-05-24 20:57:46','2026-05-24 20:57:46',NULL);
/*!40000 ALTER TABLE `pasien` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
-- Table structure for table `poli`
--

DROP TABLE IF EXISTS `poli`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `poli` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `poli_kode_unique` (`kode`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `poli`
--

LOCK TABLES `poli` WRITE;
/*!40000 ALTER TABLE `poli` DISABLE KEYS */;
INSERT INTO `poli` VALUES (1,'UMUM','Poli Umum','Pelayanan kesehatan umum',1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(2,'GIGI','Poli Gigi','Pelayanan kesehatan gigi dan mulut',1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(3,'ANAK','Poli Anak','Pelayanan kesehatan anak',1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(4,'KANDUNG','Poli Kandungan','Pelayanan kesehatan kandungan',1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(5,'MATA','Poli Mata','Pelayanan kesehatan mata',1,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(6,'THT','Poli THT','Telinga, hidung, dan tenggorokan',1,'2026-05-24 20:53:27','2026-05-24 20:53:27');
/*!40000 ALTER TABLE `poli` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resep`
--

DROP TABLE IF EXISTS `resep`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `resep` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kunjungan_id` bigint(20) unsigned NOT NULL,
  `status` enum('menunggu','diproses','selesai','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `catatan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `resep_kunjungan_id_foreign` (`kunjungan_id`),
  CONSTRAINT `resep_kunjungan_id_foreign` FOREIGN KEY (`kunjungan_id`) REFERENCES `kunjungan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resep`
--

LOCK TABLES `resep` WRITE;
/*!40000 ALTER TABLE `resep` DISABLE KEYS */;
/*!40000 ALTER TABLE `resep` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `sessions` VALUES ('ZXfDMmy2VRmTwQHXqTcEJRiH4N2jqn2EFxbbyqVf',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiNWgzNXo3YlEyRTNIejZhdjhDcVJBSzZYMXdPOGppYm1VM0ExTTl3biI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wYXNpZW4vMS9yaXdheWF0LWFzZXNtZW4iO3M6NToicm91dGUiO3M6MTU6ImFzZXNtZW4ucml3YXlhdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1779683325);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tagihan`
--

DROP TABLE IF EXISTS `tagihan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tagihan` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kunjungan_id` bigint(20) unsigned NOT NULL,
  `no_tagihan` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya_konsultasi` decimal(12,2) NOT NULL DEFAULT '0.00',
  `biaya_obat` decimal(12,2) NOT NULL DEFAULT '0.00',
  `biaya_tindakan` decimal(12,2) NOT NULL DEFAULT '0.00',
  `diskon` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('belum_bayar','lunas','sebagian') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `metode_bayar` enum('tunai','transfer','bpjs','asuransi') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dibayar_pada` timestamp NULL DEFAULT NULL,
  `kasir_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tagihan_kunjungan_id_unique` (`kunjungan_id`),
  UNIQUE KEY `tagihan_no_tagihan_unique` (`no_tagihan`),
  KEY `tagihan_kasir_id_foreign` (`kasir_id`),
  CONSTRAINT `tagihan_kasir_id_foreign` FOREIGN KEY (`kasir_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `tagihan_kunjungan_id_foreign` FOREIGN KEY (`kunjungan_id`) REFERENCES `kunjungan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tagihan`
--

LOCK TABLES `tagihan` WRITE;
/*!40000 ALTER TABLE `tagihan` DISABLE KEYS */;
/*!40000 ALTER TABLE `tagihan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','dokter','perawat','apoteker','kasir') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'perawat',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'dr. Budi Santoso','dr_budi_santoso@klinik.com','dokter',NULL,'$2y$12$ZdpYSF2q7pjWmx9t4S8Dfe21bl3SEAkLL5YhvdvlGxIsaNyShT0Fu',NULL,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(2,'dr. Ratna Wulandari','dr_ratna_wulandari@klinik.com','dokter',NULL,'$2y$12$ci6./pont6XKQO14d8qrv.snLc4eN2Q1mk98o7PE4yRGRGZuRKgzS',NULL,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(3,'drg. Siti Rahayu','drg_siti_rahayu@klinik.com','dokter',NULL,'$2y$12$9S6qUsgzlemAybpiAer3/uU2OstQ0WasNyeAkl9RUmzMGBHArbJv2',NULL,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(4,'drg. Hendra Kusuma','drg_hendra_kusuma@klinik.com','dokter',NULL,'$2y$12$ommAWNFeVfDvLwaefLjKg.gGGllSOCo2r/.66/52N7FNtOkCMenxe',NULL,'2026-05-24 20:53:27','2026-05-24 20:53:27'),(5,'dr. Ahmad Fauzi, Sp.A','dr_ahmad_fauzi_spa@klinik.com','dokter',NULL,'$2y$12$iVaGT9YW97MhqbffN5OJZOIKq0v5YNryaXvJjBf0kZ4gHQ3EAETdm',NULL,'2026-05-24 20:53:28','2026-05-24 20:53:28'),(6,'dr. Maria Dewi, Sp.OG','dr_maria_dewi_spog@klinik.com','dokter',NULL,'$2y$12$b7JDX6KiXS04CaE6Vg10S.KBwXI8m2.zRKNvfy01.Jjq3t7xCiXb.',NULL,'2026-05-24 20:53:28','2026-05-24 20:53:28'),(7,'dr. Eko Prasetyo, Sp.M','dr_eko_prasetyo_spm@klinik.com','dokter',NULL,'$2y$12$/9FZwZKwv7B5/59r4vTPQuEQEiVM1pfx5oEKWNkKwrj6Ob9CZw8GO',NULL,'2026-05-24 20:53:28','2026-05-24 20:53:28'),(8,'dr. Dewi Lestari, Sp.THT','dr_dewi_lestari_sptht@klinik.com','dokter',NULL,'$2y$12$jCdj4rVSgcYuYFBKRr3Piu6.lx97rCHMg41zSEaB9omS1uhoR5qr.',NULL,'2026-05-24 20:53:28','2026-05-24 20:53:28');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-25 11:52:31
