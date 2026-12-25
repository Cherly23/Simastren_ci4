-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: manajemen_pesantren
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `jadwal`
--

DROP TABLE IF EXISTS `jadwal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jadwal` (
  `id_jadwal` int NOT NULL AUTO_INCREMENT,
  `hari` varchar(20) NOT NULL,
  `jam_mulai` time DEFAULT NULL,
  `jam_selesai` time DEFAULT NULL,
  `id_kitab` int NOT NULL,
  `id_ustadz` int NOT NULL,
  `id_kelas` varchar(10) NOT NULL,
  PRIMARY KEY (`id_jadwal`),
  KEY `fk_jadwal_kitab` (`id_kitab`),
  KEY `fk_jadwal_ustadz` (`id_ustadz`),
  KEY `fk_jadwal_kelas` (`id_kelas`),
  CONSTRAINT `fk_jadwal_kelas` FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`) ON UPDATE CASCADE,
  CONSTRAINT `fk_jadwal_kitab` FOREIGN KEY (`id_kitab`) REFERENCES `kitab` (`id_kitab`) ON UPDATE CASCADE,
  CONSTRAINT `fk_jadwal_ustadz` FOREIGN KEY (`id_ustadz`) REFERENCES `ustadz` (`id_ustadz`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jadwal`
--

LOCK TABLES `jadwal` WRITE;
/*!40000 ALTER TABLE `jadwal` DISABLE KEYS */;
INSERT INTO `jadwal` VALUES (1,'Senin','18:20:00','19:20:00',1,1,'K00001'),(2,'Rabu','18:20:00','20:15:00',2,3,'K000014');
/*!40000 ALTER TABLE `jadwal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kelas`
--

DROP TABLE IF EXISTS `kelas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kelas` (
  `id_kelas` varchar(10) NOT NULL,
  `nama_kelas` varchar(50) NOT NULL,
  `tingkat_pendidikan` varchar(20) DEFAULT NULL,
  `sub_tingkatan` varchar(20) DEFAULT NULL,
  `wali_ustadz_id` int NOT NULL,
  `id_user` int DEFAULT NULL,
  PRIMARY KEY (`id_kelas`),
  UNIQUE KEY `nama_kelas` (`nama_kelas`),
  KEY `fk_kelas_ustadz` (`wali_ustadz_id`),
  KEY `fk_kelas_user` (`id_user`),
  CONSTRAINT `fk_kelas_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_kelas_ustadz` FOREIGN KEY (`wali_ustadz_id`) REFERENCES `ustadz` (`id_ustadz`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kelas`
--

LOCK TABLES `kelas` WRITE;
/*!40000 ALTER TABLE `kelas` DISABLE KEYS */;
INSERT INTO `kelas` VALUES ('K00001','Shifir Awal A','Ula',NULL,1,NULL),('K000014','Tsanawi Tsalits','Wustho',NULL,3,1),('K00002','Shifir Awal B','Ula',NULL,4,1),('K00003','Shifir Awal C','Ula',NULL,5,3);
/*!40000 ALTER TABLE `kelas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kitab`
--

DROP TABLE IF EXISTS `kitab`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kitab` (
  `id_kitab` int NOT NULL AUTO_INCREMENT,
  `nama_kitab` varchar(100) NOT NULL,
  `ustadz_id` int NOT NULL,
  `kelas_id` varchar(10) DEFAULT NULL,
  `kategori_kitab` varchar(100) DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  PRIMARY KEY (`id_kitab`),
  KEY `fk_kitab_ustadz` (`ustadz_id`),
  KEY `fk_kitab_kelas` (`kelas_id`),
  KEY `fk_kitab_user` (`id_user`),
  CONSTRAINT `fk_kitab_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id_kelas`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_kitab_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_kitab_ustadz` FOREIGN KEY (`ustadz_id`) REFERENCES `ustadz` (`id_ustadz`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kitab`
--

LOCK TABLES `kitab` WRITE;
/*!40000 ALTER TABLE `kitab` DISABLE KEYS */;
INSERT INTO `kitab` VALUES (1,'Mabadi Fiqh',1,'K00001',NULL,NULL),(2,'Alfiyah Ibnu Malik',3,'K000014','Nahwu dan Shorf',1),(3,'Fathul Qarib',6,NULL,'Fiqh',1);
/*!40000 ALTER TABLE `kitab` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_login`
--

DROP TABLE IF EXISTS `log_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_login` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `waktu_login` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status_login` varchar(20) DEFAULT 'Sukses',
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_login`
--

LOCK TABLES `log_login` WRITE;
/*!40000 ALTER TABLE `log_login` DISABLE KEYS */;
INSERT INTO `log_login` VALUES (1,'admin@pesantren.com','2026-07-12 13:59:17','Sukses'),(2,'admin@pesantren.com','2026-07-12 14:49:49','Sukses'),(3,'admin@pesantren.com','2026-07-12 15:28:34','Sukses'),(4,'admin@pesantren.com','2026-07-12 16:00:58','Sukses'),(5,'admin@pesantren.com','2026-07-13 07:05:35','Sukses'),(6,'admin@pesantren.com','2026-07-13 07:30:16','Logout'),(7,'admin123@pesantren.com','2026-07-13 07:31:35','Sukses'),(8,'admin123@pesantren.com','2026-07-13 07:36:29','Logout'),(9,'admin@pesantren.com','2026-07-13 07:36:44','Sukses'),(10,'admin@pesantren.com','2026-07-13 08:39:42','Sukses'),(11,'admin@pesantren.com','2026-07-13 08:51:03','Sukses'),(12,'admin@pesantren.com','2026-07-13 08:51:07','Logout'),(13,'admin@pesantren.com','2026-07-13 08:55:43','Sukses'),(14,'admin@pesantren.com','2026-07-13 16:00:32','Sukses'),(15,'admin@pesantren.com','2026-07-15 15:41:32','Sukses'),(16,'admin@pesantren.com','2026-10-07 08:04:52','Gagal'),(17,'admin@pesantren.com','2026-10-07 09:09:07','Sukses'),(18,'admin123@pesantren.com','2026-10-10 10:12:34','Gagal'),(19,'admin123@gmail.com','2026-10-10 10:13:01','Gagal'),(20,'admin123@gmail.com','2026-10-10 10:13:25','Gagal'),(21,'admin123@gmail.com','2026-10-10 10:13:33','Gagal'),(22,'admin123@pesantren.com','2026-10-10 10:14:44','Gagal'),(23,'admin@pesantren.com','2026-10-10 10:15:00','Gagal'),(24,'izamgl@gmail.com','2026-10-10 10:15:53','Sukses'),(25,'izamgl@gmail.com','2026-10-10 10:49:53','Sukses'),(26,'izamgl@gmail.com','2026-10-10 10:50:28','Logout'),(27,'izamgl@gmail.com','2026-10-10 10:52:00','Sukses'),(28,'izamgl@gmail.com','2026-11-02 09:40:24','Sukses'),(29,'izamgl@gmail.com','2026-11-02 09:55:41','Logout'),(30,'izamgl@gmail.com','2026-11-02 09:56:27','Sukses'),(31,'izamgl@gmail.com','2026-11-02 10:36:41','Logout'),(32,'izamgl@gmail.com','2026-11-02 10:37:21','Sukses'),(33,'izamgl@gmail.com','2026-12-07 11:09:38','Sukses'),(34,'izamgl@gmail.com','2026-12-07 11:17:43','Logout'),(35,'izamgl@gmail.com','2026-12-07 11:17:46','Sukses'),(36,'izamgl@gmail.com','2026-12-08 13:18:46','Sukses'),(37,'izamgl@gmail.com','2026-12-08 13:59:29','Sukses'),(38,'izamgl@gmail.com','2026-12-08 13:59:35','Logout'),(39,'izamgl@gmail.com','2026-12-12 14:35:31','Sukses'),(42,'izamgl@gmail.com','2026-12-13 00:21:08','Sukses'),(44,'izamgl@gmail.com','2026-12-13 00:29:57','Sukses');
/*!40000 ALTER TABLE `log_login` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `log_santri`
--

DROP TABLE IF EXISTS `log_santri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `log_santri` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) NOT NULL,
  `waktu_perubahan` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `keterangan` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `log_santri`
--

LOCK TABLES `log_santri` WRITE;
/*!40000 ALTER TABLE `log_santri` DISABLE KEYS */;
INSERT INTO `log_santri` VALUES (1,'izamgl@gmail.com','2026-12-07 12:17:57','Tambah santri: rere (ID: 8)');
/*!40000 ALTER TABLE `log_santri` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orang_tua`
--

DROP TABLE IF EXISTS `orang_tua`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orang_tua` (
  `id_orang_tua` int NOT NULL AUTO_INCREMENT,
  `ayah_nama` varchar(100) DEFAULT NULL,
  `ayah_warga_negara` varchar(50) DEFAULT NULL,
  `ayah_tempat_lahir` varchar(50) DEFAULT NULL,
  `ayah_tanggal_lahir` date DEFAULT NULL,
  `ayah_pendidikan_terakhir` varchar(30) DEFAULT NULL,
  `ayah_pekerjaan` varchar(50) DEFAULT NULL,
  `ayah_no_hp` varchar(15) DEFAULT NULL,
  `ayah_alamat` text,
  `ibu_nama` varchar(100) DEFAULT NULL,
  `ibu_warga_negara` varchar(50) DEFAULT NULL,
  `ibu_tempat_lahir` varchar(50) DEFAULT NULL,
  `ibu_tanggal_lahir` date DEFAULT NULL,
  `ibu_pendidikan_terakhir` varchar(30) DEFAULT NULL,
  `ibu_pekerjaan` varchar(50) DEFAULT NULL,
  `ibu_no_hp` varchar(15) DEFAULT NULL,
  `ibu_alamat` text,
  PRIMARY KEY (`id_orang_tua`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orang_tua`
--

LOCK TABLES `orang_tua` WRITE;
/*!40000 ALTER TABLE `orang_tua` DISABLE KEYS */;
INSERT INTO `orang_tua` VALUES (1,'Bakri','WNI','Nganjuk','1980-05-12','SMA','Wirausaha',NULL,NULL,'Ana','WNI','Kediri','1984-06-12','SMA','Wirausaha',NULL,NULL),(2,'Solihin','WNI','Nganjuk','1980-02-13','SMA','Wirausaha',NULL,NULL,'Lutfi','WNI','Semarang','1986-06-13','SMA','Wirausaha',NULL,NULL),(3,'Ahmad','WNI','Bandung',NULL,NULL,NULL,NULL,NULL,'',NULL,NULL,NULL,NULL,NULL,NULL,NULL),(4,'Aufi',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),(5,'Ahmad',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'Lutfi',NULL,NULL,NULL,NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `orang_tua` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengurus`
--

DROP TABLE IF EXISTS `pengurus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengurus` (
  `id_pengurus` int NOT NULL AUTO_INCREMENT,
  `id_ustadz` int NOT NULL,
  `jabatan` varchar(100) NOT NULL,
  `id_user` int NOT NULL,
  PRIMARY KEY (`id_pengurus`),
  KEY `fk_pengurus_ustadz` (`id_ustadz`),
  KEY `fk_pengurus_user` (`id_user`),
  CONSTRAINT `fk_pengurus_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON UPDATE CASCADE,
  CONSTRAINT `fk_pengurus_ustadz` FOREIGN KEY (`id_ustadz`) REFERENCES `ustadz` (`id_ustadz`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengurus`
--

LOCK TABLES `pengurus` WRITE;
/*!40000 ALTER TABLE `pengurus` DISABLE KEYS */;
INSERT INTO `pengurus` VALUES (2,3,'Lurah Pondok',1),(3,5,'Keamanan',1),(4,6,'Lurah Pondok',1),(5,2,'Lurah Pondok',1),(7,8,'Keamanan',3);
/*!40000 ALTER TABLE `pengurus` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `santri`
--

DROP TABLE IF EXISTS `santri`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `santri` (
  `id_santri` int NOT NULL AUTO_INCREMENT,
  `nis` varchar(20) DEFAULT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `nama_santri` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `kewarganegaraan` enum('WNI','WNA') DEFAULT 'WNI',
  `wali_santri` varchar(50) NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `kelas_id` varchar(10) DEFAULT NULL,
  `kamar` text,
  `status` int DEFAULT '1',
  `id_user` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `id_orang_tua` int DEFAULT NULL,
  PRIMARY KEY (`id_santri`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `uq_santri_nis` (`nis`),
  UNIQUE KEY `uq_santri_nik` (`nik`),
  KEY `fk_santri_kelas` (`kelas_id`),
  KEY `fk_santri_user` (`id_user`),
  KEY `fk_santri_orang_tua` (`id_orang_tua`),
  CONSTRAINT `fk_santri_kelas` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id_kelas`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_santri_orang_tua` FOREIGN KEY (`id_orang_tua`) REFERENCES `orang_tua` (`id_orang_tua`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_santri_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `santri`
--

LOCK TABLES `santri` WRITE;
/*!40000 ALTER TABLE `santri` DISABLE KEYS */;
INSERT INTO `santri` VALUES (1,'S000000001','','Bakar','NGANJUK','2013-01-12','Ds. bonggah Ploso','Laki-laki','WNI','Muhammad','085724972223','','2026-07-12','K00002','Sunan Giri',1,NULL,NULL,'2026-07-12 14:31:42',1),(4,'S000000005','3518132102940009','ainihaaa','Bandung','2008-04-06','Ds. Berbek Ds. Berbek Kab.Nganjuk','Perempuan','WNI','Ahmadd','085899993214','ainiha@gmail.com','2026-07-13','K000014','JannatunAdn',0,1,1,'2026-07-13 08:13:04',3),(5,'S000000006',NULL,'cialin','Nganjuk','2005-03-01','Dsn Macanan Ds Bajulan Kab. Nganjuk','Perempuan','WNI','','',NULL,'2026-07-13',NULL,NULL,1,1,1,'2026-07-13 08:22:08',4),(8,NULL,NULL,'rere','Bandung','2006-06-14','bonggah','Laki-laki','WNI','','',NULL,'2026-12-07','K00002','Sunan Giri',1,3,3,'2026-12-07 12:17:57',5);
/*!40000 ALTER TABLE `santri` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Operator') DEFAULT 'Admin',
  `status` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'admin','admin@pesantren.com','$2y$10$eI0TczfCkl/kmjMukTRGu.bvpKtGuQTJNkQzdCBQF28kAwI9bg2yO','Admin',1),(3,'kaa','izamgl@gmail.com','$2y$10$QaAYhimQwyZZd2S.mj24uO.epyaHc7DHYAV/kt/MY82YgEA8k/Syi','Operator',1),(6,'demo','demo@simastren.local','$2y$10$ecmclwTjgvGtszUDuuxtTunw1ITJo.JFeHj.aqF8ZZHlfu9KENa4.','Admin',1);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ustadz`
--

DROP TABLE IF EXISTS `ustadz`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ustadz` (
  `id_ustadz` int NOT NULL AUTO_INCREMENT,
  `nama_ustadz` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  PRIMARY KEY (`id_ustadz`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ustadz`
--

LOCK TABLES `ustadz` WRITE;
/*!40000 ALTER TABLE `ustadz` DISABLE KEYS */;
INSERT INTO `ustadz` VALUES (1,'Muhammad','Ds. bonggah','Laki-laki',''),(2,'Akbar','Ds. Karangjati','Laki-laki',''),(3,'Aziz','Ds. Bonang','Laki-laki',''),(4,'Mufida','Ds. Peterongan','Perempuan',''),(5,'Tono','Ds. Kenceng','Laki-laki',''),(6,'cher','Dsn Sombron Ds. Loceret Kab.Nganjuk','Perempuan',''),(7,'ziboy','karang asem','Laki-laki','082334768679'),(8,'Fuadi','Paja','Laki-laki','08218572851');
/*!40000 ALTER TABLE `ustadz` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'manajemen_pesantren'
--

--
-- Dumping routines for database 'manajemen_pesantren'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13  8:08:21
