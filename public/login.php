<?php

require_once __DIR__ . '/../bootstrap.php';

use App\Auth;
use App\Csrf;

if (Auth::check()) {
    header('Location: tasks.php');
    exit;
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sessão expirada, tente novamente.';
    } else {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $result = Auth::attempt($email, $password);
        if ($result['success']) {
            header('Location: tasks.php');
            exit;
        }
        $errors[] = $result['message'];
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:380px;margin:0 auto;">
    <h1>Entrar</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul style="margin:0;padding-left:1.2rem;">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <?= Csrf::field() ?>
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Entrar</button>
    </form>
    <p style="margin-top:1rem;">Não tem conta? <a href="register.php">Cadastre-se</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
