<?php
require_once __DIR__ . '/auth.php';

use App\Core\Database;
use App\Core\Flash;
use App\Core\Response;
use App\Models\Usuario;
use App\Repositories\UsuarioRepository;

impedirAcessoSeAutenticado();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $confirmacao = trim($_POST['confirmacao'] ?? '');

    if ($nome === '' || $email === '' || $senha === '' || $confirmacao === '') {
        Flash::set('danger', 'Preencha todos os campos.');
        Response::redirect('cadastro.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Flash::set('danger', 'Informe um e-mail válido.');
        Response::redirect('cadastro.php');
    }

    if ($senha !== $confirmacao) {
        Flash::set('danger', 'As senhas nao conferem.');
        Response::redirect('cadastro.php');
    }

    $repositorio = new UsuarioRepository(Database::getInstance()->getConnection());

    if ($repositorio->buscarPorEmail($email) !== null) {
        Flash::set('warning', 'Já existe um usuário com esse e-mail.');
        Response::redirect('cadastro.php');
    }

    $usuario = new Usuario(null, $nome, $email, hash('sha256', $senha));
    $repositorio->criar($usuario);

    Flash::set('success', 'Cadastro realizado com sucesso. Faça login para continuar.');
    Response::redirect('login.php');
}

$flash = Flash::get();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | Mini Sistema de Gestão de Produtos</title>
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
                        <h1 class="h3 mb-3 text-center">Criar Usuário</h1>
                        <p class="text-muted text-center mb-4">Preencha os dados abaixo para registrar um novo acesso ao sistema.</p>

                        <?php if ($flash): ?>
                            <div class="alert alert-<?= htmlspecialchars($flash['tipo']) ?>">
                                <?= htmlspecialchars($flash['mensagem']) ?>
                            </div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Nome</label>
                                <input type="text" name="nome" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Confirmar senha</label>
                                <input type="password" name="confirmacao" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
                        </form>

                        <div class="text-center mt-4">
                            <a href="login.php" class="btn btn-outline-secondary">Voltar para login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
