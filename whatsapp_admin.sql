-- MariaDB dump 10.19  Distrib 10.4.21-MariaDB, for osx10.10 (x86_64)
--
-- Host: 127.0.0.1    Database: whatsapp_admin
-- ------------------------------------------------------
-- Server version	10.4.21-MariaDB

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
-- Table structure for table `agenda_blocks`
--

DROP TABLE IF EXISTS `agenda_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `agenda_blocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `starts_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `all_day` tinyint(1) NOT NULL DEFAULT 0,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `client_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agenda_blocks_client_id_foreign` (`client_id`),
  CONSTRAINT `agenda_blocks_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `agenda_blocks`
--

LOCK TABLES `agenda_blocks` WRITE;
/*!40000 ALTER TABLE `agenda_blocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `agenda_blocks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointment_payments`
--

DROP TABLE IF EXISTS `appointment_payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointment_payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `appointment_id` bigint(20) unsigned NOT NULL,
  `type` enum('abono','final') COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('efectivo','transferencia','tarjeta','otro') COLLATE utf8mb4_unicode_ci NOT NULL,
  `paid_at` datetime NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointment_payments_appointment_id_foreign` (`appointment_id`),
  CONSTRAINT `appointment_payments_appointment_id_foreign` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment_payments`
--

LOCK TABLES `appointment_payments` WRITE;
/*!40000 ALTER TABLE `appointment_payments` DISABLE KEYS */;
INSERT INTO `appointment_payments` VALUES (1,1,'abono',20000.00,'efectivo','2026-04-03 09:00:00','Abono inicial','2026-04-04 08:12:08','2026-04-04 08:12:08'),(2,2,'final',50000.00,'efectivo','2026-04-01 10:00:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(3,5,'final',45000.00,'efectivo','2026-03-23 15:00:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(4,6,'final',120000.00,'efectivo','2026-03-20 17:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(5,8,'abono',18000.00,'efectivo','2026-03-10 16:30:00','Abono inicial','2026-04-04 08:12:08','2026-04-04 08:12:08'),(6,10,'final',45000.00,'efectivo','2026-02-21 17:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(7,11,'abono',20000.00,'efectivo','2026-02-08 14:00:00','Abono inicial','2026-04-04 08:12:08','2026-04-04 08:12:08'),(8,13,'final',120000.00,'efectivo','2026-01-19 15:00:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(9,15,'final',40000.00,'efectivo','2026-04-02 15:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(10,16,'final',25000.00,'efectivo','2026-03-31 15:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(11,17,'abono',10000.00,'efectivo','2026-03-28 17:00:00','Abono inicial','2026-04-04 08:12:08','2026-04-04 08:12:08'),(12,18,'final',80000.00,'efectivo','2026-03-25 09:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(13,19,'final',80000.00,'efectivo','2026-03-17 09:00:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(14,20,'final',80000.00,'efectivo','2026-03-13 11:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(15,21,'final',25000.00,'efectivo','2026-03-05 09:30:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(16,22,'abono',8000.00,'efectivo','2026-02-18 16:30:00','Abono inicial','2026-04-04 08:12:08','2026-04-04 08:12:08'),(17,23,'final',25000.00,'efectivo','2026-02-13 17:00:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(18,24,'final',25000.00,'efectivo','2026-02-03 09:00:00','Pago completo','2026-04-04 08:12:08','2026-04-04 08:12:08'),(19,25,'final',40000.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 08:14:13','2026-04-04 08:14:13'),(20,26,'abono',20.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 08:20:41','2026-04-04 08:20:41'),(21,28,'final',120.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 09:11:34','2026-04-04 09:11:34'),(22,26,'final',20.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 09:11:54','2026-04-04 09:11:54'),(23,1,'final',20000.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 09:25:52','2026-04-04 09:25:52'),(24,31,'abono',20.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 23:43:08','2026-04-04 23:43:08'),(25,32,'abono',20.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-04 23:43:28','2026-04-04 23:43:28'),(26,32,'final',60.00,'efectivo','2026-04-04 00:00:00',NULL,'2026-04-05 00:50:45','2026-04-05 00:50:45'),(27,33,'final',200.00,'efectivo','2026-04-06 00:00:00',NULL,'2026-04-06 05:58:19','2026-04-06 05:58:19'),(28,34,'final',25.00,'efectivo','2026-04-06 00:00:00',NULL,'2026-04-06 05:58:24','2026-04-06 05:58:24'),(29,35,'final',35.00,'efectivo','2026-04-06 00:00:00',NULL,'2026-04-06 05:58:44','2026-04-06 05:58:44'),(30,36,'abono',15.00,'efectivo','2026-04-06 00:00:00',NULL,'2026-04-06 05:58:56','2026-04-06 05:58:56');
/*!40000 ALTER TABLE `appointment_payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointments`
--

DROP TABLE IF EXISTS `appointments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `contact_id` bigint(20) unsigned NOT NULL,
  `service_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scheduled_at` datetime NOT NULL,
  `ends_at` datetime NOT NULL,
  `status` enum('pending','confirmed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_event_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reminder_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `appointments_client_id_foreign` (`client_id`),
  KEY `appointments_contact_id_foreign` (`contact_id`),
  KEY `appointments_service_id_foreign` (`service_id`),
  CONSTRAINT `appointments_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `appointments_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointments`
--

LOCK TABLES `appointments` WRITE;
/*!40000 ALTER TABLE `appointments` DISABLE KEYS */;
INSERT INTO `appointments` VALUES (1,2,4,9,'Peinado — Laura Martínez','2026-04-03 09:00:00','2026-04-03 10:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(2,2,5,9,'Peinado — Sofía Rodríguez','2026-04-01 10:00:00','2026-04-01 11:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(3,2,5,6,'Pedicure — Sofía Rodríguez','2026-03-30 15:30:00','2026-03-30 16:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(4,2,5,9,'Peinado — Sofía Rodríguez','2026-03-27 12:00:00','2026-03-27 13:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(5,2,4,8,'Corte femenino — Laura Martínez','2026-03-23 15:00:00','2026-03-23 15:45:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(6,2,4,7,'Tinte — Laura Martínez','2026-03-20 17:30:00','2026-03-20 19:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(7,2,5,7,'Tinte — Sofía Rodríguez','2026-03-15 14:30:00','2026-03-15 16:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(8,2,4,8,'Corte femenino — Laura Martínez','2026-03-10 16:30:00','2026-03-10 17:15:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(9,2,5,9,'Peinado — Sofía Rodríguez','2026-02-28 16:00:00','2026-02-28 17:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(10,2,5,8,'Corte femenino — Sofía Rodríguez','2026-02-21 17:30:00','2026-02-21 18:15:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(11,2,5,9,'Peinado — Sofía Rodríguez','2026-02-08 14:00:00','2026-02-08 15:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(12,2,5,7,'Tinte — Sofía Rodríguez','2026-02-01 15:00:00','2026-02-01 17:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(13,2,5,7,'Tinte — Sofía Rodríguez','2026-01-19 15:00:00','2026-01-19 17:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(14,2,5,7,'Tinte — Sofía Rodríguez','2026-01-14 11:00:00','2026-01-14 13:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(15,1,2,2,'Corte + barba — Andrés García','2026-04-02 15:30:00','2026-04-02 16:15:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(16,1,1,1,'Corte de cabello — Juan Pérez','2026-03-31 15:30:00','2026-03-31 16:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(17,1,3,1,'Corte de cabello — Miguel Torres','2026-03-28 17:00:00','2026-03-28 17:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(18,1,3,4,'Coloración — Miguel Torres','2026-03-25 09:30:00','2026-03-25 11:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(19,1,3,4,'Coloración — Miguel Torres','2026-03-17 09:00:00','2026-03-17 10:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(20,1,2,4,'Coloración — Andrés García','2026-03-13 11:30:00','2026-03-13 13:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(21,1,3,1,'Corte de cabello — Miguel Torres','2026-03-05 09:30:00','2026-03-05 10:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(22,1,2,3,'Afeitado clásico — Andrés García','2026-02-18 16:30:00','2026-02-18 17:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(23,1,2,1,'Corte de cabello — Andrés García','2026-02-13 17:00:00','2026-02-13 17:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(24,1,2,1,'Corte de cabello — Andrés García','2026-02-03 09:00:00','2026-02-03 09:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(25,2,4,6,'Pedicure','2026-04-04 08:00:00','2026-04-04 09:00:00','cancelled',NULL,NULL,NULL,'2026-04-04 08:14:09','2026-04-04 09:11:49'),(26,2,6,6,'Pedicure','2026-04-04 12:00:00','2026-04-04 13:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:16:10','2026-04-04 08:16:10'),(27,2,7,5,'Manicure','2026-04-04 14:45:00','2026-04-04 15:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 08:20:27','2026-04-04 08:20:27'),(28,2,4,7,'Tinte','2026-04-06 08:00:00','2026-04-06 10:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 09:11:29','2026-04-04 09:11:29'),(29,1,2,1,'Corte de cabello','2026-04-05 08:00:00','2026-04-05 08:30:00','cancelled',NULL,NULL,NULL,'2026-04-04 23:36:55','2026-04-04 23:37:02'),(30,2,4,8,'Corte femenino','2026-04-04 17:00:00','2026-04-04 17:45:00','confirmed',NULL,NULL,NULL,'2026-04-04 23:37:15','2026-04-04 23:37:15'),(31,1,2,2,'Corte + barba','2026-04-05 07:00:00','2026-04-05 07:45:00','cancelled',NULL,NULL,NULL,'2026-04-04 23:43:01','2026-04-04 23:43:13'),(32,1,2,4,'Coloración','2026-04-06 08:00:00','2026-04-06 09:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 23:43:21','2026-04-04 23:43:21'),(33,1,2,3,'Afeitado clásico','2026-04-07 09:00:00','2026-04-07 09:30:00','confirmed',NULL,NULL,NULL,'2026-04-04 23:43:43','2026-04-04 23:43:43'),(34,1,8,1,'Corte de cabello','2026-04-06 09:30:00','2026-04-06 10:00:00','confirmed',NULL,NULL,NULL,'2026-04-04 23:53:54','2026-04-04 23:53:54'),(35,2,4,5,'Manicure','2026-04-07 08:00:00','2026-04-07 08:45:00','confirmed',NULL,NULL,NULL,'2026-04-06 05:58:40','2026-04-06 05:58:40'),(36,2,4,8,'Corte femenino','2026-04-08 09:00:00','2026-04-08 09:45:00','confirmed',NULL,NULL,NULL,'2026-04-06 05:58:50','2026-04-06 05:58:50');
/*!40000 ALTER TABLE `appointments` ENABLE KEYS */;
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
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0','i:1;',1775451541),('laravel-cache-da4b9237bacccdf19c0760cab7aec4a8359010b0:timer','i:1775451541;',1775451541);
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
  `expiration` bigint(20) NOT NULL,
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
-- Table structure for table `client_schedules`
--

DROP TABLE IF EXISTS `client_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `opens_at` time NOT NULL,
  `closes_at` time NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_schedules_client_id_day_of_week_unique` (`client_id`,`day_of_week`),
  CONSTRAINT `client_schedules_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_schedules`
--

LOCK TABLES `client_schedules` WRITE;
/*!40000 ALTER TABLE `client_schedules` DISABLE KEYS */;
INSERT INTO `client_schedules` VALUES (1,2,0,'08:00:00','18:00:00',0,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(2,2,1,'08:00:00','18:00:00',1,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(3,2,2,'08:00:00','18:00:00',1,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(4,2,3,'08:00:00','18:00:00',1,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(5,2,4,'08:00:00','18:00:00',1,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(6,2,5,'08:00:00','18:00:00',1,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(7,2,6,'08:00:00','18:00:00',1,'2026-04-04 08:13:17','2026-04-04 08:13:57'),(8,1,0,'08:00:00','18:00:00',0,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(9,1,1,'08:00:00','18:00:00',1,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(10,1,2,'08:00:00','18:00:00',1,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(11,1,3,'08:00:00','18:00:00',1,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(12,1,4,'08:00:00','18:00:00',1,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(13,1,5,'08:00:00','18:00:00',1,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(14,1,6,'08:00:00','18:00:00',0,'2026-04-04 08:13:30','2026-04-04 08:13:30'),(15,4,0,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00'),(16,4,1,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00'),(17,4,2,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00'),(18,4,3,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00'),(19,4,4,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00'),(20,4,5,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00'),(21,4,6,'08:00:00','18:00:00',1,'2026-04-06 09:59:00','2026-04-06 09:59:00');
/*!40000 ALTER TABLE `client_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `client_user`
--

DROP TABLE IF EXISTS `client_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_user` (
  `client_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`client_id`,`user_id`),
  KEY `client_user_user_id_foreign` (`user_id`),
  CONSTRAINT `client_user_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `client_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `client_user`
--

LOCK TABLES `client_user` WRITE;
/*!40000 ALTER TABLE `client_user` DISABLE KEYS */;
INSERT INTO `client_user` VALUES (1,3),(2,3);
/*!40000 ALTER TABLE `client_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clients` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_number_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `wa_access_token` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_calendar_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `portal_token` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tenant_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clients_phone_number_id_unique` (`phone_number_id`),
  UNIQUE KEY `clients_portal_token_unique` (`portal_token`),
  KEY `clients_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `clients_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Barbería Don Luis','','a@g.com','logos/rhhZOOazNLemKRSJ35UmVRY1Sp5P9fxsuKQ0AdpG.jpg','orem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.','Calle 95 #71-45','1234567889','EAAAAAAAAAA','','08b85fa0-1249-4d37-9b2c-4f521f266fe1',1,'2026-04-04 08:12:08','2026-04-06 09:53:02',2),(2,'Salón Belleza Total','','p@g.com','logos/jWROzZPpNZIBzpX9zfoTRblRqPafvGb9uWu6lNxq.jpg','orem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.','Calle 123','32442424234','EAAA2342342334234234234','','8ac9f3e2-1f53-4542-a3e6-862f212ca01a',1,'2026-04-04 08:12:08','2026-04-06 09:53:21',2),(3,'Negocio 1','negocio@gmail.com',NULL,'logos/3GPFkAHOXmw8ieXkljpnlqhim2Lg58tCYa3Nok9q.jpg','negocio','Calle 127','3016070088','EAAXXXXXXXXXXXX','','e49c3bcc-c2ba-41fe-92e4-5921a564bbaf',1,'2026-04-04 09:24:17','2026-04-04 09:24:17',4),(4,'Luisa Manicurista','mani@gmail.com',NULL,'logos/nBd1klba2X3nwdFgyZ6a5UJ5u5QNnVklu0eXre4g.jpg','manicurista','Calle 127','',NULL,'','5914bc84-1ac6-4f66-aa9f-f4fd7863db2c',1,'2026-04-06 09:26:51','2026-04-06 09:53:11',2);
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_seen_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `contacts_client_id_phone_unique` (`client_id`,`phone`),
  CONSTRAINT `contacts_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (1,1,'+573001234567','Juan Pérez',NULL,'2026-04-04 07:12:08','2026-04-04 08:12:08','2026-04-04 08:12:08'),(2,1,'+573009876543','Andrés García',NULL,'2026-04-04 07:32:08','2026-04-04 08:12:08','2026-04-04 08:12:08'),(3,1,'+573005554433','Miguel Torres',NULL,'2026-04-04 07:52:08','2026-04-04 08:12:08','2026-04-04 08:12:08'),(4,2,'+573012345678','Laura Martínez',NULL,'2026-04-04 07:22:08','2026-04-04 08:12:08','2026-04-04 08:12:08'),(5,2,'+573018765432','Sofía Rodríguez',NULL,'2026-04-04 07:50:08','2026-04-04 08:12:08','2026-04-04 08:12:08'),(6,2,'30000000','Mama','ma@gmail.com',NULL,'2026-04-04 08:16:10','2026-04-04 08:16:10'),(7,2,'300000000','Papa','op@gmail.com',NULL,'2026-04-04 08:20:27','2026-04-04 08:20:27'),(8,1,'333333333','d','f@f.com',NULL,'2026-04-04 23:53:54','2026-04-04 23:53:54');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `conversations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `contact_id` bigint(20) unsigned NOT NULL,
  `status` enum('open','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `unread_count` int(10) unsigned NOT NULL DEFAULT 0,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `last_message_body` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `conversations_client_id_contact_id_unique` (`client_id`,`contact_id`),
  KEY `conversations_contact_id_foreign` (`contact_id`),
  CONSTRAINT `conversations_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `conversations_contact_id_foreign` FOREIGN KEY (`contact_id`) REFERENCES `contacts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversations`
--

LOCK TABLES `conversations` WRITE;
/*!40000 ALTER TABLE `conversations` DISABLE KEYS */;
INSERT INTO `conversations` VALUES (1,1,1,'resolved',0,'2026-04-04 07:45:08','Claro! ¿Para qué servicio?','2026-04-04 08:12:08','2026-04-05 20:11:29'),(3,1,3,'resolved',0,'2026-04-04 07:24:08','El combo corte + barba está en $25.000','2026-04-04 08:12:08','2026-04-04 08:12:08'),(4,2,4,'open',0,'2026-04-04 08:07:08','Sí tenemos a las 4pm y 5:30pm 💅','2026-04-04 08:12:08','2026-04-05 20:11:40');
/*!40000 ALTER TABLE `conversations` ENABLE KEYS */;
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
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` bigint(20) unsigned NOT NULL,
  `direction` enum('inbound','outbound') COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wa_message_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('text','image','audio','document') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `media_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `messages_wa_message_id_unique` (`wa_message_id`),
  KEY `messages_conversation_id_foreign` (`conversation_id`),
  CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,1,'inbound','Hola! quiero agendar una cita','demo_69d081884ff42','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(2,1,'outbound','¿Para qué servicio?','demo_69d08188501dd','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(3,1,'outbound','Claro! ¿Para qué servicio?','demo_69d08188503df','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(7,3,'inbound','¿Cuál es el precio del corte + barba?','demo_69d081885123d','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(8,3,'outbound','¿Para qué servicio?','demo_69d0818851386','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(9,3,'outbound','El combo corte + barba está en $25.000','demo_69d08188514de','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(10,4,'inbound','Buenas! ¿tienen disponibilidad para manicure hoy?','demo_69d08188519f3','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08'),(11,4,'outbound','Sí tenemos a las 4pm y 5:30pm 💅','demo_69d0818851bfd','text',NULL,'2026-04-04 08:12:08','2026-04-04 08:12:08');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_04_02_043419_create_clients_table',1),(5,'2026_04_02_043422_add_role_to_users_table',1),(6,'2026_04_02_043422_create_client_user_table',1),(7,'2026_04_02_043422_create_services_table',1),(8,'2026_04_02_050021_create_contacts_table',1),(9,'2026_04_02_050038_create_conversations_table',1),(10,'2026_04_02_050038_create_messages_table',1),(11,'2026_04_02_052545_create_appointments_table',1),(12,'2026_04_02_062157_add_last_message_body_to_conversations_table',1),(13,'2026_04_03_192816_add_price_to_services_table',1),(14,'2026_04_03_192816_create_agenda_blocks_table',1),(15,'2026_04_03_192817_create_appointment_payments_table',1),(16,'2026_04_03_195358_add_client_id_to_agenda_blocks_table',1),(17,'2026_04_03_203434_add_extra_fields_to_clients_table',1),(18,'2026_04_03_204512_change_description_to_text_in_clients_table',1),(19,'2026_04_03_210000_create_tenants_and_add_tenant_id',1),(20,'2026_04_03_210001_add_superadmin_role_to_users',1),(21,'2026_04_03_210002_make_clients_tenant_id_required',1),(22,'2026_04_03_213133_add_booking_fields_to_clients_and_contacts',1),(23,'2026_04_03_213133_create_client_schedules_table',1),(24,'2026_04_03_220000_add_reminder_sent_at_to_appointments',1),(25,'2026_04_04_033905_add_soft_deletes_to_tenants_table',2),(26,'2026_04_05_000000_create_whatsapp_provision_requests_table',3),(27,'2026_04_06_000000_set_defaults_on_clients_wa_fields',4),(28,'2026_04_06_000001_add_avatar_to_users_table',5);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `duration_minutes` int(10) unsigned NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `services_client_id_foreign` (`client_id`),
  CONSTRAINT `services_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,1,'Corte de cabello',30,25.00,1,'2026-04-04 08:12:08','2026-04-04 08:20:57'),(2,1,'Corte + barba',45,40.00,1,'2026-04-04 08:12:08','2026-04-04 08:20:53'),(3,1,'Afeitado clásico',30,200.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:04'),(4,1,'Coloración',90,80.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:00'),(5,2,'Manicure',45,35.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:15'),(6,2,'Pedicure',60,40.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:19'),(7,2,'Tinte',120,120.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:27'),(8,2,'Corte femenino',45,45.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:11'),(9,2,'Peinado',60,50.00,1,'2026-04-04 08:12:08','2026-04-04 08:21:23'),(10,4,'nuevo',30,30.00,1,'2026-04-06 09:58:57','2026-04-06 09:58:57');
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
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
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
INSERT INTO `sessions` VALUES ('0ROdqRON2ElSSQMOXhvkT11ZJs4Dif6DndCYf5gK',2,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJNV1d5R1YxdWo1anNRSVRDZWVyV0JSRVhMaFpZR2xwemZackFTMGZqIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9kYXNoYm9hcmQiLCJyb3V0ZSI6ImRhc2hib2FyZCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoyfQ==',1775445723),('xL1MoKtqZMO4lRjEigMvnJ1nN2nf3hTZKq3zSPLq',2,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJCM3FmVEVqSmFlZzc2NmdjM3pkTlptcVJ1emRsZDNhemVzNHFPZ0hrIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvbG9jYWxob3N0OjgwMDBcL2FnZW5kYSIsInJvdXRlIjoiY2FsZW5kYXIifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjJ9',1775451546);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tenants`
--

DROP TABLE IF EXISTS `tenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tenants` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tenants_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tenants`
--

LOCK TABLES `tenants` WRITE;
/*!40000 ALTER TABLE `tenants` DISABLE KEYS */;
INSERT INTO `tenants` VALUES (1,'Default','default',1,'2026-04-04 08:12:07','2026-04-04 08:46:29','2026-04-04 08:46:29'),(2,'Organización 1','demo',1,'2026-04-04 08:12:07','2026-04-04 08:38:24',NULL),(3,'Organization 2','organization-2',1,'2026-04-04 08:29:02','2026-04-04 08:29:02',NULL),(4,'Burusas Cakes','burusas-cakes-4QjO',1,'2026-04-04 08:47:42','2026-04-04 08:47:42',NULL);
/*!40000 ALTER TABLE `tenants` ENABLE KEYS */;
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
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` enum('admin','agent','superadmin') COLLATE utf8mb4_unicode_ci DEFAULT 'agent',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tenant_id` bigint(20) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_tenant_id_foreign` (`tenant_id`),
  CONSTRAINT `users_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Super Admin','superadmin@admin.com',NULL,'superadmin',1,'2026-04-04 08:12:07','$2y$12$SpLpA6xEw3gYJlEuP5I0ROFuRJ86z085Fi9FlmFTi8cnz3r935zgG','lWpNGDhZWHKVkVBQpWzUdPh2gz3EAJPoRbL2CtGcXjnBwT45xRTt7LcirFcG','2026-04-04 08:12:07','2026-04-04 08:12:07',NULL),(2,'Admin','admin@admin.com','avatars/sQ1l2mumkaAUhwMNejmAaXkyD9Ve4EUyE9pNXuli.jpg','admin',1,'2026-04-04 08:12:08','$2y$12$affZbn3Idhcr1uW06A5RWeO1d5tqzEQfNObbC1OcFwDzCJ1d2M2Oq','NDy65vSxwECSTb4BjcOY3xvN89Ds7s0QiRNU09j7eN2aBU2IDgV7uhyfOvis','2026-04-04 08:12:08','2026-04-06 09:57:51',2),(3,'Carlos Agente','agente@admin.com','avatars/alLCoTOXw4RDftcAEDuoLPKBiKrc8EugaHPbLke7.jpg','agent',1,'2026-04-04 08:12:08','$2y$12$eu4BxiB7T3E98wxc/6Kx5OsaggsPwyKV8nljrArKQgXFlXSrHY5EG','WUvP3zg28H','2026-04-04 08:12:08','2026-04-06 09:58:02',2),(4,'Armando','armando@gmail.com',NULL,'admin',1,'2026-04-04 08:50:41','$2y$12$i6a65v9QBWbTR.u0PP.S/e5fdc9.CCKTa1jEknNLZnj4ertf3jW1C',NULL,'2026-04-04 08:29:02','2026-04-04 08:50:41',3),(5,'Driana Viloria','driana@gmail.com',NULL,'admin',1,'2026-04-04 08:50:41','$2y$12$s.kJfzkPhHvrY5sB7pEQWe9ZVJWUVKwa5SOtF8OKnEHaLC5QX8mru','52sOoWro3FqPMpaJdUViaq5Rlen2QxWYEawwOGJbqUpj54XQsBP6531DjyA8','2026-04-04 08:47:42','2026-04-04 08:50:41',4),(6,'Maria','armandojose@gmail.com',NULL,'agent',1,'2026-04-04 23:15:26','$2y$12$XnC7032ZqL31/Tg6eWwJHOURKIWU9oAawDUWXKguEc4pXalOTzlKS',NULL,'2026-04-04 09:02:38','2026-04-04 23:15:26',4),(7,'Armando Zabala','armandozabala@gmail.com',NULL,'superadmin',1,'2026-04-06 09:08:19','$2y$12$RSC.jJmllPtH29abZ8uLhOBXenNiIIlkp1h4afsLOfJvYB.CD0Kye',NULL,'2026-04-06 09:08:19','2026-04-06 09:08:19',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `whatsapp_provision_requests`
--

DROP TABLE IF EXISTS `whatsapp_provision_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `whatsapp_provision_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint(20) unsigned NOT NULL,
  `tenant_id` bigint(20) unsigned NOT NULL,
  `requested_by` bigint(20) unsigned NOT NULL,
  `requested_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','processing','completed','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `superadmin_notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `whatsapp_provision_requests_client_id_foreign` (`client_id`),
  KEY `whatsapp_provision_requests_tenant_id_foreign` (`tenant_id`),
  KEY `whatsapp_provision_requests_requested_by_foreign` (`requested_by`),
  CONSTRAINT `whatsapp_provision_requests_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `whatsapp_provision_requests_requested_by_foreign` FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `whatsapp_provision_requests_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `whatsapp_provision_requests`
--

LOCK TABLES `whatsapp_provision_requests` WRITE;
/*!40000 ALTER TABLE `whatsapp_provision_requests` DISABLE KEYS */;
INSERT INTO `whatsapp_provision_requests` VALUES (1,1,2,2,'+573006070088','completed',NULL,'2026-04-06 09:06:11','2026-04-06 09:05:23','2026-04-06 09:06:11');
/*!40000 ALTER TABLE `whatsapp_provision_requests` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-06  0:05:45
