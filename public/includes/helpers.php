<?php

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function status_label(string $status): string
{
    return match ($status) {
        'pending' => 'Pendente',
        'in_progress' => 'Em andamento',
        'completed' => 'Concluída',
        default => $status,
    };
}

function priority_label(string $priority): string
{
    return match ($priority) {
        'low' => 'Baixa',
        'medium' => 'Média',
        'high' => 'Alta',
        default => $priority,
    };
}
