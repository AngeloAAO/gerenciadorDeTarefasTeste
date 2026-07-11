<?php

namespace App;

use PDO;

class UserRepository
{
    public function findByEmail(string $email): array|false
    {
        $stmt = Database::connection()->prepare(
            'SELECT id, name, email, password FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== false;
    }

    public function create(string $name, string $email, string $passwordHash): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $passwordHash,
        ]);

        return (int) Database::connection()->lastInsertId();
    }

    public function createdAt(int $userId): ?string
    {
        $stmt = Database::connection()->prepare('SELECT created_at FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $userId]);
        $value = $stmt->fetchColumn();

        return $value !== false ? $value : null;
    }
}
