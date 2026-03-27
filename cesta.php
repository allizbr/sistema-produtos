<?php
require_once __DIR__ . '/auth.php';

use App\Core\Database;
use App\Repositories\ProdutoRepository;
use App\Services\Cesta;

exigirAutenticacao();

$cesta = new Cesta();
$produtoRepository = new ProdutoRepository(Database::getInstance()->getConnection());
$produtos = $produtoRepository->listarPorIds($cesta->getProdutoIds());
$total = $cesta->calcularTotal($produtos);

$tituloPagina = 'Cesta';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-soft section-intro">
            <div class="card-body p-4">
                <span class="badge-soft mb-3">Resumo da cesta</span>
                <h1 class="h3 mb-2">Acompanhe os itens selecionados</h1>
                <p class="text-muted mb-0">Nesta área, é possível visualizar os produtos escolhidos, conferir o total de itens e acompanhar o valor acumulado da seleção.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-soft">
            <div class="card-body">
                <h2 class="h4 mb-3">Itens da cesta</h2>

                <?php if (!$produtos): ?>
                    <div class="empty-state p-4 text-center text-muted">
                        Sua cesta está vazia.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Categoria</th>
                                    <th>Fornecedor</th>
                                    <th>Preço</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($produtos as $produto): ?>
                                <tr>
                                    <td><?= htmlspecialchars($produto->getNome()) ?></td>
                                    <td><?= htmlspecialchars($produto->getCategoria()) ?></td>
                                    <td><?= htmlspecialchars($produto->getFornecedor()->getNome()) ?></td>
                                    <td>R$ <?= number_format($produto->getPreco(), 2, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-soft">
            <div class="card-body">
                <h2 class="h4">Resumo</h2>
                <p class="mb-2"><strong>Total de produtos:</strong> <?= count($produtos) ?></p>
                <p><strong>Valor total:</strong> R$ <?= number_format($total, 2, ',', '.') ?></p>
                <a href="remover_cesta.php" class="btn btn-outline-danger w-100">Limpar cesta</a>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
