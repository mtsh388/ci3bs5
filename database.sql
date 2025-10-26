/*
SQLyog Professional v13.1.1 (64 bit)
MySQL - 10.4.22-MariaDB : Database - ci3bs5
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`ci3bs5` /*!40100 DEFAULT CHARACTER SET utf8mb4 */;

USE `ci3bs5`;

/*Table structure for table `tbl_akses` */

DROP TABLE IF EXISTS `tbl_akses`;

CREATE TABLE `tbl_akses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `idlevel` int(11) DEFAULT NULL,
  `idmenu` int(11) DEFAULT NULL,
  `c` enum('0','1') DEFAULT NULL,
  `r` enum('0','1') DEFAULT NULL,
  `u` enum('0','1') DEFAULT NULL,
  `d` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbl_akses` */

insert  into `tbl_akses`(`id`,`idlevel`,`idmenu`,`c`,`r`,`u`,`d`) values 
(1,1,1,'1','1','1','1'),
(2,1,2,'1','1','1','1'),
(5,4,1,'1','1','1','1'),
(6,4,2,'0','0','0','0'),
(7,1,8,'1','1','1','1'),
(8,4,8,'0','0','0','0');

/*Table structure for table `tbl_level` */

DROP TABLE IF EXISTS `tbl_level`;

CREATE TABLE `tbl_level` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `level` varchar(256) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbl_level` */

insert  into `tbl_level`(`id`,`level`,`keterangan`,`status`) values 
(1,'Administrator',NULL,'1'),
(4,'User','aisdnkasnklda','1');

/*Table structure for table `tbl_menu` */

DROP TABLE IF EXISTS `tbl_menu`;

CREATE TABLE `tbl_menu` (
  `idmenu` int(11) NOT NULL AUTO_INCREMENT,
  `idmodul` int(11) DEFAULT NULL,
  `idstation` int(11) DEFAULT NULL,
  `nama_menu` varchar(256) DEFAULT NULL,
  `link` varchar(256) DEFAULT NULL,
  `icon_menu` varchar(256) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('0','1') DEFAULT '1',
  PRIMARY KEY (`idmenu`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbl_menu` */

insert  into `tbl_menu`(`idmenu`,`idmodul`,`idstation`,`nama_menu`,`link`,`icon_menu`,`keterangan`,`status`) values 
(1,NULL,1,'Menu','menu','',NULL,'1'),
(2,NULL,1,'Level','level','',NULL,'1'),
(8,NULL,1,'User','User','','','1');

/*Table structure for table `tbl_modul` */

DROP TABLE IF EXISTS `tbl_modul`;

CREATE TABLE `tbl_modul` (
  `idmodul` int(11) NOT NULL AUTO_INCREMENT,
  `nama_modul` varchar(256) DEFAULT NULL,
  `icon_modul` varchar(256) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('0','1') DEFAULT NULL,
  PRIMARY KEY (`idmodul`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbl_modul` */

insert  into `tbl_modul`(`idmodul`,`nama_modul`,`icon_modul`,`keterangan`,`status`) values 
(2,'Master Data','fas fa-database','',NULL);

/*Table structure for table `tbl_station` */

DROP TABLE IF EXISTS `tbl_station`;

CREATE TABLE `tbl_station` (
  `idstation` int(11) NOT NULL AUTO_INCREMENT,
  `nama_station` varchar(256) DEFAULT NULL,
  `icon` varchar(256) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('0','1') DEFAULT '0',
  PRIMARY KEY (`idstation`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbl_station` */

insert  into `tbl_station`(`idstation`,`nama_station`,`icon`,`keterangan`,`status`) values 
(1,'Administrator','fa-solid fa-gear',NULL,'1');

/*Table structure for table `tbl_user` */

DROP TABLE IF EXISTS `tbl_user`;

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(256) DEFAULT NULL,
  `nama_lengkap` varchar(256) DEFAULT NULL,
  `email` varchar(256) DEFAULT NULL,
  `idlevel` int(11) DEFAULT NULL,
  `id_unit_tugas` int(11) DEFAULT NULL,
  `change_pass` tinyint(4) DEFAULT 1,
  `created_date` datetime DEFAULT current_timestamp(),
  `updated_date` datetime DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `img` varchar(256) DEFAULT 'assets/img/user/default.png',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

/*Data for the table `tbl_user` */

insert  into `tbl_user`(`id`,`username`,`password`,`nama_lengkap`,`email`,`idlevel`,`id_unit_tugas`,`change_pass`,`created_date`,`updated_date`,`status`,`img`) values 
(1,'Y3pveE16b2lZV1J0YVc1cGMzUnlZWFJ2Y2lJNw','$2y$10$SoDuX.ujAqYOA8pg0fdWjOS5i9Zo7IQrED/mJc5qiNjEuGHsZfqT.','Y3pveE5Ub2lUWFZvWVcxdFlXUWdWR0YxWm1seElqcyw','Y3pveU9Ub2liWFZvWVcxdFlXUXVkR0YxWm1seFFHUjBaM0p2ZFhBdVkyOHVhV1FpT3csLA',1,NULL,1,'2025-10-07 20:50:06',NULL,1,'assets/img/user/default.png');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
