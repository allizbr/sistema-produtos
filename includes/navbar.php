<?php
$usuarioLogado = function_exists('usuarioAutenticado') && usuarioAutenticado();
$linkHome = $usuarioLogado ? 'dashboard.php' : 'login.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= $linkHome ?>">Mini Gestão</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= $linkHome ?>">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="produtos.php">Produtos</a></li>
                <li class="nav-item"><a class="nav-link" href="fornecedores.php">Fornecedores</a></li>
                <li class="nav-item"><a class="nav-link" href="cesta.php">Cesta</a></li>
                <?php if ($usuarioLogado): ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="cadastro.php">Cadastro</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
