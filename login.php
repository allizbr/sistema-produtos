<?php
require_once __DIR__ . '/auth.php';

use App\Core\Flash;
use App\Core\Response;

impedirAcessoSeAutenticado();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($email === '' || $senha === '') {
        Flash::set('danger', 'Preencha e-mail e senha.');
        Response::redirect('login.php');
    }

    if (!authServico()->autenticar($email, $senha)) {
        Flash::set('danger', 'Credenciais invalidas.');
        Response::redirect('login.php');
    }

    $_SESSION['cesta'] = $_SESSION['cesta'] ?? [];

    Flash::set('success', 'Login realizado com sucesso.');
    Response::redirect('dashboard.php');
}

$flash = Flash::get();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Mini Sistema de Gestão de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-primary-subtle">
    <?php require __DIR__ . '/includes/navbar.php'; ?>
    <div class="container auth-wrapper d-flex align-items-center justify-content-center py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-soft">
                    <div class="card-body p-4 p-lg-5">
                        <h1 class="h3 mb-3 text-center">Mini Sistema de Gestão de Produtos</h1>
                        <p class="text-muted text-center mb-4">Informe suas credenciais para acessar o painel do sistema.</p>

                        <?php if ($flash): ?>
                            <div class="alert alert-<?= htmlspecialchars($flash['tipo']) ?>">
                                <?= htmlspecialchars($flash['mensagem']) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Entrar</button>
                        </form>

                        <div class="text-center mt-4">
                            <p class="mb-2">Ainda não tem conta?</p>
                            <a href="cadastro.php" class="btn btn-outline-primary">Criar conta</a>
                        </div>

                        <div class="text-center mt-3">
                            <a href="criar_db.php" class="link-secondary">Verificar banco automaticamente</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
