<?php

namespace App;

class Validator
{
    public const STATUSES = ['pending', 'in_progress', 'completed'];
    public const PRIORITIES = ['low', 'medium', 'high'];

    public static function task(array $data): array
    {
        $errors = [];

        $title = trim((string) ($data['title'] ?? ''));
        if ($title === '') {
            $errors[] = 'O titulo e obrigatorio.';
        } elseif (mb_strlen($title) > 200) {
            $errors[] = 'O titulo deve ter no maximo 200 caracteres.';
        }

        $status = (string) ($data['status'] ?? '');
        if (!in_array($status, self::STATUSES, true)) {
            $errors[] = 'Status invalido.';
        }

        $priority = (string) ($data['priority'] ?? '');
        if (!in_array($priority, self::PRIORITIES, true)) {
            $errors[] = 'Prioridade invalida.';
        }

        $dueDate = (string) ($data['due_date'] ?? '');
        if (!self::isValidDate($dueDate)) {
            $errors[] = 'Data de vencimento invalida.';
        }

        return $errors;
    }

    public static function isValidDate(string $date): bool
    {
        $parts = explode('-', $date);
        if (count($parts) !== 3) {
            return false;
        }

        [$year, $month, $day] = $parts;
        if (!ctype_digit($year) || !ctype_digit($month) || !ctype_digit($day)) {
            return false;
        }

        return checkdate((int) $month, (int) $day, (int) $year);
    }

    public static function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function deleteReason(string $reason): array
    {
        $errors = [];
        $reason = trim($reason);

        if ($reason === '') {
            $errors[] = 'Informe o motivo da exclusão.';
        } elseif (mb_strlen($reason) > 255) {
            $errors[] = 'O motivo deve ter no máximo 255 caracteres.';
        }

        return $errors;
    }
}
