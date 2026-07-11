<?php

require_once __DIR__ . '/../bootstrap.php';

use App\Auth;
use App\Csrf;
use App\Flash;
use App\Validator;

if (Auth::check()) {
    header('Location: tasks.php');
    exit;
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sessão expirada, tente novamente.';
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirmation = (string) ($_POST['password_confirmation'] ?? '');

        if ($name === '') {
            $errors[] = 'O nome é obrigatório.';
        }
        if ($email === '' || !Validator::isValidEmail($email)) {
            $errors[] = 'Informe um e-mail válido.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'A senha deve ter pelo menos 6 caracteres.';
        }
        if ($password !== $passwordConfirmation) {
            $errors[] = 'A confirmação de senha não confere.';
        }

        if (empty($errors)) {
            $result = Auth::register($name, $email, $password);
            if ($result['success']) {
                Flash::set('success', 'Cadastro realizado com sucesso. Faça login para continuar.');
                header('Location: login.php');
                exit;
            }
            $errors[] = $result['message'];
        }
    }
}

$pageTitle = 'Cadastro';
require __DIR__ . '/includes/header.php';
?>
<div class="card" style="max-width:420px;margin:0 auto;">
    <h1>Criar conta</h1>

    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul style="margin:0;padding-left:1.2rem;">
                <?php foreach ($errors as $error): ?>
                    <li><?= e($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <?= Csrf::field() ?>
        <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
        </div>
        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" required minlength="6">
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirmar senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary">Cadastrar</button>
    </form>
    <p style="margin-top:1rem;">Já tem conta? <a href="login.php">Entrar</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
