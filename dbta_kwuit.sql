/*
SQLyog Ultimate v11.11 (64 bit)
MySQL - 8.0.30 : Database - dbta_kwuit
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`dbta_kwuit` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `dbta_kwuit`;

/*Table structure for table `jadwal` */

DROP TABLE IF EXISTS `jadwal`;

CREATE TABLE `jadwal` (
  `idjadwal` char(10) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `keberangkatan` varchar(50) DEFAULT NULL,
  `tujuan` varchar(50) DEFAULT NULL,
  `jamberangkat` time DEFAULT NULL,
  `kuotakursi` int DEFAULT NULL,
  `sisakursi` int DEFAULT NULL,
  `hargatiket` double DEFAULT NULL,
  `statusjadwal` enum('penuh','tidak penuh') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`idjadwal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `jadwal` */

LOCK TABLES `jadwal` WRITE;

insert  into `jadwal`(`idjadwal`,`tanggal`,`keberangkatan`,`tujuan`,`jamberangkat`,`kuotakursi`,`sisakursi`,`hargatiket`,`statusjadwal`) values ('JD0001','2025-01-14','Solok','Padang','08:30:00',15,13,25000,'tidak penuh'),('JD0002','2025-01-14','Solok','Padang','10:00:00',15,0,25000,'penuh'),('JD0003','2025-01-01','Solok','Padang','13:30:00',15,2,25000,'tidak penuh'),('JD0004','2025-01-14','Padang','Solok','08:30:00',15,15,25000,'tidak penuh'),('JD0005','2025-01-29','Solok','Padang','09:00:00',15,1,25000,'tidak penuh'),('JD0006','2025-01-29','Padang','Solok','17:00:00',15,15,25000,'tidak penuh'),('JD0007','2025-02-13','Solok','Padang','09:00:00',15,14,25000,'tidak penuh'),('JD0008','2025-02-18','Solok','Padang','09:00:00',15,14,25000,'tidak penuh'),('JD0009','2025-02-18','Padang','Solok','09:00:00',15,15,25000,'tidak penuh');

UNLOCK TABLES;

/*Table structure for table `kendaraan` */

DROP TABLE IF EXISTS `kendaraan`;

CREATE TABLE `kendaraan` (
  `idkendaraan` char(10) NOT NULL,
  `namakendaraan` varchar(50) DEFAULT NULL,
  `platkendaraan` varchar(20) DEFAULT NULL,
  `kapasitas` int DEFAULT NULL,
  PRIMARY KEY (`idkendaraan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `kendaraan` */

LOCK TABLES `kendaraan` WRITE;

insert  into `kendaraan`(`idkendaraan`,`namakendaraan`,`platkendaraan`,`kapasitas`) values ('KDR0001','Bus Solok','BA 1234 KL',15),('KDR0002','Bus Type A','BA 2345 JK',15),('KDR0003','Bus Type B','BA 1402 ZA',15);

UNLOCK TABLES;

/*Table structure for table `pengguna` */

DROP TABLE IF EXISTS `pengguna`;

CREATE TABLE `pengguna` (
  `idpengguna` char(10) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `password` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `nohp` varchar(15) DEFAULT NULL,
  `level` enum('admin','pelanggan') DEFAULT NULL,
  `status` enum('aktif','nonaktif') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  PRIMARY KEY (`idpengguna`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `pengguna` */

LOCK TABLES `pengguna` WRITE;

insert  into `pengguna`(`idpengguna`,`username`,`email`,`password`,`nohp`,`level`,`status`) values ('USR0001','admin','doni@gmail.com','$2y$10$E.aVxrNKT2DSTisf3j3TUOfuP1qrVVkwParaTm8WpV6H3pPnrJ9LC','082285056575','admin','aktif'),('USR0002','zara','zara@gmail.com','$2y$10$zL/w1PvA/zTPF7vSGVOntO0wSURgJUZO0ABidDhryo3EvtF2iA78K','082285056575','pelanggan','aktif'),('USR0003','zahara','zahara@gmail.com','$2y$10$zL/w1PvA/zTPF7vSGVOntO0wSURgJUZO0ABidDhryo3EvtF2iA78K','8888','pelanggan','aktif'),('USR0004','debi','debi@gmail.com','$2y$10$zL/w1PvA/zTPF7vSGVOntO0wSURgJUZO0ABidDhryo3EvtF2iA78K','081234567890','pelanggan','nonaktif'),('USR0005','suci','sucimeri@gmail.com','$2y$10$E.aVxrNKT2DSTisf3j3TUOfuP1qrVVkwParaTm8WpV6H3pPnrJ9LC','6666','pelanggan','aktif'),('USR0006','dinda','admin@apotikyessi.my.id','$2y$10$qejrqSOgK4oH/s2jAmbDn.Y5gNXcoNUcnZq5LUCIcmils/Zd5fVne','9999','pelanggan','aktif');

UNLOCK TABLES;

/*Table structure for table `tiket` */

DROP TABLE IF EXISTS `tiket`;

CREATE TABLE `tiket` (
  `idtiket` char(10) NOT NULL,
  `tanggaltiket` date DEFAULT NULL,
  `tiketidpengguna` char(10) DEFAULT NULL,
  `tiketidjadwal` char(10) DEFAULT NULL,
  `statustiket` enum('selesai','belum selesai') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT 'belum selesai',
  PRIMARY KEY (`idtiket`),
  KEY `tiketidpengguna` (`tiketidpengguna`),
  KEY `tiketidjadwal` (`tiketidjadwal`),
  CONSTRAINT `tiket_ibfk_1` FOREIGN KEY (`tiketidpengguna`) REFERENCES `pengguna` (`idpengguna`) ON UPDATE CASCADE,
  CONSTRAINT `tiket_ibfk_2` FOREIGN KEY (`tiketidjadwal`) REFERENCES `jadwal` (`idjadwal`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

/*Data for the table `tiket` */

LOCK TABLES `tiket` WRITE;

insert  into `tiket`(`idtiket`,`tanggaltiket`,`tiketidpengguna`,`tiketidjadwal`,`statustiket`) values ('T02C19245D','2025-01-01','USR0002','JD0003','belum selesai'),('T2EE174272','2025-01-01','USR0002','JD0001','selesai'),('T41D6AADE4','2025-02-12','USR0002','JD0007','belum selesai'),('T56690E72F','2025-02-14','USR0005','JD0008','belum selesai'),('TB01FC7558','2025-01-01','USR0003','JD0001','belum selesai'),('TB878423CE','2025-01-28','USR0002','JD0005','belum selesai'),('TEB8B5E493','2025-01-01','USR0002','JD0004','belum selesai');

UNLOCK TABLES;

/* Trigger structure for table `tiket` */

DELIMITER $$

/*!50003 DROP TRIGGER*//*!50032 IF EXISTS */ /*!50003 `kurangkuota` */$$

/*!50003 CREATE */ /*!50017 DEFINER = 'root'@'localhost' */ /*!50003 TRIGGER `kurangkuota` AFTER INSERT ON `tiket` FOR EACH ROW BEGIN
    UPDATE jadwal SET sisakursi = kuotakursi - 1 WHERE idjadwal=new.tiketidjadwal;
    END */$$


DELIMITER ;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
