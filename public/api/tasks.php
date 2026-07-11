<?php

require_once __DIR__ . '/../../bootstrap.php';

use App\AuditLogger;
use App\Auth;
use App\TaskRepository;
use App\Validator;

header('Content-Type: application/json; charset=utf-8');

function jsonResponse(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (!Auth::check()) {
    jsonResponse(401, ['error' => 'Não autenticado.']);
}

$repository = new TaskRepository();
$userId = Auth::id();
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            $task = $repository->find($id, $userId);
            if ($task === false) {
                jsonResponse(404, ['error' => 'Tarefa não encontrada.']);
            }
            jsonResponse(200, ['data' => $task]);
        }

        $status = $_GET['status'] ?? null;
        $status = in_array($status, Validator::STATUSES, true) ? $status : null;
        $priority = $_GET['priority'] ?? null;
        $priority = in_array($priority, Validator::PRIORITIES, true) ? $priority : null;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $result = $repository->paginateForUser($userId, $status, $priority, $page, 10);
        jsonResponse(200, ['data' => $result['items'], 'total' => $result['total'], 'page' => $page]);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true) ?? $_POST;
        $errors = Validator::task($input);
        if (!empty($errors)) {
            jsonResponse(422, ['errors' => $errors]);
        }
        $newId = $repository->create($userId, $input);
        AuditLogger::log($newId, $userId, 'create', null, $input);
        jsonResponse(201, ['data' => $repository->find($newId, $userId)]);
        break;

    case 'PUT':
    case 'PATCH':
        if (!$id) {
            jsonResponse(400, ['error' => 'Informe o id da tarefa.']);
        }
        $existing = $repository->find($id, $userId);
        if ($existing === false) {
            jsonResponse(404, ['error' => 'Tarefa não encontrada.']);
        }
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $input = array_merge([
            'title' => $existing['title'],
            'description' => $existing['description'],
            'status' => $existing['status'],
            'priority' => $existing['priority'],
            'due_date' => $existing['due_date'],
        ], $input);
        $errors = Validator::task($input);
        if (!empty($errors)) {
            jsonResponse(422, ['errors' => $errors]);
        }
        $repository->update($id, $userId, $input);
        AuditLogger::log($id, $userId, 'update', $existing, $input);
        jsonResponse(200, ['data' => $repository->find($id, $userId)]);
        break;

    case 'DELETE':
        if (!$id) {
            jsonResponse(400, ['error' => 'Informe o id da tarefa.']);
        }
        $existing = $repository->find($id, $userId);
        if ($existing === false) {
            jsonResponse(404, ['error' => 'Tarefa não encontrada.']);
        }
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        $reason = trim((string) ($body['delete_reason'] ?? ''));
        $errors = Validator::deleteReason($reason);
        if (!empty($errors)) {
            jsonResponse(422, ['errors' => $errors]);
        }
        $repository->softDelete($id, $userId, $reason);
        AuditLogger::log($id, $userId, 'delete', $existing, ['delete_reason' => $reason]);
        jsonResponse(200, ['message' => 'Tarefa excluída com sucesso.']);
        break;

    default:
        jsonResponse(405, ['error' => 'Método não suportado.']);
}
