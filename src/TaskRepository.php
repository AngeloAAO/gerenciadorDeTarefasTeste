<?php

namespace App;

use PDO;

class TaskRepository
{
    public function create(int $userId, array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO tasks (user_id, title, description, status, priority, due_date)
             VALUES (:user_id, :title, :description, :status, :priority, :due_date)'
        );

        $stmt->execute([
            'user_id' => $userId,
            'title' => $data['title'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'status' => $data['status'],
            'priority' => $data['priority'],
            'due_date' => $data['due_date'],
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, int $userId, array $data): bool
    {
        $stmt = Database::connection()->prepare(
            'UPDATE tasks SET title = :title, description = :description, status = :status,
             priority = :priority, due_date = :due_date
             WHERE id = :id AND user_id = :user_id AND deleted_at IS NULL'
        );

        return $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'status' => $data['status'],
            'priority' => $data['priority'],
            'due_date' => $data['due_date'],
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    public function softDelete(int $id, int $userId, string $reason): bool
    {
        $stmt = Database::connection()->prepare(
            'UPDATE tasks SET deleted_at = NOW(), delete_reason = :reason
             WHERE id = :id AND user_id = :user_id AND deleted_at IS NULL'
        );

        return $stmt->execute([
            'reason' => $reason,
            'id' => $id,
            'user_id' => $userId,
        ]);
    }

    public function find(int $id, int $userId): array|false
    {
        $stmt = Database::connection()->prepare(
            'SELECT * FROM tasks WHERE id = :id AND user_id = :user_id AND deleted_at IS NULL LIMIT 1'
        );
        $stmt->execute(['id' => $id, 'user_id' => $userId]);

        return $stmt->fetch();
    }

    public function paginateForUser(int $userId, ?string $status, ?string $priority, int $page, int $perPage): array
    {
        $where = 'WHERE user_id = :user_id AND deleted_at IS NULL';
        $params = ['user_id' => $userId];

        if ($status !== null && in_array($status, Validator::STATUSES, true)) {
            $where .= ' AND status = :status';
            $params['status'] = $status;
        }

        if ($priority !== null && in_array($priority, Validator::PRIORITIES, true)) {
            $where .= ' AND priority = :priority';
            $params['priority'] = $priority;
        }

        $countStmt = Database::connection()->prepare("SELECT COUNT(*) FROM tasks {$where}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = Database::connection()->prepare(
            "SELECT * FROM tasks {$where} ORDER BY due_date ASC, created_at DESC LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return ['items' => $stmt->fetchAll(), 'total' => $total];
    }

    public function countByStatus(int $userId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT status, COUNT(*) AS total FROM tasks WHERE user_id = :user_id AND deleted_at IS NULL GROUP BY status'
        );
        $stmt->execute(['user_id' => $userId]);

        $counts = array_fill_keys(Validator::STATUSES, 0);
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    public function oldestOpen(int $userId, int $limit = 5): array
    {
        $stmt = Database::connection()->prepare(
            "SELECT * FROM tasks WHERE user_id = :user_id AND deleted_at IS NULL AND status != 'completed'
             ORDER BY created_at ASC LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
