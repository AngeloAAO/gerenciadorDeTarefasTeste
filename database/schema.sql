-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: 108.174.145.5    Database: homolog_teste
-- ------------------------------------------------------
-- Server version	8.0.46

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
-- Table structure for table `daily_metrics`
--

DROP TABLE IF EXISTS `daily_metrics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `daily_metrics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `metric_date` date NOT NULL,
  `tasks_created` int DEFAULT '0',
  `tasks_completed` int DEFAULT '0',
  `tasks_in_progress` int DEFAULT '0',
  `tasks_pending` int DEFAULT '0',
  `tasks_overdue` int DEFAULT '0',
  `avg_completion_time` decimal(10,2) DEFAULT '0.00',
  `completion_rate` decimal(5,2) DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_date` (`user_id`,`metric_date`),
  KEY `idx_date` (`metric_date`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `daily_metrics`
--

LOCK TABLES `daily_metrics` WRITE;
/*!40000 ALTER TABLE `daily_metrics` DISABLE KEYS */;
/*!40000 ALTER TABLE `daily_metrics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_access_log`
--

DROP TABLE IF EXISTS `report_access_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_access_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `report_id` int NOT NULL,
  `user_id` int NOT NULL,
  `access_type` enum('view','export_pdf','export_csv','email') DEFAULT 'view',
  `accessed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  PRIMARY KEY (`id`),
  KEY `idx_report` (`report_id`),
  KEY `idx_user_access` (`user_id`,`accessed_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_access_log`
--

LOCK TABLES `report_access_log` WRITE;
/*!40000 ALTER TABLE `report_access_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_access_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_exports`
--

DROP TABLE IF EXISTS `report_exports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_exports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `report_id` int NOT NULL,
  `format` enum('pdf','csv','excel','json') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_size` int DEFAULT '0',
  `download_count` int DEFAULT '0',
  `generated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `report_id` (`report_id`),
  KEY `idx_user` (`user_id`,`generated_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_exports`
--

LOCK TABLES `report_exports` WRITE;
/*!40000 ALTER TABLE `report_exports` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_exports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `report_type` enum('daily','weekly','monthly','custom') NOT NULL,
  `report_name` varchar(150) NOT NULL,
  `parameters` json DEFAULT NULL,
  `result_data` json NOT NULL,
  `summary` text,
  `total_tasks` int DEFAULT '0',
  `completed_tasks` int DEFAULT '0',
  `pending_tasks` int DEFAULT '0',
  `in_progress_tasks` int DEFAULT '0',
  `completion_rate` decimal(5,2) DEFAULT '0.00',
  `generated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp NULL DEFAULT NULL,
  `is_favorite` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_user_type` (`user_id`,`report_type`),
  KEY `idx_generated` (`generated_at`),
  KEY `idx_favorite` (`user_id`,`is_favorite`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `scheduled_reports`
--

DROP TABLE IF EXISTS `scheduled_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `scheduled_reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `report_name` varchar(150) NOT NULL,
  `schedule_type` enum('daily','weekly','monthly') NOT NULL,
  `schedule_time` time NOT NULL,
  `last_run_at` timestamp NULL DEFAULT NULL,
  `next_run_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `filters` json DEFAULT NULL,
  `recipient_email` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `idx_next_run` (`next_run_at`,`is_active`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `scheduled_reports`
--

LOCK TABLES `scheduled_reports` WRITE;
/*!40000 ALTER TABLE `scheduled_reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `scheduled_reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `task_logs`
--

DROP TABLE IF EXISTS `task_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `task_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` int NOT NULL,
  `user_id` int NOT NULL,
  `action` varchar(50) NOT NULL,
  `old_data` json DEFAULT NULL,
  `new_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `task_logs`
--

LOCK TABLES `task_logs` WRITE;
/*!40000 ALTER TABLE `task_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `task_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tasks`
--

DROP TABLE IF EXISTS `tasks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tasks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text,
  `status` enum('pending','in_progress','completed') DEFAULT 'pending',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `delete_reason` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_user_status` (`user_id`,`status`),
  KEY `idx_due_date` (`due_date`),
  KEY `idx_deleted_at` (`deleted_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tasks`
--

LOCK TABLES `tasks` WRITE;
/*!40000 ALTER TABLE `tasks` DISABLE KEYS */;
/*!40000 ALTER TABLE `tasks` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=CURRENT_USER*/ /*!50003 TRIGGER `after_task_status_change` AFTER UPDATE ON `tasks` FOR EACH ROW BEGIN
    -- Atualiza ou insere métricas do dia
    INSERT INTO daily_metrics (
        user_id, 
        metric_date,
        tasks_created,
        tasks_completed,
        tasks_in_progress,
        tasks_pending,
        tasks_overdue,
        avg_completion_time,
        completion_rate,
        updated_at
    ) VALUES (
        NEW.user_id,
        CURDATE(),
        (SELECT COUNT(*) FROM tasks WHERE user_id = NEW.user_id AND deleted_at IS NULL AND DATE(created_at) = CURDATE()),
        (SELECT COUNT(*) FROM tasks WHERE user_id = NEW.user_id AND deleted_at IS NULL AND status = 'completed' AND DATE(updated_at) = CURDATE()),
        (SELECT COUNT(*) FROM tasks WHERE user_id = NEW.user_id AND deleted_at IS NULL AND status = 'in_progress' AND DATE(updated_at) = CURDATE()),
        (SELECT COUNT(*) FROM tasks WHERE user_id = NEW.user_id AND deleted_at IS NULL AND status = 'pending' AND DATE(updated_at) = CURDATE()),
        (SELECT COUNT(*) FROM tasks WHERE user_id = NEW.user_id AND deleted_at IS NULL AND due_date < CURDATE() AND status != 'completed'),
        (
            SELECT ROUND(AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)), 2)
            FROM tasks
            WHERE user_id = NEW.user_id
            AND deleted_at IS NULL
            AND status = 'completed'
            AND DATE(updated_at) = CURDATE()
        ),
        (
            SELECT ROUND(
                (COUNT(CASE WHEN status = 'completed' THEN 1 END) * 100.0) /
                NULLIF(COUNT(*), 0), 2
            )
            FROM tasks
            WHERE user_id = NEW.user_id
            AND deleted_at IS NULL
            AND DATE(updated_at) = CURDATE()
        ),
        NOW()
    ) ON DUPLICATE KEY UPDATE
        tasks_created = VALUES(tasks_created),
        tasks_completed = VALUES(tasks_completed),
        tasks_in_progress = VALUES(tasks_in_progress),
        tasks_pending = VALUES(tasks_pending),
        tasks_overdue = VALUES(tasks_overdue),
        avg_completion_time = VALUES(avg_completion_time),
        completion_rate = VALUES(completion_rate),
        updated_at = NOW();
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `vw_user_performance`
--

DROP TABLE IF EXISTS `vw_user_performance`;
/*!50001 DROP VIEW IF EXISTS `vw_user_performance`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vw_user_performance` AS SELECT 
 1 AS `user_id`,
 1 AS `user_name`,
 1 AS `email`,
 1 AS `total_tasks`,
 1 AS `completed_tasks`,
 1 AS `pending_tasks`,
 1 AS `in_progress_tasks`,
 1 AS `overdue_tasks`,
 1 AS `completion_rate`,
 1 AS `active_days`,
 1 AS `active_days_with_tasks`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping routines for database 'homolog_teste'
--

--
-- Final view structure for view `vw_user_performance`
--

/*!50001 DROP VIEW IF EXISTS `vw_user_performance`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=CURRENT_USER SQL SECURITY DEFINER */
/*!50001 VIEW `vw_user_performance` AS select `u`.`id` AS `user_id`,`u`.`name` AS `user_name`,`u`.`email` AS `email`,count(distinct `t`.`id`) AS `total_tasks`,count(distinct (case when (`t`.`status` = 'completed') then `t`.`id` end)) AS `completed_tasks`,count(distinct (case when (`t`.`status` = 'pending') then `t`.`id` end)) AS `pending_tasks`,count(distinct (case when (`t`.`status` = 'in_progress') then `t`.`id` end)) AS `in_progress_tasks`,count(distinct (case when ((`t`.`due_date` < curdate()) and (`t`.`status` <> 'completed')) then `t`.`id` end)) AS `overdue_tasks`,round(ifnull(((count(distinct (case when (`t`.`status` = 'completed') then `t`.`id` end)) * 100.0) / nullif(count(distinct `t`.`id`),0)),0),2) AS `completion_rate`,(to_days(max(`t`.`created_at`)) - to_days(min(`t`.`created_at`))) AS `active_days`,count(distinct cast(`t`.`created_at` as date)) AS `active_days_with_tasks` from (`users` `u` left join `tasks` `t` on(((`u`.`id` = `t`.`user_id`) and (`t`.`deleted_at` is null)))) group by `u`.`id`,`u`.`name`,`u`.`email` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-10 18:03:52
