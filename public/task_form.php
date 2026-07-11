<?php

require_once __DIR__ . '/../bootstrap.php';

use App\AuditLogger;
use App\Auth;
use App\Csrf;
use App\Flash;
use App\TaskRepository;
use App\Validator;

Auth::requireLogin();

$repository = new TaskRepository();
$id = isset($_GET['id']) ? (int) $_GET['id'] : (isset($_POST['id']) ? (int) $_POST['id'] : null);
$task = null;

if ($id) {
    $task = $repository->find($id, Auth::id());
    if ($task === false) {
        Flash::set('error', 'Tarefa não encontrada.');
        header('Location: tasks.php');
        exit;
    }
}

$errors = [];
$input = [
    'title' => $task['title'] ?? '',
    'description' => $task['description'] ?? '',
    'status' => $task['status'] ?? 'pending',
    'priority' => $task['priority'] ?? 'medium',
    'due_date' => $task['due_date'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sessão expirada, tente novamente.';
    } else {
        $input = [
            'title' => trim((string) ($_POST['title'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'status' => (string) ($_POST['status'] ?? ''),
            'priority' => (string) ($_POST['priority'] ?? ''),
            'due_date' => trim((string) ($_POST['due_date'] ?? '')),
        ];

        $errors = Validator::task($input);

        if (empty($errors)) {
            if ($task) {
                $repository->update($id, Auth::id(), $input);
                AuditLogger::log($id, Auth::id(), 'update', $task, $input);
                Flash::set('success', 'Tarefa atualizada com sucesso.');
            } else {
                $newId = $repository->create(Auth::id(), $input);
                AuditLogger::log($newId, Auth::id(), 'create', null, $input);
                Flash::set('success', 'Tarefa criada com sucesso.');
            }
            header('Location: tasks.php');
            exit;
        }
    }
}

$pageTitle = $task ? 'Editar Tarefa' : 'Nova Tarefa';
require __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:600px;margin:0 auto;">
    <h1><?= $task ? 'Editar Tarefa' : 'Nova Tarefa' ?></h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul style="margin:0;padding-left:1.2rem;">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="task_form.php<?= $id ? '?id=' . (int) $id : '' ?>">
        <?= Csrf::field() ?>
        <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

        <div class="form-group">
            <label for="title">Título</label>
            <input type="text" id="title" name="title" value="<?= e($input['title']) ?>" maxlength="200" required>
        </div>

        <div class="form-group">
            <label for="description">Descrição</label>
            <textarea id="description" name="description"><?= e($input['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status" required>
                <option value="pending" <?= $input['status'] === 'pending' ? 'selected' : '' ?>>Pendente</option>
                <option value="in_progress" <?= $input['status'] === 'in_progress' ? 'selected' : '' ?>>Em andamento</option>
                <option value="completed" <?= $input['status'] === 'completed' ? 'selected' : '' ?>>Concluída</option>
            </select>
        </div>

        <div class="form-group">
            <label for="priority">Prioridade</label>
            <select id="priority" name="priority" required>
                <option value="low" <?= $input['priority'] === 'low' ? 'selected' : '' ?>>Baixa</option>
                <option value="medium" <?= $input['priority'] === 'medium' ? 'selected' : '' ?>>Média</option>
                <option value="high" <?= $input['priority'] === 'high' ? 'selected' : '' ?>>Alta</option>
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Data de vencimento</label>
            <input type="date" id="due_date" name="due_date" value="<?= e($input['due_date']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><?= $task ? 'Salvar alterações' : 'Criar tarefa' ?></button>
        <a href="tasks.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
