-- CoreVision Systems | MySQL/MariaDB | Impor ke database kosong.
-- Data contoh saja; buat akun dengan php artisan admin:create.

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `beritas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `source` varchar(255) DEFAULT NULL,
  `author` varchar(255) DEFAULT NULL,
  `published_at` date DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `beritas` WRITE;
/*!40000 ALTER TABLE `beritas` DISABLE KEYS */;
INSERT INTO `beritas` VALUES (1,'Penghargaan untuk Proyek Terbaik','Proyek ini telah menerima penghargaan sebagai proyek terbaik dalam kategori inovasi dan keberlanjutan. Tim kami bangga atas \n                pencapaian ini dan berkomitmen untuk terus memberikan solusi yang berdampak positif bagi masyarakat. Dengan dedikasi dan kerja keras, kami akan \n                terus menghadirkan proyek-proyek yang inovatif dan bermanfaat bagi lingkungan sekitar.','https://www.example.com/news/project-award','John Doe','2024-06-15','project1.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (2,'Peluncuran Produk Baru','Kami dengan bangga mengumumkan peluncuran produk terbaru kami yang dirancang untuk memenuhi kebutuhan pelanggan dengan lebih \n                baik. Produk ini menawarkan fitur-fitur inovatif dan kualitas terbaik. Sebagai perusahaan yang berfokus pada inovasi, kami terus berupaya untuk \n                menghadirkan solusi yang relevan dan bermanfaat bagi masyarakat.','https://www.example.com/news/new-product-launch','Jane Smith','2024-06-10','project2.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (3,'Kemitraan Strategis dengan Perusahaan Terkemuka','Kami telah menjalin kemitraan strategis dengan perusahaan terkemuka di industri ini. Kolaborasi ini akan memungkinkan kami untuk \n                menghadirkan solusi yang lebih baik dan memperluas jangkauan layanan kami. dengan sinergi yang kuat, kami yakin dapat memberikan nilai tambah bagi \n                pelanggan dan masyarakat secara keseluruhan.','https://www.example.com/news/strategic-partnership','John Doe','2024-06-05','project3.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (4,'Inisiatif Lingkungan yang Berkelanjutan','Kami berkomitmen untuk menjaga lingkungan melalui berbagai inisiatif berkelanjutan. Program ini mencakup pengurangan emisi karbon, \n                penggunaan energi terbarukan, dan pelestarian sumber daya alam. Sebagai perusahaan yang bertanggung jawab, kami percaya bahwa langkah-langkah ini akan \n                memberikan dampak positif bagi lingkungan dan masyarakat.','https://www.example.com/news/sustainable-initiatives','Jane Smith','2024-06-01','project4.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (5,'Peningkatan Layanan Pelanggan','Kami telah meningkatkan layanan pelanggan kami dengan memperkenalkan sistem dukungan yang lebih responsif dan efisien. Tim kami siap \n                membantu pelanggan dengan cepat dan profesional. Dan, kami berkomitmen untuk memberikan pengalaman pelanggan yang lebih baik dan memastikan kepuasan \n                pelanggan tetap menjadi prioritas utama kami.','https://www.example.com/news/customer-service-improvement','John Doe','2024-06-15','project5.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (6,'Ekspansi ke Pasar Internasional','Kami telah memperluas jangkauan bisnis kami ke pasar internasional. Langkah ini memungkinkan kami untuk menjangkau lebih banyak \n                pelanggan dan menghadirkan produk serta layanan kami ke tingkat global. Serta, kami berkomitmen untuk memberikan solusi yang relevan dan bermanfaat \n                bagi masyarakat di berbagai belahan dunia.','https://www.example.com/news/international-expansion','Jane Smith','2024-06-20','project6.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (7,'Penghargaan untuk Inovasi Teknologi','Kami menerima penghargaan atas inovasi teknologi yang telah kami kembangkan. Tim kami terus berupaya menciptakan solusi yang inovatif \n                dan relevan dengan kebutuhan pasar. Penghargaan ini menjadi motivasi bagi kami untuk terus berinovasi dan memberikan kontribusi positif bagi masyarakat \n                melalui teknologi.','https://www.example.com/news/technology-innovation-award','John Doe','2024-06-25','project7.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (8,'Program Tanggung Jawab Sosial Perusahaan','Kami meluncurkan program tanggung jawab sosial perusahaan yang bertujuan untuk memberikan dampak positif bagi masyarakat sekitar. \n                Program ini mencakup berbagai kegiatan sosial dan kemanusiaan. Kami percaya bahwa perusahaan memiliki tanggung jawab untuk berkontribusi pada \n                kesejahteraan masyarakat dan lingkungan.','https://www.example.com/news/corporate-social-responsibility','Jane Smith','2024-06-30','project8.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (9,'Peningkatan Infrastruktur dan Fasilitas','Kami telah melakukan peningkatan infrastruktur dan fasilitas untuk mendukung operasional yang lebih efisien. Langkah ini akan \n                meningkatkan produktivitas dan kualitas layanan kami. Kami berkomitmen untuk terus berinvestasi dalam pengembangan infrastruktur yang mendukung \n                pertumbuhan bisnis dan memberikan pengalaman terbaik bagi pelanggan.','https://www.example.com/news/infrastructure-improvement','John Doe','2024-07-05','project9.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (10,'Kolaborasi dengan Komunitas Lokal','Kami menjalin kolaborasi dengan komunitas lokal untuk mendukung pengembangan ekonomi dan sosial di wilayah tersebut. Inisiatif ini \n                mencakup pelatihan, pendidikan, dan dukungan usaha kecil. Kami percaya bahwa kolaborasi dengan komunitas lokal akan memberikan manfaat jangka panjang \n                bagi masyarakat dan memperkuat hubungan antara perusahaan dan komunitas.','https://www.example.com/news/local-community-collaboration','Jane Smith','2024-07-10','project10.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (11,'Pengembangan Produk Berbasis AI','Kami sedang mengembangkan produk berbasis kecerdasan buatan (AI) yang akan meningkatkan efisiensi dan pengalaman pengguna. Teknologi \n                ini akan membawa inovasi baru dalam layanan kami. Kami berkomitmen untuk terus mengeksplorasi teknologi terbaru dan menghadirkan solusi yang relevan \n                dengan kebutuhan pelanggan.','https://www.example.com/news/ai-product-development','John Doe','2024-07-15','project11.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (12,'Peningkatan Keamanan Data dan Privasi','Kami telah meningkatkan sistem keamanan data dan privasi untuk melindungi informasi pelanggan. Langkah ini mencakup enkripsi data, \n                audit keamanan, dan kebijakan privasi yang ketat. Kami berkomitmen untuk menjaga kepercayaan pelanggan dengan memastikan bahwa data mereka aman dan \n                terlindungi dari ancaman yang mungkin timbul.','https://www.example.com/news/data-security-privacy','Jane Smith','2024-07-20','project12.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (13,'Pelatihan dan Pengembangan Karyawan','Kami menyediakan program pelatihan dan pengembangan karyawan untuk meningkatkan keterampilan dan kompetensi tim kami. Program ini \n                mencakup pelatihan teknis, kepemimpinan, dan pengembangan pribadi. Kami percaya bahwa investasi dalam pengembangan karyawan akan memberikan manfaat \n                jangka panjang bagi perusahaan dan meningkatkan kualitas layanan yang kami berikan kepada pelanggan.','https://www.example.com/news/employee-training-development','John Doe','2024-07-25','project13.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (14,'Inovasi dalam Layanan Pelanggan Digital','Kami menghadirkan inovasi dalam layanan pelanggan digital dengan memperkenalkan platform interaktif yang memudahkan pelanggan untuk \n                berinteraksi dengan kami secara online. Platform ini mencakup fitur chat, forum, dan pusat bantuan yang responsif. Kami berkomitmen untuk memberikan \n                pengalaman pelanggan yang lebih baik dan','https://www.example.com/news/digital-customer-service-innovation','Jane Smith','2024-07-30','project14.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
INSERT INTO `beritas` VALUES (15,'Penghargaan untuk Keunggulan Operasional','Kami menerima penghargaan atas keunggulan operasional yang telah kami capai. Tim kami terus berupaya meningkatkan efisiensi dan \n                kualitas layanan untuk memenuhi harapan pelanggan. Penghargaan ini menjadi bukti komitmen kami untuk memberikan layanan terbaik dan terus berinovasi \n                dalam operasional perusahaan.','https://www.example.com/news/operational-excellence-award','John Doe','2024-08-05','project15.jpg','2026-12-08 12:23:46','2026-12-08 12:23:46');
/*!40000 ALTER TABLE `beritas` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `company_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` VALUES (4,'2026_10_11_143245_create_beritas_table',1);
INSERT INTO `migrations` VALUES (5,'2026_12_08_000001_add_company_profile_backend',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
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

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;
