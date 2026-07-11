SET @col_deleted_at := (SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tasks' AND COLUMN_NAME = 'deleted_at');
SET @sql := IF(@col_deleted_at = 0,
  'ALTER TABLE tasks ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL AFTER updated_at',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @col_delete_reason := (SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tasks' AND COLUMN_NAME = 'delete_reason');
SET @sql := IF(@col_delete_reason = 0,
  'ALTER TABLE tasks ADD COLUMN delete_reason VARCHAR(255) NULL DEFAULT NULL AFTER deleted_at',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @idx_deleted_at := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tasks' AND INDEX_NAME = 'idx_deleted_at');
SET @sql := IF(@idx_deleted_at = 0,
  'ALTER TABLE tasks ADD INDEX idx_deleted_at (deleted_at)',
  'SELECT 1');
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

DROP TRIGGER IF EXISTS after_task_status_change;

DELIMITER ;;
CREATE DEFINER=CURRENT_USER TRIGGER after_task_status_change AFTER UPDATE ON tasks FOR EACH ROW BEGIN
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
END;;
DELIMITER ;

CREATE OR REPLACE DEFINER=CURRENT_USER SQL SECURITY DEFINER VIEW vw_user_performance AS
SELECT u.id AS user_id, u.name AS user_name, u.email AS email,
  COUNT(DISTINCT t.id) AS total_tasks,
  COUNT(DISTINCT CASE WHEN t.status = 'completed' THEN t.id END) AS completed_tasks,
  COUNT(DISTINCT CASE WHEN t.status = 'pending' THEN t.id END) AS pending_tasks,
  COUNT(DISTINCT CASE WHEN t.status = 'in_progress' THEN t.id END) AS in_progress_tasks,
  COUNT(DISTINCT CASE WHEN t.due_date < CURDATE() AND t.status <> 'completed' THEN t.id END) AS overdue_tasks,
  ROUND(IFNULL(COUNT(DISTINCT CASE WHEN t.status = 'completed' THEN t.id END) * 100.0 / NULLIF(COUNT(DISTINCT t.id),0),0),2) AS completion_rate,
  TO_DAYS(MAX(t.created_at)) - TO_DAYS(MIN(t.created_at)) AS active_days,
  COUNT(DISTINCT CAST(t.created_at AS date)) AS active_days_with_tasks
FROM users u LEFT JOIN tasks t ON u.id = t.user_id AND t.deleted_at IS NULL
GROUP BY u.id, u.name, u.email;
