-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: hospital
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
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,'admin','admin123');
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `appointment`
--

DROP TABLE IF EXISTS `appointment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `appointment` (
  `appointment_id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` varchar(15) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `doctor_name` varchar(100) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` varchar(50) NOT NULL,
  `symptoms` text DEFAULT NULL,
  `status` varchar(30) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `doctor_id` varchar(11) DEFAULT NULL,
  PRIMARY KEY (`appointment_id`),
  KEY `patient_id` (`patient_id`),
  CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `regg` (`patient_id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `appointment`
--

LOCK TABLES `appointment` WRITE;
/*!40000 ALTER TABLE `appointment` DISABLE KEYS */;
INSERT INTO `appointment` VALUES (1,'PAT3169','keerti','Dr. Rahul','2026-05-08','10:00 AM','ukhj','Pending','2026-05-08 08:15:48','D002'),(2,'PAT5580','aaa','Dr. Rahul','2026-05-12','12:00 PM','UGK','Pending','2026-05-08 12:32:42','D002'),(3,'PAT3523','qqq','Dr. Rahul','2026-05-09','10:00 AM','JKB','Confirmed','2026-05-08 13:05:23','D002'),(4,'PAT3169','keerti','Dr. Rahul','2026-05-11','11:00 AM','jhk','Pending','2026-05-09 05:48:00','D002'),(5,'PAT3169','keerti','Dr. Rahul','2026-05-11','11:00 AM','jhk','Confirmed','2026-05-09 05:50:04','D002'),(6,'PAT3169','keerti','Dr. Rahul','2026-05-13','2:00 PM','sc','Confirmed','2026-05-09 05:50:35','D002'),(7,'PAT3169','keerti','Dr. Rahul','2026-05-13','2:00 PM','sc','Confirmed','2026-05-09 05:54:43','D002'),(8,'PAT3169','keerti','Dr. Rahul','2026-05-13','10:00 AM','gnv','Confirmed','2026-05-09 05:55:03','D002'),(9,'PAT3169','keerti','Dr. Rahul','2026-05-20','12:00 PM','jgk','Confirmed','2026-05-09 06:42:44','D002'),(10,'PAT3169','keerti','Dr. Meena','2026-05-15','2:00 PM','uhk','Completed','2026-05-09 06:57:41','D003'),(11,'PAT3169','keerti','Dr. Meena','2026-05-21','3:00 PM','jk','Completed','2026-05-09 06:58:00','D003'),(12,'PAT3169','keerti','Dr. Meena','2026-05-26','12:00 PM','jnk','Completed','2026-05-09 06:58:14','D003'),(13,'PAT3523','qqq','Dr. Rahul','2026-05-09','10:00 AM','hj','Completed','2026-05-09 07:00:31','D002'),(14,'PAT3523','qqq','Dr. Rahul','2026-05-12','12:00 PM','ygj','Completed','2026-05-10 14:28:23','D002'),(22,'pat6729','www','Dr. Geetanjali','2026-05-18','12:00 PM','uig','Approved','2026-05-17 15:40:22','D0008'),(23,'PAT3523','qqq','Dr. Rahul','2026-05-17','10:00 AM','yfj','Completed','2026-05-17 16:01:45','D002'),(24,'pat3523','qqq','Dr. Rahul','2026-05-19','3:00 PM','jguk','Approved','2026-05-19 05:47:29','D002'),(25,'PAT4901','Bhagya patgar','Dr. Meena','2026-05-22','2:00 PM','yakjfuj','Approved','2026-05-21 05:22:10','D003'),(26,'PAT4901','Bhagya patgar','Dr. Meena','2026-05-12','12:00 PM','ik','Approved','2026-05-21 05:43:55','D003'),(27,'PAT3169','keerti','Dr. Rahul','2026-05-21','12:00 PM','vuk','Completed','2026-05-21 09:20:56','D002'),(28,'PAT3169','keerti','Dr. Meena','2026-05-21','2:00 PM','almost died ','Completed','2026-05-21 11:12:34','D003'),(29,'PAT3523','qqq','Dr. Rahul','2026-05-21','3:00 PM','uwk','Completed','2026-05-21 12:42:04','D002'),(30,'PAT3523','qqq','Dr. Geetanjali','2026-05-21','11:00 AM','GYUXK','Completed','2026-05-21 12:47:20','D0008'),(31,'PAT3523','qqq','Dr. Geetanjali','2026-05-21','2:00 PM','hbjjk','Completed','2026-05-21 12:58:19','D0008'),(32,'PAT3169','keerti','Dr. Rahul','2026-05-22','2:00 PM','hudl.KNKQWLNIHIOKFLNHJI8OHFUEIFH','Completed','2026-05-22 05:48:59','D002'),(33,'PAT4894','arpita shet','Dr. Gurucharan Shet','2026-05-22','3:00 PM','fever','Approved','2026-05-22 08:10:19','D0007'),(34,'PAT3523','qqq','Dr. Rahul','2026-05-25','11:00 AM','ihkn,','Completed','2026-05-25 04:19:57','D002'),(35,'PAT1962','amruta','Dr. Gurucharan Shet','2026-05-25','11:00 AM','jo;esrtm/','Completed','2026-05-25 05:25:40','D0007'),(36,'PAT8545','manasa','Dr. Meena','2026-05-25','2:00 PM','jalfo','Completed','2026-05-25 05:39:02','D003');
/*!40000 ALTER TABLE `appointment` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `doctors`
--

DROP TABLE IF EXISTS `doctors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `doctors` (
  `doctor_id` varchar(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(32) NOT NULL,
  `password` varchar(11) NOT NULL,
  `hospital_name` varchar(12) NOT NULL,
  `department_name` varchar(12) NOT NULL,
  PRIMARY KEY (`doctor_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `doctors`
--

LOCK TABLES `doctors` WRITE;
/*!40000 ALTER TABLE `doctors` DISABLE KEYS */;
INSERT INTO `doctors` VALUES ('D0007','Dr. Gurucharan Shet','qqq123@gmail.com','101010','city hosptl','Neurology'),('D0008','Dr. Geetanjali','zzz123@gmail.com','12345678','city hosptl','Neurology'),('D002','Dr. Rahul','rahul@gmail.com','2345','City Hospita','General'),('D003','Dr. Meena','meena@gmail.com','4321','City Hospita','General'),('D004','keerti','keertiraikar879@gmail.com','1111','city hsptl','cardiology');
/*!40000 ALTER TABLE `doctors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_medicines`
--

DROP TABLE IF EXISTS `prescription_medicines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_medicines` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(100) DEFAULT NULL,
  `dosage` varchar(50) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_medicines`
--

LOCK TABLES `prescription_medicines` WRITE;
/*!40000 ALTER TABLE `prescription_medicines` DISABLE KEYS */;
INSERT INTO `prescription_medicines` VALUES (1,1,'sgg','gs','Morning',NULL),(2,3,'sgg','gs','Morning',NULL),(3,5,'yj','ugk','Afternoon','10 days'),(4,6,'se','sf','Night','10 days'),(5,8,'paracetamol','5 mg','Morning','5 days'),(6,9,'paracetamol','5 mg','Morning','5 days'),(7,10,'paracetamol','5 mg','Morning','5 days'),(8,11,'dolo','10mg','Morning','7 days'),(9,12,'dolo','10mg','Morning','7 days'),(10,13,'citrizine','5 mg','Morning','5 days'),(11,14,'benten','qwdwd','Morning','dqwD'),(12,15,'telmekind','5 mg','Morning','7 days'),(13,16,'telmekind','5 mg','Morning','7 days');
/*!40000 ALTER TABLE `prescription_medicines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescription_tests`
--

DROP TABLE IF EXISTS `prescription_tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescription_tests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `prescription_id` int(11) DEFAULT NULL,
  `test_name` varchar(100) DEFAULT NULL,
  `report_visibility` varchar(10) DEFAULT NULL,
  `report_file` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescription_tests`
--

LOCK TABLES `prescription_tests` WRITE;
/*!40000 ALTER TABLE `prescription_tests` DISABLE KEYS */;
INSERT INTO `prescription_tests` VALUES (1,1,'sgh','Yes','uploads/1778660715_Screenshot 2026-02-24 205549.png'),(2,3,'sgh','Yes','uploads/1779041798_Screenshot 2026-03-02 211209.png'),(3,8,'ct scan','Yes',''),(4,9,'ct scan','Yes','uploads/1779367379_Screenshot 2026-03-27 130307.png'),(5,10,'ct scan','Yes','uploads/1779367696_Screenshot 2026-03-02 211416.png'),(6,11,'suhankqjnhlkqioiknlx','Yes','uploads/1779368397_Screenshot 2026-03-02 205233.png'),(7,12,'suhankqjnhlkqioiknlx','Yes','uploads/1779429093_Screenshot 2026-03-02 211209.png'),(8,13,'ct scan','Yes','uploads/1779437654_Screenshot 2026-03-02 211209.png'),(9,14,'ddd','Yes','uploads/1779682863_Screenshot 2026-05-07 115406.png'),(10,15,'ct scan','Yes','uploads/1779686819_Screenshot 2026-04-08 204339.png'),(11,16,'ct scan','Yes','uploads/1779687649_Screenshot 2026-04-08 125522.png'),(12,16,'ajskbd,','Yes','uploads/1779687649_Screenshot 2026-04-13 211946.png');
/*!40000 ALTER TABLE `prescription_tests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `prescriptions`
--

DROP TABLE IF EXISTS `prescriptions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` varchar(20) DEFAULT NULL,
  `doctor_id` varchar(20) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `advice` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `appointment_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `prescriptions`
--

LOCK TABLES `prescriptions` WRITE;
/*!40000 ALTER TABLE `prescriptions` DISABLE KEYS */;
INSERT INTO `prescriptions` VALUES (1,'PAT3169','D002','2026-05-13','wth','2026-05-13 08:25:15',NULL),(2,'PAT3169','D002','2026-05-13','','2026-05-13 08:25:34',NULL),(3,'PAT3523','D002','2026-05-17','ccc','2026-05-17 18:16:38',NULL),(4,'pat3523','D002','2026-05-19','','2026-05-19 07:03:07',NULL),(5,'pat3523','D002','2026-05-19','hvjvh','2026-05-19 07:06:05',NULL),(6,'pat3523','D002','2026-05-19','faugkLHDBISNKJgdh8IUQHWDKQINDKD,','2026-05-19 07:09:50',NULL),(7,'pat3523','D002','2026-05-19','','2026-05-19 07:11:00',NULL),(8,'PAT3169','D003','2026-05-21','eat drink and sleep','2026-05-21 11:14:18',NULL),(9,'PAT3523','D002','2026-05-21','VYJBNUNDJKWBYUQWBECJDQNWCJKQ','2026-05-21 12:42:59',NULL),(10,'PAT3523','D0008','2026-05-21','tdjukjh','2026-05-21 12:48:16',NULL),(11,'PAT3523','D0008','2026-05-21','wujkbgdhjvbd','2026-05-21 12:59:57',NULL),(12,'PAT3169','D002','2026-05-22','CYFAUKBGUIOFHOIKBHFIKH','2026-05-22 05:51:33',NULL),(13,'PAT4894','D0007','2026-05-22','take medicine properly','2026-05-22 08:14:14',NULL),(14,'PAT3523','D002','2026-05-25','wdhiqoHN','2026-05-25 04:21:03',NULL),(15,'PAT1962','D0007','2026-05-25','aqswedffrtghyhjj','2026-05-25 05:26:59',NULL),(16,'PAT8545','D003','2026-05-25','wajhdk','2026-05-25 05:40:49',NULL);
/*!40000 ALTER TABLE `prescriptions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regg`
--

DROP TABLE IF EXISTS `regg`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `regg` (
  `patient_id` varchar(15) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(10) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `blood_group` varchar(20) NOT NULL,
  `adress` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`patient_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regg`
--

LOCK TABLES `regg` WRITE;
/*!40000 ALTER TABLE `regg` DISABLE KEYS */;
INSERT INTO `regg` VALUES ('PAT1962','amruta',21,'Female','9482914700','shet4700@gmail.com','A+','eubdkbd','2026-05-25 05:24:28'),('PAT3169','keerti',21,'Female','7412589632','xyz123@gmail.com','A+','jhk','2026-05-08 07:26:27'),('PAT3523','qqq',12,'Male','3216549845','lkj567@gmail.com','A+','zs','2026-05-08 13:02:22'),('PAT4894','arpita shet',17,'Female','7418529635','anjanan083@gmail.com','A+','gokarna','2026-05-22 08:09:30'),('PAT4901','Bhagya patgar',21,'Female','7895462315','bhagya.m.p.094@gmail.com','B+','yallapur','2026-05-21 04:49:21'),('PAT5580','aaa',12,'Male','3216549877','lkj567@gmail.com','B+','tj','2026-05-08 12:31:41'),('PAT6729','www',41,'Female','2135151236','kkk123@gmail.com','B+','efwf','2026-05-15 08:47:47'),('PAT8545','manasa',21,'Female','6366465986','manasapatagar@gmail.com','B+','wdbkqnd','2026-05-25 05:38:15');
/*!40000 ALTER TABLE `regg` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reminders`
--

DROP TABLE IF EXISTS `reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reminders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` varchar(20) DEFAULT 'null',
  `prescription_id` int(11) DEFAULT NULL,
  `medicine_name` varchar(100) DEFAULT 'null',
  `reminder_time` time DEFAULT NULL,
  `ampm` varchar(10) DEFAULT 'null',
  `reminder_date` date DEFAULT NULL,
  `total_days` int(11) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reminders`
--

LOCK TABLES `reminders` WRITE;
/*!40000 ALTER TABLE `reminders` DISABLE KEYS */;
INSERT INTO `reminders` VALUES (1,'PAT8545',16,'telmekind','15:30:00','AM','2026-05-25',2,'Sent'),(2,'PAT8545',16,'telmekind','11:13:00','AM','2026-05-26',2,'Pending'),(3,'PAT8545',16,'telmekind','11:17:00','AM','2026-05-25',2,'Sent'),(4,'PAT8545',16,'telmekind','11:17:00','AM','2026-05-26',2,'Sent'),(5,'PAT1962',15,'telmekind','02:50:00','PM','2026-05-27',2,'Pending'),(6,'PAT1962',15,'telmekind','02:50:00','PM','2026-05-28',2,'Pending'),(7,'PAT1962',15,'telmekind','14:50:00','PM','2026-05-27',2,'Pending'),(8,'PAT1962',15,'telmekind','14:50:00','PM','2026-05-28',2,'Pending'),(9,'PAT1962',15,'telmekind','14:55:00','PM','2026-05-27',2,'Sent'),(10,'PAT1962',15,'telmekind','14:55:00','PM','2026-05-28',2,'Sent'),(11,'PAT1962',15,'telmekind','15:33:00','PM','2026-05-27',2,'Sent'),(12,'PAT1962',15,'telmekind','15:33:00','PM','2026-05-28',2,'Sent'),(13,'PAT1962',15,'telmekind','15:39:00','PM','2026-05-27',2,'Sent'),(14,'PAT1962',15,'telmekind','15:39:00','PM','2026-05-28',2,'pending');
/*!40000 ALTER TABLE `reminders` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-27 16:07:30
