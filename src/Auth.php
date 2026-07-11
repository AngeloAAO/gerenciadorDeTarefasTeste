<?php

namespace App;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function name(): ?string
    {
        return $_SESSION['user_name'] ?? null;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::set('error', 'Faca login para continuar.');
            header('Location: login.php');
            exit;
        }
    }

    /**
     * @return array{success: bool, message?: string}
     */
    public static function register(string $name, string $email, string $password): array
    {
        $users = new UserRepository();

        if ($users->emailExists($email)) {
            return ['success' => false, 'message' => 'Este e-mail ja esta cadastrado.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $users->create($name, $email, $hash);

        return ['success' => true];
    }

    /**
     * @return array{success: bool, message?: string}
     */
    public static function attempt(string $email, string $password): array
    {
        $users = new UserRepository();
        $user = $users->findByEmail($email);

        if ($user === false || !password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'E-mail ou senha invalidos.'];
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];

        return ['success' => true];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_unset();
        session_destroy();
    }
}
