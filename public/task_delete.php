<?php

require_once __DIR__ . '/../bootstrap.php';

use App\AuditLogger;
use App\Auth;
use App\Csrf;
use App\Flash;
use App\TaskRepository;
use App\Validator;

Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tasks.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$reason = trim((string) ($_POST['delete_reason'] ?? ''));

if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
    Flash::set('error', 'Sessão expirada, tente novamente.');
    header('Location: tasks.php');
    exit;
}

$repository = new TaskRepository();
$task = $repository->find($id, Auth::id());

if ($task === false) {
    Flash::set('error', 'Tarefa não encontrada.');
    header('Location: tasks.php');
    exit;
}

$errors = Validator::deleteReason($reason);
if (!empty($errors)) {
    Flash::set('error', implode(' ', $errors));
    header('Location: tasks.php');
    exit;
}

$repository->softDelete($id, Auth::id(), $reason);
AuditLogger::log($id, Auth::id(), 'delete', $task, ['delete_reason' => $reason]);
Flash::set('success', 'Tarefa excluída com sucesso.');

header('Location: tasks.php');
exit;
