/*
SQLyog Ultimate v12.5.1 (64 bit)
MySQL - 10.4.32-MariaDB : Database - pos_app
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`pos_app` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `pos_app`;

/*Table structure for table `barangs` */

DROP TABLE IF EXISTS `barangs`;

CREATE TABLE `barangs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_barang` varchar(255) DEFAULT NULL,
  `nama_barang` varchar(255) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `barangs` */

insert  into `barangs`(`id`,`kode_barang`,`nama_barang`,`harga`,`created_at`,`updated_at`) values 
(1,'122','test',111,'2025-08-04 08:29:12','2025-08-04 08:29:12'),
(2,'2222','11111',10000,'2025-08-04 09:41:45','2025-08-04 09:41:45');

/*Table structure for table `detail_transaksis` */

DROP TABLE IF EXISTS `detail_transaksis`;

CREATE TABLE `detail_transaksis` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `barang_id` int(11) DEFAULT NULL,
  `transaksi_id` int(11) DEFAULT NULL,
  `harga` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_detail_barang` (`barang_id`),
  KEY `fk_detail_transaksi` (`transaksi_id`),
  CONSTRAINT `fk_detail_barang` FOREIGN KEY (`barang_id`) REFERENCES `barangs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detail_transaksi` FOREIGN KEY (`transaksi_id`) REFERENCES `detail_transaksis` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `detail_transaksis` */

insert  into `detail_transaksis`(`id`,`barang_id`,`transaksi_id`,`harga`,`jumlah`,`created_at`,`updated_at`) values 
(1,1,1,111,1,'2025-08-04 08:30:04','2025-08-04 08:30:04'),
(2,1,2,111,122,'2025-08-04 09:23:54','2025-08-04 09:23:54'),
(3,1,3,111,1,'2025-08-04 09:41:55','2025-08-04 09:41:55'),
(4,2,3,10000,1,'2025-08-04 09:41:55','2025-08-04 09:41:55'),
(5,1,4,111,2,'2025-08-04 09:52:14','2025-08-04 09:52:14'),
(6,2,4,10000,3,'2025-08-04 09:52:14','2025-08-04 09:52:14'),
(7,1,5,111,2,'2025-08-04 09:53:23','2025-08-04 09:53:23'),
(8,2,5,10000,2,'2025-08-04 09:53:23','2025-08-04 09:53:23');

/*Table structure for table `transaksis` */

DROP TABLE IF EXISTS `transaksis`;

CREATE TABLE `transaksis` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tanggal` datetime DEFAULT NULL,
  `total_barang` int(11) DEFAULT NULL,
  `total_harga` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

/*Data for the table `transaksis` */

insert  into `transaksis`(`id`,`tanggal`,`total_barang`,`total_harga`,`created_at`,`updated_at`) values 
(1,'2025-08-04 08:30:04',1,111,'2025-08-04 08:30:04','2025-08-04 08:30:04'),
(2,'2025-08-04 09:23:54',122,13542,'2025-08-04 09:23:54','2025-08-04 09:23:54'),
(3,'2025-08-04 09:41:55',2,10111,'2025-08-04 09:41:55','2025-08-04 09:41:55'),
(4,'2025-08-04 09:52:14',5,30222,'2025-08-04 09:52:14','2025-08-04 09:52:14'),
(5,'2025-08-04 09:53:23',4,20222,'2025-08-04 09:53:23','2025-08-04 09:53:23');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
