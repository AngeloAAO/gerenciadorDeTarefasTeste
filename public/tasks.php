<?php

require_once __DIR__ . '/../bootstrap.php';

use App\Auth;
use App\TaskRepository;
use App\Validator;

Auth::requireLogin();

$status = $_GET['status'] ?? '';
$status = in_array($status, Validator::STATUSES, true) ? $status : null;

$priority = $_GET['priority'] ?? '';
$priority = in_array($priority, Validator::PRIORITIES, true) ? $priority : null;

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$repository = new TaskRepository();
$result = $repository->paginateForUser(Auth::id(), $status, $priority, $page, $perPage);
$tasks = $result['items'];
$totalPages = (int) ceil($result['total'] / $perPage) ?: 1;

function taskFilterUrl(?string $status, ?string $priority, int $page): string
{
    $params = ['page' => $page];
    if ($status !== null) {
        $params['status'] = $status;
    }
    if ($priority !== null) {
        $params['priority'] = $priority;
    }
    return 'tasks.php?' . http_build_query($params);
}

$pageTitle = 'Minhas Tarefas';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:0.5rem;">
        <h1>Minhas Tarefas</h1>
        <a href="task_form.php" class="btn btn-primary">Nova Tarefa</a>
    </div>

    <form method="get" action="tasks.php" class="filters">
        <div class="form-group">
            <label for="status">Filtrar por status</label>
            <select id="status" name="status" onchange="this.form.submit()">
                <option value="">Todos</option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pendente</option>
                <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>Em andamento</option>
                <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Concluída</option>
            </select>
        </div>
        <div class="form-group">
            <label for="priority">Filtrar por prioridade</label>
            <select id="priority" name="priority" onchange="this.form.submit()">
                <option value="">Todas</option>
                <option value="low" <?= $priority === 'low' ? 'selected' : '' ?>>Baixa</option>
                <option value="medium" <?= $priority === 'medium' ? 'selected' : '' ?>>Média</option>
                <option value="high" <?= $priority === 'high' ? 'selected' : '' ?>>Alta</option>
            </select>
        </div>
    </form>

    <?php if (empty($tasks)): ?>
        <p>Nenhuma tarefa encontrada.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Status</th>
                    <th>Prioridade</th>
                    <th>Vencimento</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td data-label="Título"><?= e($task['title']) ?></td>
                        <td data-label="Status">
                            <span class="badge badge-<?= e($task['status']) ?>"><?= status_label($task['status']) ?></span>
                        </td>
                        <td data-label="Prioridade">
                            <span class="badge badge-<?= e($task['priority']) ?>"><?= priority_label($task['priority']) ?></span>
                        </td>
                        <td data-label="Vencimento"><?= $task['due_date'] ? e(date('d/m/Y', strtotime($task['due_date']))) : '-' ?></td>
                        <td data-label="Ações" class="actions">
                            <a href="task_form.php?id=<?= (int) $task['id'] ?>" class="btn btn-secondary">Editar</a>
                            <button type="button" class="btn btn-danger"
                                    onclick="document.getElementById('delete-modal-<?= (int) $task['id'] ?>').showModal()">Excluir</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php foreach ($tasks as $task): ?>
            <dialog id="delete-modal-<?= (int) $task['id'] ?>" class="modal">
                <form method="post" action="task_delete.php">
                    <?= \App\Csrf::field() ?>
                    <input type="hidden" name="id" value="<?= (int) $task['id'] ?>">
                    <h3>Confirmar exclusão</h3>
                    <p>Você está prestes a excluir <strong><?= e($task['title']) ?></strong>. A tarefa deixará de aparecer na sua listagem, mas o registro é mantido no banco para histórico.</p>
                    <div class="form-group">
                        <label for="delete_reason-<?= (int) $task['id'] ?>">Motivo da exclusão</label>
                        <textarea id="delete_reason-<?= (int) $task['id'] ?>" name="delete_reason" required maxlength="255"></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Confirmar exclusão</button>
                    <button type="button" class="btn btn-secondary"
                            onclick="document.getElementById('delete-modal-<?= (int) $task['id'] ?>').close()">Cancelar</button>
                </form>
            </dialog>
        <?php endforeach; ?>

        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="<?= e(taskFilterUrl($status, $priority, $i)) ?>"
                       class="btn <?= $i === $page ? 'btn-primary' : 'btn-secondary' ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
