<?php
require_once __DIR__ . '/auth.php';

use App\Core\Database;
use App\Repositories\FornecedorRepository;
use App\Repositories\ProdutoRepository;
use App\Services\Cesta;

exigirAutenticacao();

$conexao = Database::getInstance()->getConnection();
$produtoRepository = new ProdutoRepository($conexao);
$fornecedorRepository = new FornecedorRepository($conexao);
$cesta = new Cesta();

$totalProdutos = $produtoRepository->contar();
$totalFornecedores = $fornecedorRepository->contar();
$totalCesta = $cesta->contarItens();

$tituloPagina = 'Home';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-soft section-intro">
            <div class="card-body p-4">
                <span class="badge-soft mb-3">Painel principal</span>
                <h1 class="h3">Bem-vindo, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></h1>
                <p class="text-muted mb-0">A partir deste painel, é possível acompanhar os cadastros do sistema, consultar os fornecedores vinculados e organizar a cesta de produtos com praticidade.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-soft h-100">
            <div class="card-body">
                <h2 class="h5">Produtos</h2>
                <p class="display-6 mb-0"><?= $totalProdutos ?></p>
                <p class="text-muted mb-0">Quantidade total de produtos cadastrados.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-soft h-100">
            <div class="card-body">
                <h2 class="h5">Fornecedores</h2>
                <p class="display-6 mb-0"><?= $totalFornecedores ?></p>
                <p class="text-muted mb-0">Fornecedores registrados e disponíveis para vínculo.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-soft h-100">
            <div class="card-body">
                <h2 class="h5">Itens na cesta</h2>
                <p class="display-6 mb-0"><?= $totalCesta ?></p>
                <p class="text-muted mb-0">Itens atualmente selecionados na cesta.</p>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
