<?php

use App\Auth;
use App\Flash;

require_once __DIR__ . '/helpers.php';

$pageTitle = $pageTitle ?? 'Gerenciador de Tarefas';
?>
<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="navbar">
    <div>
        <span class="brand">Gerenciador de Tarefas</span>
        <?php if (Auth::check()): ?>
            <a href="tasks.php">Tarefas</a>
            <a href="reports.php">Relatórios</a>
        <?php endif; ?>
    </div>
    <div>
        <?php if (Auth::check()): ?>
            <span>Olá, <?= e(Auth::name()) ?></span>
            <a href="logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Entrar</a>
            <a href="register.php">Cadastrar</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
    <?php foreach (Flash::consume() as $flash): ?>
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>
