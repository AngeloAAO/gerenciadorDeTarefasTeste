<?php

namespace App;

class AuditLogger
{
    public static function log(int $taskId, int $userId, string $action, ?array $oldData, ?array $newData): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO task_logs (task_id, user_id, action, old_data, new_data)
             VALUES (:task_id, :user_id, :action, :old_data, :new_data)'
        );

        $stmt->execute([
            'task_id' => $taskId,
            'user_id' => $userId,
            'action' => $action,
            'old_data' => $oldData !== null ? json_encode($oldData, JSON_UNESCAPED_UNICODE) : null,
            'new_data' => $newData !== null ? json_encode($newData, JSON_UNESCAPED_UNICODE) : null,
        ]);
    }
}
