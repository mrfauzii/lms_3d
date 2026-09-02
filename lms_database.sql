-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: localhost    Database: lms
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.4

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `ar_asset_views`
--

DROP TABLE IF EXISTS `ar_asset_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ar_asset_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `ar_asset_id` bigint unsigned NOT NULL,
  `interaction_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'view',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `ar_asset_views_user_id_ar_asset_id_interaction_type_unique` (`user_id`,`ar_asset_id`,`interaction_type`),
  KEY `ar_asset_views_ar_asset_id_foreign` (`ar_asset_id`),
  CONSTRAINT `ar_asset_views_ar_asset_id_foreign` FOREIGN KEY (`ar_asset_id`) REFERENCES `ar_assets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `ar_asset_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ar_asset_views`
--

LOCK TABLES `ar_asset_views` WRITE;
/*!40000 ALTER TABLE `ar_asset_views` DISABLE KEYS */;
INSERT INTO `ar_asset_views` VALUES (1,4,1,'preview_3d','2026-08-25 21:57:12','2026-08-25 21:57:12'),(2,4,1,'ar_scan','2026-08-25 21:58:09','2026-08-25 21:58:09'),(3,4,3,'ar_scan','2026-08-25 23:02:02','2026-08-25 23:02:02'),(4,4,4,'ar_scan','2026-08-25 23:25:11','2026-08-25 23:25:11'),(5,4,4,'preview_3d','2026-08-25 23:27:44','2026-08-25 23:27:44'),(6,4,1,'preview_marker','2026-08-26 21:03:00','2026-08-26 21:03:00'),(7,4,3,'preview_marker','2026-08-26 21:08:38','2026-08-26 21:08:38'),(8,4,4,'preview_marker','2026-08-26 21:14:46','2026-08-26 21:14:46');
/*!40000 ALTER TABLE `ar_asset_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ar_assets`
--

DROP TABLE IF EXISTS `ar_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ar_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Mesin',
  `marker_image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pattern_file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `visibility` enum('private','shared') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'shared',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ar_assets_user_id_foreign` (`user_id`),
  CONSTRAINT `ar_assets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ar_assets`
--

LOCK TABLES `ar_assets` WRITE;
/*!40000 ALTER TABLE `ar_assets` DISABLE KEYS */;
INSERT INTO `ar_assets` VALUES (1,2,'Gear Box System','Model 3D transmisi roda gigi otomatis untuk simulasi perbandingan rasio kecepatan.','Transmisi','ar_assets/markers/Cf6FwtbTGaayCCd9qVIneThm4oLVI655oLNCOUGf.png','ar_assets/patterns/aZptKURFg2gETw5ByG4juHrurVnPo5lK7BUwaDnn.txt','ar_assets/models/DwtqN8Kg1JsDcMOijxmuwWfLT02cGfhp07DAE7vd.glb','shared','2026-08-24 01:06:37','2026-08-25 23:56:40'),(2,3,'Bearing Assembly','Model 3D bantalan peluru (ball bearing) untuk mengurangi gesekan poros transmisi.','Komponen','ar_assets/markers/9rrmPLhlFCaKhWKjZpjwBZNRf4qF4pTbzvHFgv2e.png','ar_assets/patterns/1L6wvQoT92S50MKSZXiAcg7WUn4VZ1fHxMSWsZYP.txt','ar_assets/models/Ws3ZTUBxCg3hNXh65aqckeniakgFHDuU8IJ9cPHj.glb','shared','2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,2,'Piston Engine 4-Stroke','Model 3D piston mesin 4 langkah dengan animasi pergerakan silinder.','Mesin','ar_assets/markers/8UUB6JfEmhQa2cjWlA8LJB1uKB48TqaHJpyVnjNB.png','ar_assets/patterns/ZXpgJCLXlo0JAbjAi5gqv7ChA10M9whAe2gIkitz.txt','ar_assets/models/dIxDFDsR4CkZV9DcjIleBebLhWeXgyjU2BMfvqMC.glb','shared','2026-08-24 01:06:37','2026-08-25 23:01:02'),(4,2,'Jet','Jet','Mesin','ar_assets/markers/I4baJ0QwHEhJ5iWhzE5wy2eWtUbprFJWyFVDDNbs.png','ar_assets/patterns/NKB9uqRWcCVCSL9T9tpjHLPdGaOgADS1eTGdoMPi.txt','ar_assets/models/YSTauk3WYJHolYry9w4ydgWecljkiURSwqGktibL.glb','shared','2026-08-25 23:23:48','2026-08-25 23:23:48');
/*!40000 ALTER TABLE `ar_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assignment_submissions`
--

DROP TABLE IF EXISTS `assignment_submissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assignment_submissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `assignment_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `submission_type` enum('pdf','text') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pdf',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci,
  `score` int DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `assignment_submissions_assignment_id_user_id_unique` (`assignment_id`,`user_id`),
  KEY `assignment_submissions_user_id_foreign` (`user_id`),
  CONSTRAINT `assignment_submissions_assignment_id_foreign` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `assignment_submissions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignment_submissions`
--

LOCK TABLES `assignment_submissions` WRITE;
/*!40000 ALTER TABLE `assignment_submissions` DISABLE KEYS */;
/*!40000 ALTER TABLE `assignment_submissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `assignments`
--

DROP TABLE IF EXISTS `assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_meeting_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deadline` datetime NOT NULL,
  `max_score` int NOT NULL DEFAULT '100',
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assignments_course_meeting_id_foreign` (`course_meeting_id`),
  CONSTRAINT `assignments_course_meeting_id_foreign` FOREIGN KEY (`course_meeting_id`) REFERENCES `course_meetings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignments`
--

LOCK TABLES `assignments` WRITE;
/*!40000 ALTER TABLE `assignments` DISABLE KEYS */;
INSERT INTO `assignments` VALUES (1,1,'Tugas 1: Identifikasi Komponen Mesin','Buat ringkasan mengenai jenis-jenis roda gigi dan fungsinya. Unggah file jawaban berupa PDF.',NULL,NULL,'2026-08-31 08:06:37',100,'published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,17,'Tugas 1: Identifikasi Komponen Mesin','Buat ringkasan mengenai jenis-jenis roda gigi dan fungsinya. Unggah file jawaban berupa PDF.',NULL,NULL,'2026-08-31 08:06:37',100,'published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,33,'Tugas 1: Identifikasi Komponen Mesin','Buat ringkasan mengenai jenis-jenis roda gigi dan fungsinya. Unggah file jawaban berupa PDF.',NULL,NULL,'2026-08-31 08:06:38',100,'published','2026-08-24 01:06:38','2026-08-24 01:06:38');
/*!40000 ALTER TABLE `assignments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_records`
--

DROP TABLE IF EXISTS `attendance_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `attendance_session_id` bigint unsigned NOT NULL,
  `student_id` bigint unsigned NOT NULL,
  `status` enum('hadir','izin','sakit','alpha') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'alpha',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendance_records_attendance_session_id_student_id_unique` (`attendance_session_id`,`student_id`),
  KEY `attendance_records_student_id_foreign` (`student_id`),
  CONSTRAINT `attendance_records_attendance_session_id_foreign` FOREIGN KEY (`attendance_session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_records_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_records`
--

LOCK TABLES `attendance_records` WRITE;
/*!40000 ALTER TABLE `attendance_records` DISABLE KEYS */;
INSERT INTO `attendance_records` VALUES (1,1,4,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,1,5,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,1,6,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(4,1,7,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(5,1,8,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(6,2,4,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(7,2,5,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(8,2,6,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(9,2,7,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(10,2,8,'hadir',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(11,3,4,'hadir',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(12,3,5,'hadir',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(13,3,6,'hadir',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(14,3,7,'hadir',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(15,3,8,'hadir',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(16,4,4,'hadir',NULL,'2026-08-31 20:36:08','2026-08-31 20:36:08'),(17,4,5,'hadir',NULL,'2026-08-31 20:36:08','2026-08-31 20:36:08'),(18,4,6,'hadir',NULL,'2026-08-31 20:36:08','2026-08-31 20:36:08'),(19,4,7,'hadir',NULL,'2026-08-31 20:36:08','2026-08-31 20:36:08'),(20,4,8,'hadir',NULL,'2026-08-31 20:36:08','2026-08-31 20:36:08'),(21,4,9,'hadir',NULL,'2026-08-31 20:36:08','2026-08-31 20:36:08');
/*!40000 ALTER TABLE `attendance_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `attendance_sessions`
--

DROP TABLE IF EXISTS `attendance_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendance_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_meeting_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Presensi Pertemuan',
  `is_open` tinyint(1) NOT NULL DEFAULT '1',
  `opened_at` timestamp NULL DEFAULT NULL,
  `closed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attendance_sessions_course_meeting_id_foreign` (`course_meeting_id`),
  CONSTRAINT `attendance_sessions_course_meeting_id_foreign` FOREIGN KEY (`course_meeting_id`) REFERENCES `course_meetings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendance_sessions`
--

LOCK TABLES `attendance_sessions` WRITE;
/*!40000 ALTER TABLE `attendance_sessions` DISABLE KEYS */;
INSERT INTO `attendance_sessions` VALUES (1,1,'Presensi Pertemuan 1',1,'2026-08-24 01:06:37',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,17,'Presensi Pertemuan 1',1,'2026-08-24 01:06:37',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,33,'Presensi Pertemuan 1',1,'2026-08-24 01:06:38',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(4,4,'Presensi Pertemuan 4',0,'2026-08-31 20:36:08','2026-08-31 20:36:34','2026-08-31 20:36:08','2026-08-31 20:36:34');
/*!40000 ALTER TABLE `attendance_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `calendar_events`
--

DROP TABLE IF EXISTS `calendar_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `calendar_events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `color_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Primary',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `calendar_events_user_id_foreign` (`user_id`),
  CONSTRAINT `calendar_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `calendar_events`
--

LOCK TABLES `calendar_events` WRITE;
/*!40000 ALTER TABLE `calendar_events` DISABLE KEYS */;
/*!40000 ALTER TABLE `calendar_events` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_meetings`
--

DROP TABLE IF EXISTS `course_meetings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_meetings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `meeting_number` tinyint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_pretest_required` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_meetings_course_id_meeting_number_unique` (`course_id`,`meeting_number`),
  CONSTRAINT `course_meetings_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_meetings`
--

LOCK TABLES `course_meetings` WRITE;
/*!40000 ALTER TABLE `course_meetings` DISABLE KEYS */;
INSERT INTO `course_meetings` VALUES (1,1,1,'Pengenalan Konsep Dasar Teknik Mesin','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 1.',1,'2026-08-24 01:06:37','2026-09-01 21:10:27'),(2,1,2,'Sistem Transmisi Roda Gigi & Shaft','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 2.',0,'2026-08-24 01:06:37','2026-09-01 21:10:27'),(3,1,3,'Mekanika Elemen Mesin & Bearing','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 3.',0,'2026-08-24 01:06:37','2026-09-01 21:10:27'),(4,1,4,'Prinsip Piston & Kinematika Engkol','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 4.',0,'2026-08-24 01:06:37','2026-09-01 21:10:27'),(5,1,5,'Topik & Pembahasan Ke-5','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 5.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(6,1,6,'Topik & Pembahasan Ke-6','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 6.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(7,1,7,'Topik & Pembahasan Ke-7','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 7.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(8,1,8,'Topik & Pembahasan Ke-8','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 8.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(9,1,9,'Topik & Pembahasan Ke-9','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 9.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(10,1,10,'Topik & Pembahasan Ke-10','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 10.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(11,1,11,'Topik & Pembahasan Ke-11','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 11.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(12,1,12,'Topik & Pembahasan Ke-12','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 12.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(13,1,13,'Topik & Pembahasan Ke-13','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 13.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(14,1,14,'Topik & Pembahasan Ke-14','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 14.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(15,1,15,'Topik & Pembahasan Ke-15','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 15.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(16,1,16,'Topik & Pembahasan Ke-16','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 16.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(17,2,1,'Pengenalan Sistem & Konsep Dasar Teknik Mesin','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 1.',1,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(18,2,2,'Sistem Transmisi Roda Gigi & Shaft','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 2.',0,'2026-08-24 01:06:37','2026-09-01 19:41:59'),(19,2,3,'Mekanika Elemen Mesin & Bearing','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 3.',0,'2026-08-24 01:06:37','2026-09-01 19:41:59'),(20,2,4,'Prinsip Piston & Kinematika Engkol','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 4.',0,'2026-08-24 01:06:37','2026-09-01 19:41:59'),(21,2,5,'Topik & Pembahasan Ke-5','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 5.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(22,2,6,'Topik & Pembahasan Ke-6','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 6.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(23,2,7,'Topik & Pembahasan Ke-7','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 7.',0,'2026-08-24 01:06:37','2026-09-02 08:36:13'),(24,2,8,'Topik & Pembahasan Ke-8','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 8.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(25,2,9,'Topik & Pembahasan Ke-9','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 9.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(26,2,10,'Topik & Pembahasan Ke-10','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 10.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(27,2,11,'Topik & Pembahasan Ke-11','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 11.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(28,2,12,'Topik & Pembahasan Ke-12','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 12.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(29,2,13,'Topik & Pembahasan Ke-13','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 13.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(30,2,14,'Topik & Pembahasan Ke-14','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 14.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(31,2,15,'Topik & Pembahasan Ke-15','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 15.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(32,2,16,'Topik & Pembahasan Ke-16','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 16.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(33,3,1,'Pengenalan Sistem & Konsep Dasar Teknik Mesin','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 1.',1,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(34,3,2,'Sistem Transmisi Roda Gigi & Shaft','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 2.',0,'2026-08-24 01:06:38','2026-09-01 19:41:59'),(35,3,3,'Mekanika Elemen Mesin & Bearing','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 3.',0,'2026-08-24 01:06:38','2026-09-01 19:41:59'),(36,3,4,'Prinsip Piston & Kinematika Engkol','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 4.',0,'2026-08-24 01:06:38','2026-09-01 19:41:59'),(37,3,5,'Topik & Pembahasan Ke-5','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 5.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(38,3,6,'Topik & Pembahasan Ke-6','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 6.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(39,3,7,'Topik & Pembahasan Ke-7','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 7.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(40,3,8,'Topik & Pembahasan Ke-8','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 8.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(41,3,9,'Topik & Pembahasan Ke-9','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 9.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(42,3,10,'Topik & Pembahasan Ke-10','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 10.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(43,3,11,'Topik & Pembahasan Ke-11','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 11.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(44,3,12,'Topik & Pembahasan Ke-12','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 12.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(45,3,13,'Topik & Pembahasan Ke-13','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 13.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(46,3,14,'Topik & Pembahasan Ke-14','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 14.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(47,3,15,'Topik & Pembahasan Ke-15','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 15.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13'),(48,3,16,'Topik & Pembahasan Ke-16','Modul dan aktivitas pembelajaran interaktif untuk Pertemuan 16.',0,'2026-08-24 01:06:38','2026-09-02 08:36:13');
/*!40000 ALTER TABLE `course_meetings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_teachers`
--

DROP TABLE IF EXISTS `course_teachers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_teachers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'co_teacher',
  `permissions` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_teachers_course_id_user_id_unique` (`course_id`,`user_id`),
  KEY `course_teachers_user_id_foreign` (`user_id`),
  CONSTRAINT `course_teachers_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_teachers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_teachers`
--

LOCK TABLES `course_teachers` WRITE;
/*!40000 ALTER TABLE `course_teachers` DISABLE KEYS */;
INSERT INTO `course_teachers` VALUES (1,1,3,'anggota','{\"grade_quiz\": true, \"manage_bank\": true, \"manage_quiz\": true, \"review_questions\": true}','2026-08-24 01:06:37','2026-08-31 23:02:17'),(3,3,3,'anggota','{\"grade_quiz\": true, \"manage_bank\": true, \"manage_quiz\": true, \"review_questions\": true}','2026-08-24 01:06:38','2026-08-31 23:02:17');
/*!40000 ALTER TABLE `course_teachers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `course_user`
--

DROP TABLE IF EXISTS `course_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `course_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'eksperimen',
  `course_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_user_user_id_course_id_unique` (`user_id`,`course_id`),
  KEY `course_user_course_id_foreign` (`course_id`),
  CONSTRAINT `course_user_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `course_user`
--

LOCK TABLES `course_user` WRITE;
/*!40000 ALTER TABLE `course_user` DISABLE KEYS */;
INSERT INTO `course_user` VALUES (1,4,'eksperimen',1,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,5,'kontrol',1,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,6,'eksperimen',1,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(4,7,'kontrol',1,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(5,8,'eksperimen',1,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(6,4,'eksperimen',2,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(7,5,'eksperimen',2,'2026-08-24 01:06:37','2026-08-27 23:19:13'),(8,6,'eksperimen',2,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(9,7,'kontrol',2,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(10,8,'eksperimen',2,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(11,4,'eksperimen',3,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(12,5,'kontrol',3,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(13,6,'eksperimen',3,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(14,7,'kontrol',3,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(15,8,'eksperimen',3,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(16,9,'eksperimen',3,'2026-08-26 20:20:43','2026-08-26 20:20:43'),(17,9,'eksperimen',1,'2026-08-26 20:20:52','2026-08-26 20:20:52'),(18,9,'kontrol',2,'2026-08-26 20:21:02','2026-08-27 23:19:06');
/*!40000 ALTER TABLE `course_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `courses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `teacher_id` bigint unsigned NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester_level` int NOT NULL,
  `sks` int NOT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_term` enum('ganjil','genap') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ganjil',
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_code_unique` (`code`),
  KEY `courses_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `courses_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `courses`
--

LOCK TABLES `courses` WRITE;
/*!40000 ALTER TABLE `courses` DISABLE KEYS */;
INSERT INTO `courses` VALUES (1,2,'TMS101','Teknik Mesin Dasar',1,3,'2026/2027','ganjil','Pengenalan prinsip dasar ilmu teknik mesin, hukum termodinamika, mekanika fluida, serta analisis elemen mesin.','published',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,3,'TMS202','Sistem Transmisi',3,3,'2026/2027','ganjil','Studi mendalam mengenai mekanisme transmisi daya, roda gigi, poros, pasak, dan kopling mekanis.','published',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,2,'TMS303','Termodinamika Teknik',5,4,'2026/2027','genap','Analisis siklus energi, hukum termodinamika I dan II, serta perpindahan panas pada sistem mesin.','published',NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38');
/*!40000 ALTER TABLE `courses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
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
-- Table structure for table `material_ar_assets`
--

DROP TABLE IF EXISTS `material_ar_assets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_ar_assets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `material_id` bigint unsigned NOT NULL,
  `ar_asset_id` bigint unsigned NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `material_ar_assets_material_id_ar_asset_id_unique` (`material_id`,`ar_asset_id`),
  KEY `material_ar_assets_ar_asset_id_foreign` (`ar_asset_id`),
  CONSTRAINT `material_ar_assets_ar_asset_id_foreign` FOREIGN KEY (`ar_asset_id`) REFERENCES `ar_assets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `material_ar_assets_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `material_ar_assets`
--

LOCK TABLES `material_ar_assets` WRITE;
/*!40000 ALTER TABLE `material_ar_assets` DISABLE KEYS */;
INSERT INTO `material_ar_assets` VALUES (1,1,1,NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,2,1,NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,2,2,NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(5,4,1,NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(6,4,2,NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(7,5,1,NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(8,6,1,NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(9,6,2,NULL,'2026-08-24 01:06:38','2026-08-24 01:06:38'),(10,3,3,NULL,'2026-08-25 23:01:34','2026-08-25 23:01:34'),(11,3,4,NULL,'2026-08-25 23:24:51','2026-08-25 23:24:51');
/*!40000 ALTER TABLE `material_ar_assets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `material_views`
--

DROP TABLE IF EXISTS `material_views`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `material_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `material_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `material_views_user_id_material_id_unique` (`user_id`,`material_id`),
  KEY `material_views_material_id_foreign` (`material_id`),
  CONSTRAINT `material_views_material_id_foreign` FOREIGN KEY (`material_id`) REFERENCES `materials` (`id`) ON DELETE CASCADE,
  CONSTRAINT `material_views_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `material_views`
--

LOCK TABLES `material_views` WRITE;
/*!40000 ALTER TABLE `material_views` DISABLE KEYS */;
INSERT INTO `material_views` VALUES (1,4,3,'2026-08-25 21:57:07','2026-08-25 21:57:07'),(2,4,2,'2026-08-27 01:06:20','2026-08-27 01:06:20'),(3,4,5,'2026-08-27 19:41:20','2026-08-27 19:41:20'),(4,4,4,'2026-08-30 03:32:55','2026-08-30 03:32:55'),(5,4,6,'2026-08-30 03:46:27','2026-08-30 03:46:27'),(6,4,7,'2026-08-30 03:49:16','2026-08-30 03:49:16'),(7,4,8,'2026-08-30 19:36:56','2026-08-30 19:36:56'),(8,4,1,'2026-09-01 21:09:29','2026-09-01 21:09:29');
/*!40000 ALTER TABLE `material_views` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materials`
--

DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_meeting_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned NOT NULL DEFAULT '0',
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `materials_course_meeting_id_foreign` (`course_meeting_id`),
  CONSTRAINT `materials_course_meeting_id_foreign` FOREIGN KEY (`course_meeting_id`) REFERENCES `course_meetings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materials`
--

LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
INSERT INTO `materials` VALUES (1,1,'Slide Modul 1: Pengenalan Komponen Mesin','Materi pendukung pengenalan transmisi mekanis dan elemen dasar.',NULL,'modul1_pengenalan.pdf','pdf',1024500,'published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(2,2,'Panduan Simulasi AR Gear Box','Petunjuk pemindaian marker dan inspeksi model 3D Gearbox.',NULL,'panduan_ar_gearbox.pdf','pdf',2048000,'published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(3,17,'Slide Modul 1: Pengenalan Komponen Mesin','Materi pendukung pengenalan transmisi mekanis dan elemen dasar.',NULL,'modul1_pengenalan.pdf','pdf',1024500,'published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(4,18,'Panduan Simulasi AR Gear Box','Petunjuk pemindaian marker dan inspeksi model 3D Gearbox.',NULL,'panduan_ar_gearbox.pdf','pdf',2048000,'published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(5,33,'Slide Modul 1: Pengenalan Komponen Mesin','Materi pendukung pengenalan transmisi mekanis dan elemen dasar.',NULL,'modul1_pengenalan.pdf','pdf',1024500,'published','2026-08-24 01:06:38','2026-08-24 01:06:38'),(6,34,'Panduan Simulasi AR Gear Box','Petunjuk pemindaian marker dan inspeksi model 3D Gearbox.',NULL,'panduan_ar_gearbox.pdf','pdf',2048000,'published','2026-08-24 01:06:38','2026-08-24 01:06:38'),(7,4,'Komponen Dasar Mesin','<h3>Komponen Dasar Mesin</h3><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Piston</strong>: Silinder logam yang bergerak naik turun di dalam silinder mesin untuk menerima tekanan pembakaran.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Poros Engkol (Crankshaft)</strong>: Mengubah gerakan naik turun piston menjadi gerakan berputar.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Katup (Valve)</strong>: Jalur masuk campuran udara-bahan bakar dan jalur keluar gas sisa pembakaran.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Busi</strong>: Pemercik api untuk membakar campuran udara dan bahan bakar di ruang bakar. [<a href=\"https://www.suzuki.co.id/tips-trik/memahami-dan-mengenal-bagaimana-cara-kerja-mesin-mobil?pages=all\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://www.youtube.com/watch?v=JB2Mnt6ZiNI&amp;t=32\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>]</li></ol><p><br></p><p>Prinsip Kerja Mesin 4 Langkah (4 Tak)</p><p>Mesin 4 tak menyelesaikan satu siklus pembakaran melalui empat tahapan kerja: [<a href=\"https://orient.co.id/blogs/blog/pengertian-mesin-4-tak-dan-cara-kerjanya?srsltid=AfmBOooX5tuM1wKECVjo_8mReLBcX2AWtJDil5YhkzFj_UMR-qEKuwz8\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>]</p><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Langkah Hisap</strong>: Piston bergerak dari atas ke bawah, katup masuk terbuka, udara dan bensin masuk.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Langkah Kompresi</strong>: Piston bergerak dari bawah ke atas, kedua katup tertutup, udara dan bensin ditekan.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Langkah Tenaga</strong>: Busi memercikkan api, terjadi ledakan yang mendorong piston ke bawah dan memutar poros engkol.</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Langkah Buang</strong>: Piston bergerak ke atas, katup buang terbuka, sisa gas pembakaran didorong keluar. [<a href=\"https://www.youtube.com/watch?v=JB2Mnt6ZiNI&amp;t=32\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>]</li></ol><p><br></p>',NULL,NULL,NULL,0,'published','2026-08-30 03:48:50','2026-08-30 03:48:50'),(8,33,'Engine','<p><strong>Piston engine</strong> (mesin piston atau mesin torak) adalah <strong>jenis mesin pembakaran dalam (internal combustion engine) yang mengubah energi panas hasil pembakaran bahan bakar menjadi energi mekanis berupa gerakan putar</strong>. [<a href=\"https://utconnect.unitedtractors.com/news/3b9324e3-4b44-4862-e256-08dd2eff224b\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://id.scribd.com/doc/308587083/Makalah-Piston-Engine\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>]</p><p>Mesin ini menjadi \"jantung\" penggerak utama pada berbagai kendaraan sehari-hari seperti sepeda motor, mobil, alat berat, hingga pesawat terbang generasi awal atau pesawat latih. [<a href=\"https://www.yamaha-motor.co.id/archives/news/blog/2026/03/piston-motor-fungsi-dan-cara-kerja/\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://id.scribd.com/presentation/583954418/Piston-Engine\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>, <a href=\"https://utconnect.unitedtractors.com/news/3b9324e3-4b44-4862-e256-08dd2eff224b\" rel=\"noopener noreferrer\" target=\"_blank\">3</a>, <a href=\"https://id.scribd.com/doc/308587083/Makalah-Piston-Engine\" rel=\"noopener noreferrer\" target=\"_blank\">4</a>]</p><p>Berikut adalah rangkuman materi lengkap mengenai komponen, cara kerja, serta kelebihan dan kekurangan dari piston engine.</p><p><br></p><p><br></p><p>1. Komponen Utama Piston Engine</p><p>Di dalam satu unit rangkaian mesin piston, terdapat beberapa komponen kritikal yang bekerja secara simultan: [<a href=\"https://id.scribd.com/presentation/583954418/Piston-Engine\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>]</p><ol><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Piston (Torak):</strong> Komponen silinder logam yang bergerak naik-turun di dalam ruang bakar. Piston bertugas menerima tekanan ledakan pembakaran. [<a href=\"https://journal.uny.ac.id/index.php/jpvo/article/download/72932/21532\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://utconnect.unitedtractors.com/news/3b9324e3-4b44-4862-e256-08dd2eff224b\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>, <a href=\"https://www.yamaha-motor.co.id/archives/news/blog/2026/03/piston-motor-fungsi-dan-cara-kerja/\" rel=\"noopener noreferrer\" target=\"_blank\">3</a>, <a href=\"https://www.youtube.com/shorts/OtGyIpKn4TM\" rel=\"noopener noreferrer\" target=\"_blank\">4</a>]</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Ring Piston:</strong> Cincin logam yang terpasang pada dinding piston. Biasanya terdiri dari ring kompresi (menahan kebocoran gas) dan ring oli (melumasi dinding silinder). [<a href=\"https://www.facebook.com/imidki/posts/ring-piston-atau-yang-disebut-juga-ring-seher-merupakan-salah-satu-komponen-pent/1031881777313281/\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://journal.uny.ac.id/index.php/jpvo/article/download/72932/21532\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>]</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Connecting Rod (Batang Piston):</strong> Batang besi yang menghubungkan piston dengan poros engkol (<em>crankshaft</em>). Komponen ini meneruskan gerakan naik-turun piston menjadi gaya putar. [<a href=\"https://www.youtube.com/shorts/OtGyIpKn4TM\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://id.scribd.com/doc/308587083/Makalah-Piston-Engine\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>]</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Crankshaft (Poros Engkol):</strong> Mengubah gerakan translasi (naik-turun) piston menjadi gerakan rotasi (berputar) yang menggerakkan roda atau baling-baling. [<a href=\"https://www.yamaha-motor.co.id/archives/news/blog/2026/03/piston-motor-fungsi-dan-cara-kerja/\" rel=\"noopener noreferrer\" target=\"_blank\">1</a>, <a href=\"https://id.scribd.com/doc/308587083/Makalah-Piston-Engine\" rel=\"noopener noreferrer\" target=\"_blank\">2</a>]</li><li data-list=\"bullet\"><span class=\"ql-ui\" contenteditable=\"false\"></span><strong>Cylinder Block &amp; Head (Blok &amp; Kepala Silinder):</strong> Rumah tempat piston bergerak dan lokasi terjadinya proses pembakaran. Di kepala silinder terdapat busi (<em>spark plug</em>) dan katup (<em>valve</em>).</li></ol><p><br></p>',NULL,NULL,NULL,0,'published','2026-08-30 05:26:39','2026-08-30 05:26:39');
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_08_08_000001_add_role_to_users_table',1),(5,'2026_08_08_000002_create_courses_table',1),(6,'2026_08_08_000003_create_course_meetings_table',1),(7,'2026_08_08_000004_create_materials_table',1),(8,'2026_08_08_000005_create_ar_assets_table',1),(9,'2026_08_08_000006_create_material_ar_assets_table',1),(10,'2026_08_08_000007_create_quizzes_table',1),(11,'2026_08_08_000008_create_quiz_questions_table',1),(12,'2026_08_08_000009_create_assignments_table',1),(13,'2026_08_08_000010_create_attendance_tables',1),(14,'2026_08_09_000001_create_course_enrollments_table',1),(15,'2026_08_09_000002_add_is_pretest_required_to_course_meetings_table',1),(16,'2026_08_09_000003_create_quiz_attempts_table',1),(17,'2026_08_09_000004_create_assignment_submissions_table',1),(18,'2026_08_09_000005_add_student_fields_to_users_table',1),(19,'2026_08_12_000001_create_material_and_ar_views_tables',1),(20,'2026_08_14_000001_upgrade_quiz_questions_table',1),(21,'2026_08_14_000002_upgrade_quizzes_table_for_phase2',1),(22,'2026_08_14_000003_create_question_banks_table',1),(23,'2026_08_18_000001_expand_quiz_types',1),(24,'2026_08_20_000001_create_course_teachers_table',1),(25,'2026_08_20_000002_create_question_bank_collections_table',1),(26,'2026_08_20_000003_upgrade_question_banks_for_v2',1),(27,'2026_08_24_000001_simplify_quizzes_and_question_bank',1),(28,'2026_08_28_000001_simplify_question_banks_schema',2),(29,'2026_08_30_000001_create_calendar_events_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
-- Table structure for table `question_banks`
--

DROP TABLE IF EXISTS `question_banks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `question_banks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned NOT NULL,
  `course_meeting_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'single_choice',
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` json DEFAULT NULL,
  `correct_answers` json DEFAULT NULL,
  `explanation` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned DEFAULT NULL,
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `review_notes` text COLLATE utf8mb4_unicode_ci,
  `usage_count` int unsigned NOT NULL DEFAULT '0',
  `difficulty_index` double DEFAULT NULL,
  `discrimination_index` double DEFAULT NULL,
  `tags` json DEFAULT NULL,
  `version` int unsigned NOT NULL DEFAULT '1',
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `question_banks_course_id_foreign` (`course_id`),
  KEY `question_banks_created_by_foreign` (`created_by`),
  KEY `question_banks_reviewed_by_foreign` (`reviewed_by`),
  KEY `question_banks_course_meeting_id_foreign` (`course_meeting_id`),
  CONSTRAINT `question_banks_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `question_banks_course_meeting_id_foreign` FOREIGN KEY (`course_meeting_id`) REFERENCES `course_meetings` (`id`) ON DELETE SET NULL,
  CONSTRAINT `question_banks_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `question_banks_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=148 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `question_banks`
--

LOCK TABLES `question_banks` WRITE;
/*!40000 ALTER TABLE `question_banks` DISABLE KEYS */;
INSERT INTO `question_banks` VALUES (1,1,1,'single_choice','Komponen mekanis yang dirancang khusus untuk mentransmisikan daya putar antar dua poros paralel yang berjarak relatif dekat tanpa slip adalah...','[{\"id\": \"a\", \"text\": \"Roda Gigi Lurus (Spur Gear)\"}, {\"id\": \"b\", \"text\": \"Sabuk V (V-Belt)\"}, {\"id\": \"c\", \"text\": \"Rantai dan Sproket\"}, {\"id\": \"d\", \"text\": \"Bantalan Peluru (Ball Bearing)\"}, {\"id\": \"e\", \"text\": \"Kopling Gesek (Friction Clutch)\"}]','[\"a\"]','Roda gigi lurus (Spur Gear) dirancang khusus untuk mentransmisikan daya dan putaran antar dua poros paralel dengan jarak sumbu yang dekat tanpa slip.',2,NULL,'approved',NULL,42,NULL,NULL,NULL,1,'2026-09-01 20:15:09','2026-08-24 01:06:38','2026-09-01 20:15:09'),(2,1,1,'single_choice','Hukum Termodinamika yang menyatakan bahwa energi tidak dapat diciptakan atau dimusnahkan, tetapi hanya dapat diubah dari satu bentuk ke bentuk lain adalah...','[{\"id\": \"a\", \"text\": \"Hukum Termodinamika Ke-0\"}, {\"id\": \"b\", \"text\": \"Hukum Termodinamika Ke-1 (Hukum Kekekalan Energi)\"}, {\"id\": \"c\", \"text\": \"Hukum Termodinamika Ke-2\"}, {\"id\": \"d\", \"text\": \"Hukum Termodinamika Ke-3\"}, {\"id\": \"e\", \"text\": \"Hukum Pascal\"}]','[\"b\"]','Hukum I Termodinamika merupakan spesifikasi dari Hukum Kekekalan Energi dalam sistem termal.',2,NULL,'approved',NULL,40,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-24 01:06:38','2026-09-01 21:10:27'),(3,1,2,'single_choice','Pada transmisi pasang roda gigi, rasio kecepatan sudut (velocity ratio) berbanding terbalik dengan...','[{\"id\": \"a\", \"text\": \"Jumlah gigi roda gigi yang berpasangan (Z2/Z1)\"}, {\"id\": \"b\", \"text\": \"Modulus elastisitas bahan roda gigi\"}, {\"id\": \"c\", \"text\": \"Panjang total poros penggerak\"}, {\"id\": \"d\", \"text\": \"Suhu oli pelumas dalam rumah roda gigi\"}, {\"id\": \"e\", \"text\": \"Tekanan permukaan saat kontaknya gigi\"}]','[\"a\"]','Rasio putaran N1/N2 = Z2/Z1 (berbanding terbalik dengan jumlah gigi Z pada masing-masing roda gigi).',2,NULL,'approved',NULL,35,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-24 01:06:38','2026-09-01 21:10:27'),(4,1,2,'single_choice','Elemen mesin yang dipasang pada alur di antara poros dan hub roda gigi untuk mencegah rotasi relatif saat mentransmisikan torsi adalah...','[{\"id\": \"a\", \"text\": \"Pasak (Key)\"}, {\"id\": \"b\", \"text\": \"Pegas Spiral\"}, {\"id\": \"c\", \"text\": \"Gasket Silikon\"}, {\"id\": \"d\", \"text\": \"O-Ring Rubber\"}, {\"id\": \"e\", \"text\": \"Baut Tap\"}]','[\"a\"]','Pasak (Key) adalah komponen standar pengikat mekanis yang mentransmisikan torsi dari poros ke hub puli/roda gigi.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 20:58:21','2026-08-24 01:06:38','2026-09-01 20:58:21'),(5,1,3,'single_choice','Fungsi utama penggunaan bantalan (bearing) pada tumpuan poros mesin berputar adalah...','[{\"id\": \"a\", \"text\": \"Meminimalkan gesekan dan menopang beban radial/aksial poros\"}, {\"id\": \"b\", \"text\": \"Menaikkan suhu operasional oli mesin\"}, {\"id\": \"c\", \"text\": \"Menghubungkan dua poros bersilangan secara fleksibel\"}, {\"id\": \"d\", \"text\": \"Menghentikan putaran poros secara mendadak\"}, {\"id\": \"e\", \"text\": \"Menambah tumpuan massa flywheel\"}]','[\"a\"]','Bantalan menumpu poros agar dapat berputar halus tanpa gesekan langsung antar logam.',2,NULL,'approved',NULL,7,NULL,NULL,NULL,1,'2026-09-02 06:24:59','2026-08-24 01:06:38','2026-09-02 06:24:59'),(6,1,3,'single_choice','Sifat oli pelumas yang mengukur ketahanan atau kepekatan cairan pelumas terhadap aliran pada suhu tertentu disebut...','[{\"id\": \"a\", \"text\": \"Viskositas (Viscosity)\"}, {\"id\": \"b\", \"text\": \"Titik Nyala (Flash Point)\"}, {\"id\": \"c\", \"text\": \"Densitas (Density)\"}, {\"id\": \"d\", \"text\": \"Duktilitas (Ductility)\"}, {\"id\": \"e\", \"text\": \"Keretakan (Brittle)\"}]','[\"a\"]','Viskositas adalah ukuran kekentalan fluida pelumas yang menentukan tebal lapisan film pelumas.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-02 06:24:59','2026-08-24 01:06:38','2026-09-02 06:24:59'),(7,1,4,'single_choice','Komponen utama mesin pembakaran dalam yang bertugas mengubah gerak translasi bolak-balik (reciprocating) piston menjadi gerak rotasi putar adalah...','[{\"id\": \"a\", \"text\": \"Poros Engkol (Crankshaft)\"}, {\"id\": \"b\", \"text\": \"Poros Nok (Camshaft)\"}, {\"id\": \"c\", \"text\": \"Batang Torak (Connecting Rod)\"}, {\"id\": \"d\", \"text\": \"Katup Hisap (Intake Valve)\"}, {\"id\": \"e\", \"text\": \"Roda Gila (Flywheel)\"}]','[\"a\"]','Crankshaft (Poros Engkol) mengonversi gaya dorong linear piston lewat batang torak menjadi energi putar pada flywheel.',2,NULL,'approved',NULL,6,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-24 01:06:38','2026-09-01 21:10:27'),(8,1,5,'single_choice','Perbandingan antara perubahan panjang (deformasi) akibat beban tarik terhadap panjang mula-mula benda kerja didefinisikan sebagai...','[{\"id\": \"a\", \"text\": \"Regangan (Strain)\"}, {\"id\": \"b\", \"text\": \"Tegangan Geser (Shear Stress)\"}, {\"id\": \"c\", \"text\": \"Modulus Puntir (Torsional Modulus)\"}, {\"id\": \"d\", \"text\": \"Momen Inersia (Moment of Inertia)\"}, {\"id\": \"e\", \"text\": \"Batas Mulur (Yield Point)\"}]','[\"a\"]','Regangan (Strain, ε) adalah rasio pertambahan panjang (ΔL) dibagi panjang awal (L0).',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-08-31 21:40:05','2026-08-24 01:06:38','2026-09-01 20:02:59'),(9,1,6,'single_choice','Komponen sistem pemindah tenaga yang berfungsi menghubungkan dan memutus putaran mesin ke transmisi secara halus saat perpindahan gigi adalah...','[{\"id\": \"a\", \"text\": \"Kopling (Clutch)\"}, {\"id\": \"b\", \"text\": \"Rem Cakram (Disc Brake)\"}, {\"id\": \"c\", \"text\": \"Differential Gear\"}, {\"id\": \"d\", \"text\": \"Universal Joint\"}, {\"id\": \"e\", \"text\": \"Flywheel Ring Gear\"}]','[\"a\"]','Kopling memutus dan menyambungkan aliran torsi dari poros mesin ke poros input transmisi.',2,NULL,'approved',NULL,8,NULL,NULL,NULL,1,'2026-09-02 07:40:17','2026-08-24 01:06:38','2026-09-02 07:40:17'),(10,2,17,'single_choice','Format berkas standar 3D yang umum digunakan untuk pertukaran model CAD antar perangkat lunak tanpa kehilangan geometri permukaan adalah...','[{\"id\": \"a\", \"text\": \"STEP (.stp / .step)\"}, {\"id\": \"b\", \"text\": \"JPEG (.jpg)\"}, {\"id\": \"c\", \"text\": \"MP4 (.mp4)\"}, {\"id\": \"d\", \"text\": \"TXT (.txt)\"}, {\"id\": \"e\", \"text\": \"HTML (.html)\"}]','[\"a\"]','STEP (Standard for the Exchange of Product model data) adalah format netral standar industri 3D CAD.',3,NULL,'approved',NULL,0,NULL,NULL,NULL,1,NULL,'2026-08-24 01:06:38','2026-09-01 20:03:00'),(11,2,18,'single_choice','Fungsi utama dari marker (gambar pelacak) pada aplikasi Web Augmented Reality adalah...','[{\"id\": \"a\", \"text\": \"Sebagai acuan posisi dan orientasi koordinat 3D di dunia nyata\"}, {\"id\": \"b\", \"text\": \"Menyimpan berkas audio penjelasan\"}, {\"id\": \"c\", \"text\": \"Mengunci koneksi internet pengguna\"}, {\"id\": \"d\", \"text\": \"Mengubah warna latar belakang kamera\"}, {\"id\": \"e\", \"text\": \"Menghitung nilai akhir kuis\"}]','[\"a\"]','Image Target / Marker berfungsi sebagai titik jangkar (anchor point) pose koordinat 3D kamera AR.',3,NULL,'approved',NULL,0,NULL,NULL,NULL,1,NULL,'2026-08-24 01:06:38','2026-09-01 20:03:00'),(12,1,1,'single_choice','Kemampuan suatu material mesin untuk kembali ke bentuk asalnya setelah beban tarik dilepaskan dinamakan sbb:','[{\"id\": \"a\", \"text\": \"Elastisitas\"}, {\"id\": \"b\", \"text\": \"Plastisitas\"}, {\"id\": \"c\", \"text\": \"Kekerasan (Hardness)\"}, {\"id\": \"d\", \"text\": \"Kerapuhan (Brittleness)\"}]','[\"a\"]','Sifat elastisitas (Elasticity) adalah kemampuan material kembali ke dimensi semula setelah beban luar dihilangkan.',2,NULL,'approved',NULL,10,NULL,NULL,NULL,1,'2026-09-01 08:01:15','2026-08-28 00:06:54','2026-09-01 20:03:00'),(13,1,1,'single_choice','Hukum Hooke menyatakan bahwa tegangan (stress) berbanding lurus dengan regangan (strain) pada daerah:','[{\"id\": \"a\", \"text\": \"Proporsional/Elastis\"}, {\"id\": \"b\", \"text\": \"Plastisitas Maksimum\"}, {\"id\": \"c\", \"text\": \"Titik Patah (Fracture Point)\"}, {\"id\": \"d\", \"text\": \"Deformasi Permanen\"}]','[\"a\"]','Hukum Hooke (σ = E · ε) hanya berlaku pada batas proporsionalitas dalam elastisitas linier.',2,NULL,'approved',NULL,10,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(14,1,1,'single_choice','Satuan SI internasional untuk pengukuran Tegangan (Stress) mekanik adalah:','[{\"id\": \"a\", \"text\": \"Pascal (Pa) / N/m²\"}, {\"id\": \"b\", \"text\": \"Joule (J)\"}, {\"id\": \"c\", \"text\": \"Watt (W)\"}, {\"id\": \"d\", \"text\": \"Newton (N)\"}]','[\"a\"]','Tegangan didefinisikan sebagai Gaya dibagi Luas Penampang (F/A), dengan satuan N/m² atau Pascal.',2,NULL,'approved',NULL,9,NULL,NULL,NULL,1,'2026-09-01 20:03:52','2026-08-28 00:06:54','2026-09-01 20:03:52'),(15,1,1,'single_choice','Pengujian kekerasan material menggunakan metode penekanan bola baja yang dikeras kan disebut uji:','[{\"id\": \"a\", \"text\": \"Uji Brinell (BHN)\"}, {\"id\": \"b\", \"text\": \"Uji Impak Charpy\"}, {\"id\": \"c\", \"text\": \"Uji Tarik Universal\"}, {\"id\": \"d\", \"text\": \"Uji Lelah (Fatigue)\"}]','[\"a\"]','Uji Brinell menggunakan indentor berupa bola baja karbida yang ditekan dengan beban konstan.',2,NULL,'approved',NULL,7,NULL,NULL,NULL,1,'2026-09-01 20:15:09','2026-08-28 00:06:54','2026-09-01 20:15:09'),(16,1,2,'single_choice','Komponen mekanis yang digunakan untuk mentransmisikan daya putar antar dua poros sejajar dengan jarak dekat tanpa slip adalah:','[{\"id\": \"a\", \"text\": \"Roda Gigi Lurus (Spur Gear)\"}, {\"id\": \"b\", \"text\": \"Sabuk V (V-Belt)\"}, {\"id\": \"c\", \"text\": \"Rantai Penggerak (Drive Chain)\"}, {\"id\": \"d\", \"text\": \"Kopling Gesek (Friction Clutch)\"}]','[\"a\"]','Spur Gear sangat tepat untuk transmisi daya poros sejajar pada jarak sumbu pendek tanpa kemungkinan terjadi slip.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 20:51:05','2026-08-28 00:06:54','2026-09-01 20:51:05'),(17,1,2,'single_choice','Bentuk profil gigi roda gigi standar yang paling umum digunakan pada teknik mesin untuk menjaga rasio kecepatan sudut konstan adalah:','[{\"id\": \"a\", \"text\": \"Profil Involute\"}, {\"id\": \"b\", \"text\": \"Profil Sikloidal\"}, {\"id\": \"c\", \"text\": \"Profil Elliptical\"}, {\"id\": \"d\", \"text\": \"Profil Parabolik\"}]','[\"a\"]','Profil involut memberikan aksi kontak bergelinding yang mulus dan mempertahankan rasio roda gigi tetap konstan.',2,NULL,'approved',NULL,4,NULL,NULL,NULL,1,'2026-09-01 20:58:21','2026-08-28 00:06:54','2026-09-01 20:58:21'),(18,1,2,'single_choice','Keunggulan utama penggunaan Roda Gigi Miring (Helical Gear) dibandingkan Roda Gigi Lurus (Spur Gear) adalah:','[{\"id\": \"a\", \"text\": \"Operasi lebih halus dan tidak berisik pada kecepatan tinggi\"}, {\"id\": \"b\", \"text\": \"Biaya manufaktur jauh lebih murah\"}, {\"id\": \"c\", \"text\": \"Tidak menghasilkan gaya aksial sama sekali\"}, {\"id\": \"d\", \"text\": \"Pemasangan yang tidak memerlukan pelumas\"}]','[\"a\"]','Gigi miring bertahap pada Helical Gear mengurangi kejutan dan kebisingan, cocok untuk kecepatan tinggi.',2,NULL,'approved',NULL,1,NULL,NULL,NULL,1,'2026-09-01 08:01:15','2026-08-28 00:06:54','2026-09-01 20:03:00'),(19,1,2,'single_choice','Jika roda gigi penggerak (pinion) memiliki 20 gigi dan roda gigi driven memiliki 60 gigi, maka rasio reduksi kecepatannya adalah:','[{\"id\": \"a\", \"text\": \"3 : 1\"}, {\"id\": \"b\", \"text\": \"1 : 3\"}, {\"id\": \"c\", \"text\": \"2 : 1\"}, {\"id\": \"d\", \"text\": \"4 : 1\"}]','[\"a\"]','Rasio Gear = N_driven / N_pinion = 60 / 20 = 3 : 1.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(20,1,3,'single_choice','Bantalan (Bearing) yang dirancang khusus untuk menahan beban yang sejajar dengan sumbu rotasi poros adalah:','[{\"id\": \"a\", \"text\": \"Thrust Bearing (Bantalan Aksial)\"}, {\"id\": \"b\", \"text\": \"Radial Ball Bearing\"}, {\"id\": \"c\", \"text\": \"Journal Bearing\"}, {\"id\": \"d\", \"text\": \"Needle Bearing\"}]','[\"a\"]','Thrust bearing dirancang khusus untuk menopang beban aksial (dorongan searah aksial poros).',2,NULL,'approved',NULL,6,NULL,NULL,NULL,1,'2026-09-02 06:24:59','2026-08-28 00:06:54','2026-09-02 06:24:59'),(21,1,3,'single_choice','Fenomena kegagalan komponen elemen mesin akibat pembebanan berulang/dinamis berfluktuasi dinamakan:','[{\"id\": \"a\", \"text\": \"Kegagalan Lelah (Fatigue Failure)\"}, {\"id\": \"b\", \"text\": \"Deformasi Plastis\"}, {\"id\": \"c\", \"text\": \"Buckling (Tekuk)\"}, {\"id\": \"d\", \"text\": \"Creep (Melar)\"}]','[\"a\"]','Fatigue terjadi pada beban siklis/dinamis berulang di bawah tegangan luluh material.',2,NULL,'approved',NULL,4,NULL,NULL,NULL,1,'2026-09-02 06:24:59','2026-08-28 00:06:54','2026-09-02 06:24:59'),(22,1,3,'single_choice','Jenis pelumasan di mana permukaan poros dan bantalan terpisah sepenuhnya oleh lapisan tipis oli film hidrodinamis dinamakan:','[{\"id\": \"a\", \"text\": \"Full-Fluid Film Lubrication\"}, {\"id\": \"b\", \"text\": \"Boundary Lubrication\"}, {\"id\": \"c\", \"text\": \"Dry Friction\"}, {\"id\": \"d\", \"text\": \"Mixed Lubrication\"}]','[\"a\"]','Fluid film lubrication mencegah kontak langsung antar logam dengan tekanan baji cairan pelumas.',2,NULL,'approved',NULL,6,NULL,NULL,NULL,1,'2026-09-02 06:24:59','2026-08-28 00:06:54','2026-09-02 06:24:59'),(23,1,4,'single_choice','Elemen mesin yang dipasang di antara poros dan hub roda gigi untuk mencegah terjadinya slip relatif putaran dinamakan:','[{\"id\": \"a\", \"text\": \"Pasak (Key)\"}, {\"id\": \"b\", \"text\": \"Baut Tanam (Set Screw)\"}, {\"id\": \"c\", \"text\": \"Spie / Pin Dowel\"}, {\"id\": \"d\", \"text\": \"Rivet\"}]','[\"a\"]','Pasak (Key) merupakan elemen penyambung removable untuk meneruskan momen puntir dari poros ke hub.',2,NULL,'approved',NULL,2,NULL,NULL,NULL,1,'2026-08-31 21:39:04','2026-08-28 00:06:54','2026-09-01 20:03:00'),(24,1,4,'single_choice','Tegangan utama yang bekerja pada poros transmisi saat meneruskan daya putar adalah:','[{\"id\": \"a\", \"text\": \"Tegangan Geser Puntir (Torsional Shear Stress)\"}, {\"id\": \"b\", \"text\": \"Tegangan Tarik Aksial\"}, {\"id\": \"c\", \"text\": \"Tegangan Tekan\"}, {\"id\": \"d\", \"text\": \"Tegangan Thermal\"}]','[\"a\"]','Momen puntir (torsi) menghasilkan tegangan geser puntir τ = (T · r) / J pada permukaan poros.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-08-31 21:39:04','2026-08-28 00:06:54','2026-09-01 20:03:00'),(25,1,4,'single_choice','Kopling tetap yang paling umum digunakan untuk menyambung dua poros sejajar yang sesumbu secara kaku tanpa fleksibilitas adalah:','[{\"id\": \"a\", \"text\": \"Kopling Flens Kaku (Rigid Flange Coupling)\"}, {\"id\": \"b\", \"text\": \"Kopling Universal (Universal Joint)\"}, {\"id\": \"c\", \"text\": \"Kopling Oldham\"}, {\"id\": \"d\", \"text\": \"Kopling Ban Fleksibel\"}]','[\"a\"]','Kopling flens kaku mensyaratkan kedua poros berada dalam aliniasi sempurna (sesumbu).',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(26,1,5,'single_choice','Persamaan Bernoulli pada aliran fluida ideal mengekspresikan prinsip kekekalan:','[{\"id\": \"a\", \"text\": \"Energi Total Fluida\"}, {\"id\": \"b\", \"text\": \"Massa Fluida\"}, {\"id\": \"c\", \"text\": \"Momentum Fluida\"}, {\"id\": \"d\", \"text\": \"Temperatur Fluida\"}]','[\"a\"]','Persamaan Bernoulli menyatakan bahwa jumlah energi tekanan, energi kinetik, dan energi potensial fluida konstan.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-02 07:10:17','2026-08-28 00:06:54','2026-09-02 07:10:17'),(27,1,5,'single_choice','Aliran fluida di dalam pipa yang ditandai dengan garis alur halus dan tidak bergolak (Laminar Flow) terjadi pada Angka Reynolds (Re):','[{\"id\": \"a\", \"text\": \"Re < 2300\"}, {\"id\": \"b\", \"text\": \"Re > 4000\"}, {\"id\": \"c\", \"text\": \"2300 < Re < 4000\"}, {\"id\": \"d\", \"text\": \"Re > 10000\"}]','[\"a\"]','Aliran dalam pipa disebut laminar jika Reynolds Number Re < 2300.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-02 07:10:18','2026-08-28 00:06:54','2026-09-02 07:10:18'),(28,1,5,'single_choice','Alat ukur tekanan fluida yang memanfaatkan selisih tinggi kolom cairan di dalam tabung berbentuk U dinamakan:','[{\"id\": \"a\", \"text\": \"Manometer U\"}, {\"id\": \"b\", \"text\": \"Barometer Anaroid\"}, {\"id\": \"c\", \"text\": \"Pitot Tube\"}, {\"id\": \"d\", \"text\": \"Venturimeter\"}]','[\"a\"]','Manometer tabung U mengukur beda tekanan berdasarkan tinggi Δh kolom cairan manometrik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(29,1,6,'single_choice','Keuntungan utama penggunaan sabuk V (V-Belt) dibandingkan sabuk datar (Flat Belt) adalah:','[{\"id\": \"a\", \"text\": \"Efek baji (wedging action) menghasilkan gaya gesek lebih besar\"}, {\"id\": \"b\", \"text\": \"Dapat digunakan pada jarak poros yang sangat jauh (>20 meter)\"}, {\"id\": \"c\", \"text\": \"Tahan terhadap minyak dan suhu panas ekstrem\"}, {\"id\": \"d\", \"text\": \"Tidak memerlukan gaya penyetelan ketegangan (tensioning)\"}]','[\"a\"]','Bentuk V pada alur puli menciptakan efek baji yang meningkatkan cengkeraman gesek tanpa slip berlebih.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-02 07:40:17','2026-08-28 00:06:54','2026-09-02 07:40:17'),(30,1,6,'single_choice','Pada transmisi rantai dan sproket, slip tidak dapat terjadi karena transmisi bersifat:','[{\"id\": \"a\", \"text\": \"Positif (Positive Engagement)\"}, {\"id\": \"b\", \"text\": \"Gesekan Fleksibel\"}, {\"id\": \"c\", \"text\": \"Hidrolik Konstan\"}, {\"id\": \"d\", \"text\": \"Pneumatik\"}]','[\"a\"]','Rantai dan sproket saling mengunci (positive drive) sehingga tidak ada slip seperti pada sabuk gesek.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-02 07:40:17','2026-08-28 00:06:54','2026-09-02 07:40:17'),(31,1,7,'single_choice','Pertanyaan Dasar Evaluasi Modul 7: Pertemuan 7: Topik & Pembahasan Ke-7 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 7 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,4,NULL,NULL,NULL,1,'2026-09-02 08:07:09','2026-08-28 00:06:54','2026-09-02 08:07:09'),(32,1,7,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 7 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,7,NULL,NULL,NULL,1,'2026-09-02 08:07:09','2026-08-28 00:06:54','2026-09-02 08:07:09'),(33,1,8,'single_choice','Pertanyaan Dasar Evaluasi Modul 8: Pertemuan 8: Topik & Pembahasan Ke-8 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 8 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,6,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(34,1,8,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 8 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-08-31 21:40:05','2026-08-28 00:06:54','2026-09-01 20:03:00'),(35,1,9,'single_choice','Pertanyaan Dasar Evaluasi Modul 9: Pertemuan 9: Topik & Pembahasan Ke-9 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 9 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(36,1,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 9 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,4,NULL,NULL,NULL,1,'2026-08-31 21:40:05','2026-08-28 00:06:54','2026-09-01 20:03:00'),(37,1,10,'single_choice','Pertanyaan Dasar Evaluasi Modul 10: Pertemuan 10: Topik & Pembahasan Ke-10 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 10 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-08-31 21:40:05','2026-08-28 00:06:54','2026-09-01 20:03:00'),(38,1,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 10 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(39,1,11,'single_choice','Pertanyaan Dasar Evaluasi Modul 11: Pertemuan 11: Topik & Pembahasan Ke-11 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 11 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-08-31 21:40:05','2026-08-28 00:06:54','2026-09-01 20:03:00'),(40,1,11,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 11 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(41,1,12,'single_choice','Pertanyaan Dasar Evaluasi Modul 12: Pertemuan 12: Topik & Pembahasan Ke-12 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 12 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(42,1,12,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 12 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 08:01:15','2026-08-28 00:06:54','2026-09-01 20:03:00'),(43,1,13,'single_choice','Pertanyaan Dasar Evaluasi Modul 13: Pertemuan 13: Topik & Pembahasan Ke-13 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 13 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 08:01:15','2026-08-28 00:06:54','2026-09-01 20:03:00'),(44,1,13,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 13 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,4,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(45,1,14,'single_choice','Pertanyaan Dasar Evaluasi Modul 14: Pertemuan 14: Topik & Pembahasan Ke-14 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 14 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,5,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(46,1,14,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 14 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-08-31 21:40:05','2026-08-28 00:06:54','2026-09-01 20:03:00'),(47,1,15,'single_choice','Pertanyaan Dasar Evaluasi Modul 15: Pertemuan 15: Topik & Pembahasan Ke-15 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 15 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 08:01:15','2026-08-28 00:06:54','2026-09-01 20:03:00'),(48,1,15,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 15 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(49,1,16,'single_choice','Pertanyaan Dasar Evaluasi Modul 16: Pertemuan 16: Topik & Pembahasan Ke-16 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 16 menekankan pada penerapan konsep rekayasa mekanik.',2,NULL,'approved',NULL,4,NULL,NULL,NULL,1,'2026-09-01 08:01:15','2026-08-28 00:06:54','2026-09-01 20:03:00'),(50,1,16,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 16 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.',2,NULL,'approved',NULL,2,NULL,NULL,NULL,1,'2026-09-01 21:10:27','2026-08-28 00:06:54','2026-09-01 21:10:27'),(111,1,1,'single_choice','Apakah fungsi utama dari sistem transmisi roda gigi pada mesin?','[{\"id\": \"a\", \"text\": \"Mengubah torsi dan kecepatan putar\"}, {\"id\": \"b\", \"text\": \"Menghasilkan daya listrik\"}, {\"id\": \"c\", \"text\": \"Mengontrol suhu oli mesin\"}, {\"id\": \"d\", \"text\": \"Menyimpan cadangan bahan bakar\"}]','[\"a\"]',NULL,NULL,NULL,'approved',NULL,3,NULL,NULL,NULL,1,'2026-09-01 20:15:09','2026-08-31 00:25:33','2026-09-01 20:15:09');
/*!40000 ALTER TABLE `question_banks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_attempts`
--

DROP TABLE IF EXISTS `quiz_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quiz_attempts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `quiz_id` bigint unsigned NOT NULL,
  `score` double DEFAULT NULL,
  `user_answers` json DEFAULT NULL,
  `feedback` json DEFAULT NULL,
  `needs_manual_grading` tinyint(1) NOT NULL DEFAULT '0',
  `tab_switch_count` int NOT NULL DEFAULT '0',
  `status` enum('in_progress','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `started_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quiz_attempts_user_id_foreign` (`user_id`),
  KEY `quiz_attempts_quiz_id_foreign` (`quiz_id`),
  CONSTRAINT `quiz_attempts_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quiz_attempts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=48 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_attempts`
--

LOCK TABLES `quiz_attempts` WRITE;
/*!40000 ALTER TABLE `quiz_attempts` DISABLE KEYS */;
INSERT INTO `quiz_attempts` VALUES (21,4,9,0,'[]',NULL,0,0,'completed','2026-08-31 00:26:22','2026-09-02 08:01:54','2026-08-31 00:26:22','2026-09-02 08:01:54'),(24,4,56,50,'{\"524\": \"b\", \"525\": \"a\"}',NULL,0,0,'completed','2026-09-01 20:31:24','2026-09-01 20:31:41','2026-09-01 20:31:41','2026-09-01 20:31:41'),(25,4,85,33,'{\"864\": \"d\", \"865\": \"a\", \"866\": \"e\"}',NULL,0,0,'completed','2026-09-02 04:28:12','2026-09-02 04:43:13','2026-09-02 04:43:13','2026-09-02 04:43:13'),(27,4,86,0,'[]',NULL,0,0,'completed','2026-09-02 06:56:39','2026-09-02 07:00:50','2026-09-02 06:56:39','2026-09-02 07:00:50'),(30,4,87,NULL,'{\"914\": \"a\"}',NULL,0,0,'in_progress','2026-09-02 07:10:33',NULL,'2026-09-02 07:10:33','2026-09-02 07:12:48'),(33,4,87,50,'{\"914\": \"a\"}',NULL,0,0,'completed','2026-09-02 07:20:10','2026-09-02 07:35:21','2026-09-02 07:35:21','2026-09-02 07:35:21'),(36,4,88,34,'{\"916\": \"a\", \"917\": \"c\", \"918\": \"d\"}',NULL,0,2,'completed','2026-09-02 07:40:40','2026-09-02 08:01:42','2026-09-02 07:40:40','2026-09-02 08:01:42'),(45,4,6,100,'{\"8\": \"a\"}',NULL,0,1,'completed','2026-09-02 06:05:26','2026-09-02 08:05:26','2026-09-02 08:05:26','2026-09-02 08:05:26'),(46,4,89,0,'{\"919\": \"d\", \"920\": \"b\"}',NULL,0,0,'completed','2026-09-02 08:07:22','2026-09-02 08:08:00','2026-09-02 08:07:22','2026-09-02 08:08:00'),(47,4,8,0,'{\"10\": \"d\"}',NULL,0,0,'completed','2026-09-02 09:19:43','2026-09-02 09:20:09','2026-09-02 09:19:43','2026-09-02 09:20:09');
/*!40000 ALTER TABLE `quiz_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_questions`
--

DROP TABLE IF EXISTS `quiz_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quiz_questions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `quiz_id` bigint unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'single_choice',
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` json DEFAULT NULL,
  `correct_answers` json DEFAULT NULL,
  `explanation` text COLLATE utf8mb4_unicode_ci,
  `option_a` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_b` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_c` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `option_d` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `correct_answer` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `weight` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quiz_questions_quiz_id_foreign` (`quiz_id`),
  CONSTRAINT `quiz_questions_quiz_id_foreign` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=921 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_questions`
--

LOCK TABLES `quiz_questions` WRITE;
/*!40000 ALTER TABLE `quiz_questions` DISABLE KEYS */;
INSERT INTO `quiz_questions` VALUES (8,6,'single_choice','Komponen penunjang yang menghubungkan roda gigi ke poros agar tidak terjadi slip adalah...','[{\"id\": \"a\", \"text\": \"Pasak (Key)\"}, {\"id\": \"b\", \"text\": \"Pegas\"}, {\"id\": \"c\", \"text\": \"Gasket\"}, {\"id\": \"d\", \"text\": \"Seal Ring\"}]','[\"a\"]',NULL,NULL,NULL,NULL,NULL,NULL,5,'2026-08-24 01:06:37','2026-09-01 20:03:08'),(10,8,'single_choice','Komponen penunjang yang menghubungkan roda gigi ke poros agar tidak terjadi slip adalah...','[{\"id\": \"a\", \"text\": \"Pasak (Key)\"}, {\"id\": \"b\", \"text\": \"Pegas\"}, {\"id\": \"c\", \"text\": \"Gasket\"}, {\"id\": \"d\", \"text\": \"Seal Ring\"}]','[\"a\"]',NULL,NULL,NULL,NULL,NULL,NULL,5,'2026-08-24 01:06:38','2026-09-01 20:03:08'),(524,56,'single_choice','Elemen mesin yang dipasang di antara poros dan hub roda gigi untuk mencegah terjadinya slip relatif putaran dinamakan:','[{\"id\": \"a\", \"text\": \"Pasak (Key)\"}, {\"id\": \"b\", \"text\": \"Baut Tanam (Set Screw)\"}, {\"id\": \"c\", \"text\": \"Spie / Pin Dowel\"}, {\"id\": \"d\", \"text\": \"Rivet\"}]','[\"a\"]','Pasak (Key) merupakan elemen penyambung removable untuk meneruskan momen puntir dari poros ke hub.','Pasak (Key)','Baut Tanam (Set Screw)','Spie / Pin Dowel','Rivet','a',50,'2026-08-31 19:38:38','2026-09-01 20:03:08'),(525,56,'single_choice','Tegangan utama yang bekerja pada poros transmisi saat meneruskan daya putar adalah:','[{\"id\": \"a\", \"text\": \"Tegangan Geser Puntir (Torsional Shear Stress)\"}, {\"id\": \"b\", \"text\": \"Tegangan Tarik Aksial\"}, {\"id\": \"c\", \"text\": \"Tegangan Tekan\"}, {\"id\": \"d\", \"text\": \"Tegangan Thermal\"}]','[\"a\"]','Momen puntir (torsi) menghasilkan tegangan geser puntir τ = (T · r) / J pada permukaan poros.','Tegangan Geser Puntir (Torsional Shear Stress)','Tegangan Tarik Aksial','Tegangan Tekan','Tegangan Thermal','a',50,'2026-08-31 19:38:38','2026-09-01 20:03:08'),(864,85,'single_choice','Elemen mesin yang dipasang pada alur di antara poros dan hub roda gigi untuk mencegah rotasi relatif saat mentransmisikan torsi adalah...','[{\"id\": \"a\", \"text\": \"Pasak (Key)\"}, {\"id\": \"b\", \"text\": \"Pegas Spiral\"}, {\"id\": \"c\", \"text\": \"Gasket Silikon\"}, {\"id\": \"d\", \"text\": \"O-Ring Rubber\"}, {\"id\": \"e\", \"text\": \"Baut Tap\"}]','[\"a\"]','Pasak (Key) adalah komponen standar pengikat mekanis yang mentransmisikan torsi dari poros ke hub puli/roda gigi.','Pasak (Key)','Pegas Spiral','Gasket Silikon','O-Ring Rubber','a',34,'2026-09-01 20:58:21','2026-09-01 20:58:22'),(865,85,'single_choice','Bentuk profil gigi roda gigi standar yang paling umum digunakan pada teknik mesin untuk menjaga rasio kecepatan sudut konstan adalah:','[{\"id\": \"a\", \"text\": \"Profil Involute\"}, {\"id\": \"b\", \"text\": \"Profil Sikloidal\"}, {\"id\": \"c\", \"text\": \"Profil Elliptical\"}, {\"id\": \"d\", \"text\": \"Profil Parabolik\"}]','[\"a\"]','Profil involut memberikan aksi kontak bergelinding yang mulus dan mempertahankan rasio roda gigi tetap konstan.','Profil Involute','Profil Sikloidal','Profil Elliptical','Profil Parabolik','a',33,'2026-09-01 20:58:21','2026-09-01 20:58:22'),(866,85,'single_choice','Pada transmisi pasang roda gigi, rasio kecepatan sudut (velocity ratio) berbanding terbalik dengan...','[{\"id\": \"a\", \"text\": \"Jumlah gigi roda gigi yang berpasangan (Z2/Z1)\"}, {\"id\": \"b\", \"text\": \"Modulus elastisitas bahan roda gigi\"}, {\"id\": \"c\", \"text\": \"Panjang total poros penggerak\"}, {\"id\": \"d\", \"text\": \"Suhu oli pelumas dalam rumah roda gigi\"}, {\"id\": \"e\", \"text\": \"Tekanan permukaan saat kontaknya gigi\"}]','[\"a\"]','Rasio putaran N1/N2 = Z2/Z1 (berbanding terbalik dengan jumlah gigi Z pada masing-masing roda gigi).','Jumlah gigi roda gigi yang berpasangan (Z2/Z1)','Modulus elastisitas bahan roda gigi','Panjang total poros penggerak','Suhu oli pelumas dalam rumah roda gigi','a',33,'2026-09-01 20:58:21','2026-09-01 20:58:22'),(867,9,'single_choice','Hukum Termodinamika yang menyatakan bahwa energi tidak dapat diciptakan atau dimusnahkan, tetapi hanya dapat diubah dari satu bentuk ke bentuk lain adalah...','[{\"id\": \"a\", \"text\": \"Hukum Termodinamika Ke-0\"}, {\"id\": \"b\", \"text\": \"Hukum Termodinamika Ke-1 (Hukum Kekekalan Energi)\"}, {\"id\": \"c\", \"text\": \"Hukum Termodinamika Ke-2\"}, {\"id\": \"d\", \"text\": \"Hukum Termodinamika Ke-3\"}, {\"id\": \"e\", \"text\": \"Hukum Pascal\"}]','[\"b\"]','Hukum I Termodinamika merupakan spesifikasi dari Hukum Kekekalan Energi dalam sistem termal.','Hukum Termodinamika Ke-0','Hukum Termodinamika Ke-1 (Hukum Kekekalan Energi)','Hukum Termodinamika Ke-2','Hukum Termodinamika Ke-3','b',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(868,9,'single_choice','Pada transmisi pasang roda gigi, rasio kecepatan sudut (velocity ratio) berbanding terbalik dengan...','[{\"id\": \"a\", \"text\": \"Jumlah gigi roda gigi yang berpasangan (Z2/Z1)\"}, {\"id\": \"b\", \"text\": \"Modulus elastisitas bahan roda gigi\"}, {\"id\": \"c\", \"text\": \"Panjang total poros penggerak\"}, {\"id\": \"d\", \"text\": \"Suhu oli pelumas dalam rumah roda gigi\"}, {\"id\": \"e\", \"text\": \"Tekanan permukaan saat kontaknya gigi\"}]','[\"a\"]','Rasio putaran N1/N2 = Z2/Z1 (berbanding terbalik dengan jumlah gigi Z pada masing-masing roda gigi).','Jumlah gigi roda gigi yang berpasangan (Z2/Z1)','Modulus elastisitas bahan roda gigi','Panjang total poros penggerak','Suhu oli pelumas dalam rumah roda gigi','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(869,9,'single_choice','Komponen utama mesin pembakaran dalam yang bertugas mengubah gerak translasi bolak-balik (reciprocating) piston menjadi gerak rotasi putar adalah...','[{\"id\": \"a\", \"text\": \"Poros Engkol (Crankshaft)\"}, {\"id\": \"b\", \"text\": \"Poros Nok (Camshaft)\"}, {\"id\": \"c\", \"text\": \"Batang Torak (Connecting Rod)\"}, {\"id\": \"d\", \"text\": \"Katup Hisap (Intake Valve)\"}, {\"id\": \"e\", \"text\": \"Roda Gila (Flywheel)\"}]','[\"a\"]','Crankshaft (Poros Engkol) mengonversi gaya dorong linear piston lewat batang torak menjadi energi putar pada flywheel.','Poros Engkol (Crankshaft)','Poros Nok (Camshaft)','Batang Torak (Connecting Rod)','Katup Hisap (Intake Valve)','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(870,9,'single_choice','Komponen sistem pemindah tenaga yang berfungsi menghubungkan dan memutus putaran mesin ke transmisi secara halus saat perpindahan gigi adalah...','[{\"id\": \"a\", \"text\": \"Kopling (Clutch)\"}, {\"id\": \"b\", \"text\": \"Rem Cakram (Disc Brake)\"}, {\"id\": \"c\", \"text\": \"Differential Gear\"}, {\"id\": \"d\", \"text\": \"Universal Joint\"}, {\"id\": \"e\", \"text\": \"Flywheel Ring Gear\"}]','[\"a\"]','Kopling memutus dan menyambungkan aliran torsi dari poros mesin ke poros input transmisi.','Kopling (Clutch)','Rem Cakram (Disc Brake)','Differential Gear','Universal Joint','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(871,9,'single_choice','Hukum Hooke menyatakan bahwa tegangan (stress) berbanding lurus dengan regangan (strain) pada daerah:','[{\"id\": \"a\", \"text\": \"Proporsional/Elastis\"}, {\"id\": \"b\", \"text\": \"Plastisitas Maksimum\"}, {\"id\": \"c\", \"text\": \"Titik Patah (Fracture Point)\"}, {\"id\": \"d\", \"text\": \"Deformasi Permanen\"}]','[\"a\"]','Hukum Hooke (σ = E · ε) hanya berlaku pada batas proporsionalitas dalam elastisitas linier.','Proporsional/Elastis','Plastisitas Maksimum','Titik Patah (Fracture Point)','Deformasi Permanen','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(872,9,'single_choice','Jika roda gigi penggerak (pinion) memiliki 20 gigi dan roda gigi driven memiliki 60 gigi, maka rasio reduksi kecepatannya adalah:','[{\"id\": \"a\", \"text\": \"3 : 1\"}, {\"id\": \"b\", \"text\": \"1 : 3\"}, {\"id\": \"c\", \"text\": \"2 : 1\"}, {\"id\": \"d\", \"text\": \"4 : 1\"}]','[\"a\"]','Rasio Gear = N_driven / N_pinion = 60 / 20 = 3 : 1.','3 : 1','1 : 3','2 : 1','4 : 1','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(873,9,'single_choice','Bantalan (Bearing) yang dirancang khusus untuk menahan beban yang sejajar dengan sumbu rotasi poros adalah:','[{\"id\": \"a\", \"text\": \"Thrust Bearing (Bantalan Aksial)\"}, {\"id\": \"b\", \"text\": \"Radial Ball Bearing\"}, {\"id\": \"c\", \"text\": \"Journal Bearing\"}, {\"id\": \"d\", \"text\": \"Needle Bearing\"}]','[\"a\"]','Thrust bearing dirancang khusus untuk menopang beban aksial (dorongan searah aksial poros).','Thrust Bearing (Bantalan Aksial)','Radial Ball Bearing','Journal Bearing','Needle Bearing','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(874,9,'single_choice','Fenomena kegagalan komponen elemen mesin akibat pembebanan berulang/dinamis berfluktuasi dinamakan:','[{\"id\": \"a\", \"text\": \"Kegagalan Lelah (Fatigue Failure)\"}, {\"id\": \"b\", \"text\": \"Deformasi Plastis\"}, {\"id\": \"c\", \"text\": \"Buckling (Tekuk)\"}, {\"id\": \"d\", \"text\": \"Creep (Melar)\"}]','[\"a\"]','Fatigue terjadi pada beban siklis/dinamis berulang di bawah tegangan luluh material.','Kegagalan Lelah (Fatigue Failure)','Deformasi Plastis','Buckling (Tekuk)','Creep (Melar)','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(875,9,'single_choice','Kopling tetap yang paling umum digunakan untuk menyambung dua poros sejajar yang sesumbu secara kaku tanpa fleksibilitas adalah:','[{\"id\": \"a\", \"text\": \"Kopling Flens Kaku (Rigid Flange Coupling)\"}, {\"id\": \"b\", \"text\": \"Kopling Universal (Universal Joint)\"}, {\"id\": \"c\", \"text\": \"Kopling Oldham\"}, {\"id\": \"d\", \"text\": \"Kopling Ban Fleksibel\"}]','[\"a\"]','Kopling flens kaku mensyaratkan kedua poros berada dalam aliniasi sempurna (sesumbu).','Kopling Flens Kaku (Rigid Flange Coupling)','Kopling Universal (Universal Joint)','Kopling Oldham','Kopling Ban Fleksibel','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(876,9,'single_choice','Aliran fluida di dalam pipa yang ditandai dengan garis alur halus dan tidak bergolak (Laminar Flow) terjadi pada Angka Reynolds (Re):','[{\"id\": \"a\", \"text\": \"Re < 2300\"}, {\"id\": \"b\", \"text\": \"Re > 4000\"}, {\"id\": \"c\", \"text\": \"2300 < Re < 4000\"}, {\"id\": \"d\", \"text\": \"Re > 10000\"}]','[\"a\"]','Aliran dalam pipa disebut laminar jika Reynolds Number Re < 2300.','Re < 2300','Re > 4000','2300 < Re < 4000','Re > 10000','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(877,9,'single_choice','Alat ukur tekanan fluida yang memanfaatkan selisih tinggi kolom cairan di dalam tabung berbentuk U dinamakan:','[{\"id\": \"a\", \"text\": \"Manometer U\"}, {\"id\": \"b\", \"text\": \"Barometer Anaroid\"}, {\"id\": \"c\", \"text\": \"Pitot Tube\"}, {\"id\": \"d\", \"text\": \"Venturimeter\"}]','[\"a\"]','Manometer tabung U mengukur beda tekanan berdasarkan tinggi Δh kolom cairan manometrik.','Manometer U','Barometer Anaroid','Pitot Tube','Venturimeter','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(878,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 7 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(879,9,'single_choice','Pertanyaan Dasar Evaluasi Modul 8: Pertemuan 8: Topik & Pembahasan Ke-8 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 8 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(880,9,'single_choice','Pertanyaan Dasar Evaluasi Modul 9: Pertemuan 9: Topik & Pembahasan Ke-9 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 9 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(881,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 10 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(882,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 11 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(883,9,'single_choice','Pertanyaan Dasar Evaluasi Modul 12: Pertemuan 12: Topik & Pembahasan Ke-12 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 12 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(884,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 13 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(885,9,'single_choice','Pertanyaan Dasar Evaluasi Modul 14: Pertemuan 14: Topik & Pembahasan Ke-14 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 14 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(886,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 15 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(887,9,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 16 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(888,10,'single_choice','Hukum Termodinamika yang menyatakan bahwa energi tidak dapat diciptakan atau dimusnahkan, tetapi hanya dapat diubah dari satu bentuk ke bentuk lain adalah...','[{\"id\": \"a\", \"text\": \"Hukum Termodinamika Ke-0\"}, {\"id\": \"b\", \"text\": \"Hukum Termodinamika Ke-1 (Hukum Kekekalan Energi)\"}, {\"id\": \"c\", \"text\": \"Hukum Termodinamika Ke-2\"}, {\"id\": \"d\", \"text\": \"Hukum Termodinamika Ke-3\"}, {\"id\": \"e\", \"text\": \"Hukum Pascal\"}]','[\"b\"]','Hukum I Termodinamika merupakan spesifikasi dari Hukum Kekekalan Energi dalam sistem termal.','Hukum Termodinamika Ke-0','Hukum Termodinamika Ke-1 (Hukum Kekekalan Energi)','Hukum Termodinamika Ke-2','Hukum Termodinamika Ke-3','b',1,'2026-09-01 21:10:27','2026-09-01 21:10:27'),(889,10,'single_choice','Pada transmisi pasang roda gigi, rasio kecepatan sudut (velocity ratio) berbanding terbalik dengan...','[{\"id\": \"a\", \"text\": \"Jumlah gigi roda gigi yang berpasangan (Z2/Z1)\"}, {\"id\": \"b\", \"text\": \"Modulus elastisitas bahan roda gigi\"}, {\"id\": \"c\", \"text\": \"Panjang total poros penggerak\"}, {\"id\": \"d\", \"text\": \"Suhu oli pelumas dalam rumah roda gigi\"}, {\"id\": \"e\", \"text\": \"Tekanan permukaan saat kontaknya gigi\"}]','[\"a\"]','Rasio putaran N1/N2 = Z2/Z1 (berbanding terbalik dengan jumlah gigi Z pada masing-masing roda gigi).','Jumlah gigi roda gigi yang berpasangan (Z2/Z1)','Modulus elastisitas bahan roda gigi','Panjang total poros penggerak','Suhu oli pelumas dalam rumah roda gigi','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(890,10,'single_choice','Komponen utama mesin pembakaran dalam yang bertugas mengubah gerak translasi bolak-balik (reciprocating) piston menjadi gerak rotasi putar adalah...','[{\"id\": \"a\", \"text\": \"Poros Engkol (Crankshaft)\"}, {\"id\": \"b\", \"text\": \"Poros Nok (Camshaft)\"}, {\"id\": \"c\", \"text\": \"Batang Torak (Connecting Rod)\"}, {\"id\": \"d\", \"text\": \"Katup Hisap (Intake Valve)\"}, {\"id\": \"e\", \"text\": \"Roda Gila (Flywheel)\"}]','[\"a\"]','Crankshaft (Poros Engkol) mengonversi gaya dorong linear piston lewat batang torak menjadi energi putar pada flywheel.','Poros Engkol (Crankshaft)','Poros Nok (Camshaft)','Batang Torak (Connecting Rod)','Katup Hisap (Intake Valve)','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(891,10,'single_choice','Komponen sistem pemindah tenaga yang berfungsi menghubungkan dan memutus putaran mesin ke transmisi secara halus saat perpindahan gigi adalah...','[{\"id\": \"a\", \"text\": \"Kopling (Clutch)\"}, {\"id\": \"b\", \"text\": \"Rem Cakram (Disc Brake)\"}, {\"id\": \"c\", \"text\": \"Differential Gear\"}, {\"id\": \"d\", \"text\": \"Universal Joint\"}, {\"id\": \"e\", \"text\": \"Flywheel Ring Gear\"}]','[\"a\"]','Kopling memutus dan menyambungkan aliran torsi dari poros mesin ke poros input transmisi.','Kopling (Clutch)','Rem Cakram (Disc Brake)','Differential Gear','Universal Joint','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(892,10,'single_choice','Hukum Hooke menyatakan bahwa tegangan (stress) berbanding lurus dengan regangan (strain) pada daerah:','[{\"id\": \"a\", \"text\": \"Proporsional/Elastis\"}, {\"id\": \"b\", \"text\": \"Plastisitas Maksimum\"}, {\"id\": \"c\", \"text\": \"Titik Patah (Fracture Point)\"}, {\"id\": \"d\", \"text\": \"Deformasi Permanen\"}]','[\"a\"]','Hukum Hooke (σ = E · ε) hanya berlaku pada batas proporsionalitas dalam elastisitas linier.','Proporsional/Elastis','Plastisitas Maksimum','Titik Patah (Fracture Point)','Deformasi Permanen','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(893,10,'single_choice','Jika roda gigi penggerak (pinion) memiliki 20 gigi dan roda gigi driven memiliki 60 gigi, maka rasio reduksi kecepatannya adalah:','[{\"id\": \"a\", \"text\": \"3 : 1\"}, {\"id\": \"b\", \"text\": \"1 : 3\"}, {\"id\": \"c\", \"text\": \"2 : 1\"}, {\"id\": \"d\", \"text\": \"4 : 1\"}]','[\"a\"]','Rasio Gear = N_driven / N_pinion = 60 / 20 = 3 : 1.','3 : 1','1 : 3','2 : 1','4 : 1','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(894,10,'single_choice','Bantalan (Bearing) yang dirancang khusus untuk menahan beban yang sejajar dengan sumbu rotasi poros adalah:','[{\"id\": \"a\", \"text\": \"Thrust Bearing (Bantalan Aksial)\"}, {\"id\": \"b\", \"text\": \"Radial Ball Bearing\"}, {\"id\": \"c\", \"text\": \"Journal Bearing\"}, {\"id\": \"d\", \"text\": \"Needle Bearing\"}]','[\"a\"]','Thrust bearing dirancang khusus untuk menopang beban aksial (dorongan searah aksial poros).','Thrust Bearing (Bantalan Aksial)','Radial Ball Bearing','Journal Bearing','Needle Bearing','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(895,10,'single_choice','Fenomena kegagalan komponen elemen mesin akibat pembebanan berulang/dinamis berfluktuasi dinamakan:','[{\"id\": \"a\", \"text\": \"Kegagalan Lelah (Fatigue Failure)\"}, {\"id\": \"b\", \"text\": \"Deformasi Plastis\"}, {\"id\": \"c\", \"text\": \"Buckling (Tekuk)\"}, {\"id\": \"d\", \"text\": \"Creep (Melar)\"}]','[\"a\"]','Fatigue terjadi pada beban siklis/dinamis berulang di bawah tegangan luluh material.','Kegagalan Lelah (Fatigue Failure)','Deformasi Plastis','Buckling (Tekuk)','Creep (Melar)','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(896,10,'single_choice','Kopling tetap yang paling umum digunakan untuk menyambung dua poros sejajar yang sesumbu secara kaku tanpa fleksibilitas adalah:','[{\"id\": \"a\", \"text\": \"Kopling Flens Kaku (Rigid Flange Coupling)\"}, {\"id\": \"b\", \"text\": \"Kopling Universal (Universal Joint)\"}, {\"id\": \"c\", \"text\": \"Kopling Oldham\"}, {\"id\": \"d\", \"text\": \"Kopling Ban Fleksibel\"}]','[\"a\"]','Kopling flens kaku mensyaratkan kedua poros berada dalam aliniasi sempurna (sesumbu).','Kopling Flens Kaku (Rigid Flange Coupling)','Kopling Universal (Universal Joint)','Kopling Oldham','Kopling Ban Fleksibel','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(897,10,'single_choice','Aliran fluida di dalam pipa yang ditandai dengan garis alur halus dan tidak bergolak (Laminar Flow) terjadi pada Angka Reynolds (Re):','[{\"id\": \"a\", \"text\": \"Re < 2300\"}, {\"id\": \"b\", \"text\": \"Re > 4000\"}, {\"id\": \"c\", \"text\": \"2300 < Re < 4000\"}, {\"id\": \"d\", \"text\": \"Re > 10000\"}]','[\"a\"]','Aliran dalam pipa disebut laminar jika Reynolds Number Re < 2300.','Re < 2300','Re > 4000','2300 < Re < 4000','Re > 10000','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(898,10,'single_choice','Alat ukur tekanan fluida yang memanfaatkan selisih tinggi kolom cairan di dalam tabung berbentuk U dinamakan:','[{\"id\": \"a\", \"text\": \"Manometer U\"}, {\"id\": \"b\", \"text\": \"Barometer Anaroid\"}, {\"id\": \"c\", \"text\": \"Pitot Tube\"}, {\"id\": \"d\", \"text\": \"Venturimeter\"}]','[\"a\"]','Manometer tabung U mengukur beda tekanan berdasarkan tinggi Δh kolom cairan manometrik.','Manometer U','Barometer Anaroid','Pitot Tube','Venturimeter','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(899,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 7 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(900,10,'single_choice','Pertanyaan Dasar Evaluasi Modul 8: Pertemuan 8: Topik & Pembahasan Ke-8 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 8 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(901,10,'single_choice','Pertanyaan Dasar Evaluasi Modul 9: Pertemuan 9: Topik & Pembahasan Ke-9 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 9 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(902,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 10 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(903,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 11 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(904,10,'single_choice','Pertanyaan Dasar Evaluasi Modul 12: Pertemuan 12: Topik & Pembahasan Ke-12 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 12 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(905,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 13 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(906,10,'single_choice','Pertanyaan Dasar Evaluasi Modul 14: Pertemuan 14: Topik & Pembahasan Ke-14 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 14 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(907,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 15 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(908,10,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 16 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',1,'2026-09-01 21:10:28','2026-09-01 21:10:28'),(909,86,'single_choice','Bantalan (Bearing) yang dirancang khusus untuk menahan beban yang sejajar dengan sumbu rotasi poros adalah:','[{\"id\": \"a\", \"text\": \"Thrust Bearing (Bantalan Aksial)\"}, {\"id\": \"b\", \"text\": \"Radial Ball Bearing\"}, {\"id\": \"c\", \"text\": \"Journal Bearing\"}, {\"id\": \"d\", \"text\": \"Needle Bearing\"}]','[\"a\"]','Thrust bearing dirancang khusus untuk menopang beban aksial (dorongan searah aksial poros).','Thrust Bearing (Bantalan Aksial)','Radial Ball Bearing','Journal Bearing','Needle Bearing','a',20,'2026-09-02 06:24:59','2026-09-02 06:24:59'),(910,86,'single_choice','Fenomena kegagalan komponen elemen mesin akibat pembebanan berulang/dinamis berfluktuasi dinamakan:','[{\"id\": \"a\", \"text\": \"Kegagalan Lelah (Fatigue Failure)\"}, {\"id\": \"b\", \"text\": \"Deformasi Plastis\"}, {\"id\": \"c\", \"text\": \"Buckling (Tekuk)\"}, {\"id\": \"d\", \"text\": \"Creep (Melar)\"}]','[\"a\"]','Fatigue terjadi pada beban siklis/dinamis berulang di bawah tegangan luluh material.','Kegagalan Lelah (Fatigue Failure)','Deformasi Plastis','Buckling (Tekuk)','Creep (Melar)','a',20,'2026-09-02 06:24:59','2026-09-02 06:24:59'),(911,86,'single_choice','Fungsi utama penggunaan bantalan (bearing) pada tumpuan poros mesin berputar adalah...','[{\"id\": \"a\", \"text\": \"Meminimalkan gesekan dan menopang beban radial/aksial poros\"}, {\"id\": \"b\", \"text\": \"Menaikkan suhu operasional oli mesin\"}, {\"id\": \"c\", \"text\": \"Menghubungkan dua poros bersilangan secara fleksibel\"}, {\"id\": \"d\", \"text\": \"Menghentikan putaran poros secara mendadak\"}, {\"id\": \"e\", \"text\": \"Menambah tumpuan massa flywheel\"}]','[\"a\"]','Bantalan menumpu poros agar dapat berputar halus tanpa gesekan langsung antar logam.','Meminimalkan gesekan dan menopang beban radial/aksial poros','Menaikkan suhu operasional oli mesin','Menghubungkan dua poros bersilangan secara fleksibel','Menghentikan putaran poros secara mendadak','a',20,'2026-09-02 06:24:59','2026-09-02 06:24:59'),(912,86,'single_choice','Sifat oli pelumas yang mengukur ketahanan atau kepekatan cairan pelumas terhadap aliran pada suhu tertentu disebut...','[{\"id\": \"a\", \"text\": \"Viskositas (Viscosity)\"}, {\"id\": \"b\", \"text\": \"Titik Nyala (Flash Point)\"}, {\"id\": \"c\", \"text\": \"Densitas (Density)\"}, {\"id\": \"d\", \"text\": \"Duktilitas (Ductility)\"}, {\"id\": \"e\", \"text\": \"Keretakan (Brittle)\"}]','[\"a\"]','Viskositas adalah ukuran kekentalan fluida pelumas yang menentukan tebal lapisan film pelumas.','Viskositas (Viscosity)','Titik Nyala (Flash Point)','Densitas (Density)','Duktilitas (Ductility)','a',20,'2026-09-02 06:24:59','2026-09-02 06:24:59'),(913,86,'single_choice','Jenis pelumasan di mana permukaan poros dan bantalan terpisah sepenuhnya oleh lapisan tipis oli film hidrodinamis dinamakan:','[{\"id\": \"a\", \"text\": \"Full-Fluid Film Lubrication\"}, {\"id\": \"b\", \"text\": \"Boundary Lubrication\"}, {\"id\": \"c\", \"text\": \"Dry Friction\"}, {\"id\": \"d\", \"text\": \"Mixed Lubrication\"}]','[\"a\"]','Fluid film lubrication mencegah kontak langsung antar logam dengan tekanan baji cairan pelumas.','Full-Fluid Film Lubrication','Boundary Lubrication','Dry Friction','Mixed Lubrication','a',20,'2026-09-02 06:24:59','2026-09-02 06:24:59'),(914,87,'single_choice','Persamaan Bernoulli pada aliran fluida ideal mengekspresikan prinsip kekekalan:','[{\"id\": \"a\", \"text\": \"Energi Total Fluida\"}, {\"id\": \"b\", \"text\": \"Massa Fluida\"}, {\"id\": \"c\", \"text\": \"Momentum Fluida\"}, {\"id\": \"d\", \"text\": \"Temperatur Fluida\"}]','[\"a\"]','Persamaan Bernoulli menyatakan bahwa jumlah energi tekanan, energi kinetik, dan energi potensial fluida konstan.','Energi Total Fluida','Massa Fluida','Momentum Fluida','Temperatur Fluida','a',50,'2026-09-02 07:10:17','2026-09-02 07:10:18'),(915,87,'single_choice','Aliran fluida di dalam pipa yang ditandai dengan garis alur halus dan tidak bergolak (Laminar Flow) terjadi pada Angka Reynolds (Re):','[{\"id\": \"a\", \"text\": \"Re < 2300\"}, {\"id\": \"b\", \"text\": \"Re > 4000\"}, {\"id\": \"c\", \"text\": \"2300 < Re < 4000\"}, {\"id\": \"d\", \"text\": \"Re > 10000\"}]','[\"a\"]','Aliran dalam pipa disebut laminar jika Reynolds Number Re < 2300.','Re < 2300','Re > 4000','2300 < Re < 4000','Re > 10000','a',50,'2026-09-02 07:10:18','2026-09-02 07:10:18'),(916,88,'single_choice','Pada transmisi rantai dan sproket, slip tidak dapat terjadi karena transmisi bersifat:','[{\"id\": \"a\", \"text\": \"Positif (Positive Engagement)\"}, {\"id\": \"b\", \"text\": \"Gesekan Fleksibel\"}, {\"id\": \"c\", \"text\": \"Hidrolik Konstan\"}, {\"id\": \"d\", \"text\": \"Pneumatik\"}]','[\"a\"]','Rantai dan sproket saling mengunci (positive drive) sehingga tidak ada slip seperti pada sabuk gesek.','Positif (Positive Engagement)','Gesekan Fleksibel','Hidrolik Konstan','Pneumatik','a',34,'2026-09-02 07:40:17','2026-09-02 07:40:17'),(917,88,'single_choice','Komponen sistem pemindah tenaga yang berfungsi menghubungkan dan memutus putaran mesin ke transmisi secara halus saat perpindahan gigi adalah...','[{\"id\": \"a\", \"text\": \"Kopling (Clutch)\"}, {\"id\": \"b\", \"text\": \"Rem Cakram (Disc Brake)\"}, {\"id\": \"c\", \"text\": \"Differential Gear\"}, {\"id\": \"d\", \"text\": \"Universal Joint\"}, {\"id\": \"e\", \"text\": \"Flywheel Ring Gear\"}]','[\"a\"]','Kopling memutus dan menyambungkan aliran torsi dari poros mesin ke poros input transmisi.','Kopling (Clutch)','Rem Cakram (Disc Brake)','Differential Gear','Universal Joint','a',33,'2026-09-02 07:40:17','2026-09-02 07:40:17'),(918,88,'single_choice','Keuntungan utama penggunaan sabuk V (V-Belt) dibandingkan sabuk datar (Flat Belt) adalah:','[{\"id\": \"a\", \"text\": \"Efek baji (wedging action) menghasilkan gaya gesek lebih besar\"}, {\"id\": \"b\", \"text\": \"Dapat digunakan pada jarak poros yang sangat jauh (>20 meter)\"}, {\"id\": \"c\", \"text\": \"Tahan terhadap minyak dan suhu panas ekstrem\"}, {\"id\": \"d\", \"text\": \"Tidak memerlukan gaya penyetelan ketegangan (tensioning)\"}]','[\"a\"]','Bentuk V pada alur puli menciptakan efek baji yang meningkatkan cengkeraman gesek tanpa slip berlebih.','Efek baji (wedging action) menghasilkan gaya gesek lebih besar','Dapat digunakan pada jarak poros yang sangat jauh (>20 meter)','Tahan terhadap minyak dan suhu panas ekstrem','Tidak memerlukan gaya penyetelan ketegangan (tensioning)','a',33,'2026-09-02 07:40:17','2026-09-02 07:40:17'),(919,89,'single_choice','Pertanyaan Dasar Evaluasi Modul 7: Pertemuan 7: Topik & Pembahasan Ke-7 - Manakah konsep utama yang dipelajari pada bab ini?','[{\"id\": \"a\", \"text\": \"Prinsip Dasar & Aplikasi Teknik Mesin\"}, {\"id\": \"b\", \"text\": \"Hukum Kimia Organik\"}, {\"id\": \"c\", \"text\": \"Pemrograman Akuntansi\"}, {\"id\": \"d\", \"text\": \"Biologi Seluler\"}]','[\"a\"]','Pembahasan materi Modul 7 menekankan pada penerapan konsep rekayasa mekanik.','Prinsip Dasar & Aplikasi Teknik Mesin','Hukum Kimia Organik','Pemrograman Akuntansi','Biologi Seluler','a',50,'2026-09-02 08:07:09','2026-09-02 08:07:09'),(920,89,'single_choice','Fungsi analisis teknis pada elemen mesin di Modul 7 adalah untuk meminimalkan:','[{\"id\": \"a\", \"text\": \"Risiko kegagalan struktur dan keausan dini\"}, {\"id\": \"b\", \"text\": \"Jumlah karyawan produksi\"}, {\"id\": \"c\", \"text\": \"Penggunaan tegangan listrik AC\"}, {\"id\": \"d\", \"text\": \"Kapasitas penyimpan memori RAM\"}]','[\"a\"]','Perancangan elemen mesin bertujuan memastikan keamanan operasional dan ketahanan komponen.','Risiko kegagalan struktur dan keausan dini','Jumlah karyawan produksi','Penggunaan tegangan listrik AC','Kapasitas penyimpan memori RAM','a',50,'2026-09-02 08:07:09','2026-09-02 08:07:09');
/*!40000 ALTER TABLE `quiz_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quizzes`
--

DROP TABLE IF EXISTS `quizzes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `quizzes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint unsigned DEFAULT NULL,
  `course_meeting_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'quiz',
  `parent_quiz_id` bigint unsigned DEFAULT NULL,
  `duration_minutes` int NOT NULL DEFAULT '15',
  `max_attempts` int NOT NULL DEFAULT '1',
  `layout` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all_in_one',
  `grading_method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'highest',
  `passcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `available_at` timestamp NULL DEFAULT NULL,
  `expired_at` timestamp NULL DEFAULT NULL,
  `shuffle_questions` tinyint(1) NOT NULL DEFAULT '0',
  `shuffle_options` tinyint(1) NOT NULL DEFAULT '0',
  `feedback_visibility` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'after_submit',
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `quizzes_course_meeting_id_foreign` (`course_meeting_id`),
  KEY `quizzes_course_id_foreign` (`course_id`),
  KEY `quizzes_parent_quiz_id_foreign` (`parent_quiz_id`),
  CONSTRAINT `quizzes_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quizzes_course_meeting_id_foreign` FOREIGN KEY (`course_meeting_id`) REFERENCES `course_meetings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `quizzes_parent_quiz_id_foreign` FOREIGN KEY (`parent_quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=90 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quizzes`
--

LOCK TABLES `quizzes` WRITE;
/*!40000 ALTER TABLE `quizzes` DISABLE KEYS */;
INSERT INTO `quizzes` VALUES (6,2,18,'Modul 2 Test: Transmisi Roda Gigi & Shaft','Evaluasi pemahaman materi modul 2.','modul_test',NULL,15,1,'all_in_one','highest',NULL,NULL,NULL,0,0,'after_submit','published','2026-08-24 01:06:37','2026-08-24 01:06:37'),(8,3,34,'Modul 2 Test: Transmisi Roda Gigi & Shaft','Evaluasi pemahaman materi modul 2.','modul_test',NULL,15,1,'all_in_one','highest',NULL,NULL,NULL,0,0,'after_submit','published','2026-08-24 01:06:38','2026-08-24 01:06:38'),(9,1,1,'Pre-Test Evaluasi Awal [TMS101]','Pre-test terpadu untuk mengukur pemahaman awal mahasiswa sebelum pembelajaran.','pre_test',NULL,30,1,'all_in_one','highest',NULL,'2026-09-01 19:15:00','2026-10-01 20:15:00',1,1,'after_submit','published','2026-08-25 21:17:14','2026-09-01 21:10:27'),(10,1,16,'Post-Test Evaluasi Akhir [TMS101]','Post-test terpadu untuk mengukur hasil akhir pembelajaran mahasiswa.','post_test',9,30,1,'all_in_one','highest',NULL,'2026-09-15 20:15:00','2026-10-16 20:15:00',1,1,'after_submit','draft','2026-08-25 21:17:14','2026-09-01 21:10:27'),(56,NULL,4,'4',NULL,'modul_test',NULL,15,1,'one_per_page','highest',NULL,NULL,NULL,1,0,'after_submit','published','2026-08-31 19:38:38','2026-08-31 19:38:38'),(57,2,17,'Pre-Test: Evaluasi Pembelajaran Sistem Transmisi','Pre-test terpadu untuk mengukur pemahaman awal mahasiswa sebelum pembelajaran.','pre_test',NULL,30,1,'all_in_one','highest',NULL,NULL,NULL,0,0,'after_submit','draft','2026-08-31 21:08:13','2026-08-31 21:13:58'),(58,2,32,'Post-Test: Evaluasi Pembelajaran Sistem Transmisi','Post-test terpadu untuk mengukur hasil akhir pembelajaran mahasiswa.','post_test',57,30,1,'all_in_one','highest',NULL,NULL,NULL,0,0,'after_submit','draft','2026-08-31 21:08:13','2026-08-31 21:08:13'),(59,3,33,'Pre-Test: Evaluasi Pembelajaran Termodinamika Teknik','Pre-test terpadu untuk mengukur pemahaman awal mahasiswa sebelum pembelajaran.','pre_test',NULL,30,1,'all_in_one','highest',NULL,NULL,NULL,0,0,'after_submit','draft','2026-08-31 21:08:13','2026-08-31 21:13:58'),(60,3,48,'Post-Test: Evaluasi Pembelajaran Termodinamika Teknik','Post-test terpadu untuk mengukur hasil akhir pembelajaran mahasiswa.','post_test',59,30,1,'all_in_one','highest',NULL,NULL,NULL,0,0,'after_submit','draft','2026-08-31 21:08:13','2026-08-31 21:08:13'),(85,NULL,2,'Test',NULL,'modul_test',NULL,15,1,'one_per_page','highest',NULL,'2026-09-02 04:00:00','2026-09-02 08:05:00',1,1,'after_submit','published','2026-09-01 20:58:21','2026-09-01 21:08:42'),(86,NULL,3,'Test 3',NULL,'modul_test',NULL,15,1,'all_in_one','highest',NULL,'2026-09-02 06:00:00','2026-09-02 07:00:00',0,0,'after_submit','published','2026-09-02 06:24:59','2026-09-02 06:24:59'),(87,NULL,5,'Test 5',NULL,'modul_test',NULL,15,1,'one_per_page','highest',NULL,'2026-09-02 07:00:00','2026-09-02 08:00:00',0,0,'after_submit','published','2026-09-02 07:10:17','2026-09-02 07:10:17'),(88,NULL,6,'TEST 6',NULL,'modul_test',NULL,30,1,'one_per_page','highest','123456','2026-09-02 07:00:00','2026-09-02 09:00:00',0,0,'after_submit','published','2026-09-02 07:40:17','2026-09-02 07:40:17'),(89,NULL,7,'test 7',NULL,'modul_test',NULL,15,1,'one_per_page','highest',NULL,'2026-09-02 08:00:00','2026-09-02 09:00:00',0,0,'after_submit','published','2026-09-02 08:07:09','2026-09-02 08:07:09');
/*!40000 ALTER TABLE `quizzes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
INSERT INTO `sessions` VALUES ('36z9T0RgixYpPtGK0ANkHZLAiadtMjrvooprjOEZ',4,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUmNoNEhVZmk1Nks5d01PYUFHbmtJRlhMS21QMElHVnNRQmdsaklwciI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zdHVkZW50L2Rhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjQ7fQ==',1788340897);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dosen',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `study_program` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `class_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator LMS','admin@lms.ac.id','admin',NULL,NULL,NULL,NULL,NULL,'$2y$12$8YYtDI.jR5g.V7s.PJ.WiezN3NxrdrsUcVGbowakoCssmi23t87Qm',NULL,'2026-08-24 01:06:35','2026-08-30 05:01:32'),(2,'Budi Santoso','dosen@lms.ac.id','dosen',NULL,NULL,NULL,NULL,NULL,'$2y$12$3eI9g5we0LroUISrT8DP1uGT5HNCHhR60bKAEsS7AQBmzIVUJGipe',NULL,'2026-08-24 01:06:35','2026-08-24 01:06:35'),(3,'Ahmad Fauzi','ahmad@lms.ac.id','dosen',NULL,NULL,NULL,NULL,NULL,'$2y$12$uys74NGlcbxdcQkY.a0qBu./Eg.JG./wHXkKCWdi9XnZcRUEXbF8G',NULL,'2026-08-24 01:06:35','2026-08-24 01:06:35'),(4,'Mahasiswa 1','student1@lms.ac.id','mahasiswa',NULL,'20260101','Teknik Mesin','TM-3A',NULL,'$2y$12$VWnPYFKZZQlwtis3fuKZiOLlkZlp6ADpq9XOMFspqCyxj2HAFRpbi',NULL,'2026-08-24 01:06:35','2026-08-24 01:06:35'),(5,'Mahasiswa 2','student2@lms.ac.id','mahasiswa',NULL,'20260102','Teknik Mesin','TM-3A',NULL,'$2y$12$BLgYCtjc3j1C3botWVCWieuRq2uqlUxukpiWiQ2Y1SYXHQFTzrMOq',NULL,'2026-08-24 01:06:36','2026-08-24 01:06:36'),(6,'Mahasiswa 3','student3@lms.ac.id','mahasiswa',NULL,'20260103','Teknik Mesin','TM-3A',NULL,'$2y$12$IOgb9nDqYg7ahWAAoAHD9OgWJgQBf7H1aBKQsyQuMc07e1VA/hH2y',NULL,'2026-08-24 01:06:36','2026-08-24 01:06:36'),(7,'Mahasiswa 4','student4@lms.ac.id','mahasiswa',NULL,'20260104','Teknik Mesin','TM-3A',NULL,'$2y$12$4gOhzA2l8uMghDGw./6LjOqiouX8wU5UAYgzpxj5qUZd8UiNua8/m',NULL,'2026-08-24 01:06:36','2026-08-24 01:06:36'),(8,'Mahasiswa 5','student5@lms.ac.id','mahasiswa',NULL,'20260105','Teknik Mesin','TM-3A',NULL,'$2y$12$nv/cvUSPlxJ79F8a8uNk0eLpOBDSZ63etfTwchnTx6vIkKcT8hOXW',NULL,'2026-08-24 01:06:37','2026-08-24 01:06:37'),(9,'Muhammad Reishi Fauzi','f@gmail.com','mahasiswa',NULL,'2341760012','Teknik Mesin','TM-4E',NULL,'$2y$12$aMHQyvAodYAJDoMSHsZIMOanGRQNnxJOyTRrUiLoPRsRClHOWSPQC',NULL,'2026-08-26 20:13:44','2026-08-26 20:13:44');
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

-- Dump completed on 2026-09-02 18:17:50
