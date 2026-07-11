<?php

require_once __DIR__ . '/../bootstrap.php';

use App\Auth;
use App\TaskRepository;
use App\UserRepository;

Auth::requireLogin();

$tasks = new TaskRepository();
$users = new UserRepository();

$counts = $tasks->countByStatus(Auth::id());
$completed = $counts['completed'];

$createdAt = $users->createdAt(Auth::id());
$daysActive = 1;
if ($createdAt !== null) {
    $days = (int) floor((strtotime(date('Y-m-d')) - strtotime(date('Y-m-d', strtotime($createdAt)))) / 86400) + 1;
    $daysActive = max(1, $days);
}
$avgCompletedPerDay = round($completed / $daysActive, 2);

$oldestOpen = $tasks->oldestOpen(Auth::id(), 5);

$pageTitle = 'Relatório Gerencial';
require __DIR__ . '/includes/header.php';
?>
<div class="card">
    <h1>Relatório Gerencial</h1>

    <h3>Total de tarefas por status</h3>
    <div class="stats-grid">
        <div class="stat-box">
            <div class="value"><?= (int) $counts['pending'] ?></div>
            <div class="label">Pendentes</div>
        </div>
        <div class="stat-box">
            <div class="value"><?= (int) $counts['in_progress'] ?></div>
            <div class="label">Em andamento</div>
        </div>
        <div class="stat-box">
            <div class="value"><?= (int) $counts['completed'] ?></div>
            <div class="label">Concluídas</div>
        </div>
    </div>

    <h3>Média de tarefas concluídas por dia</h3>
    <p>
        <strong><?= e((string) $avgCompletedPerDay) ?></strong> tarefas/dia
        (<?= (int) $completed ?> concluídas ao longo de <?= (int) $daysActive ?> dia(s) desde o cadastro).
        Veja o critério detalhado no README.
    </p>
</div>

<div class="card">
    <h3>5 tarefas mais antigas em aberto</h3>
    <?php if (empty($oldestOpen)): ?>
        <p>Nenhuma tarefa em aberto.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Status</th>
                    <th>Criada em</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($oldestOpen as $task): ?>
                    <tr>
                        <td data-label="Título"><?= e($task['title']) ?></td>
                        <td data-label="Status">
                            <span class="badge badge-<?= e($task['status']) ?>"><?= status_label($task['status']) ?></span>
                        </td>
                        <td data-label="Criada em"><?= e(date('d/m/Y H:i', strtotime($task['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
