<?php
namespace App\View;

class ProdutoView
{
    public static function tabela(array $produtos): string
    {
        if (!$produtos) {
            return '<div class="empty-state p-4 text-center text-muted">Nenhum produto cadastrado.</div>';
        }

        ob_start();
        ?>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Fornecedor</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td><?= (int) $produto->getId() ?></td>
                        <td><?= htmlspecialchars($produto->getNome()) ?></td>
                        <td><?= htmlspecialchars($produto->getCategoria()) ?></td>
                        <td class="text-muted small"><?= nl2br(htmlspecialchars($produto->getDescricao())) ?></td>
                        <td>R$ <?= number_format($produto->getPreco(), 2, ',', '.') ?></td>
                        <td><?= htmlspecialchars($produto->getFornecedor()->getNome()) ?></td>
                        <td class="text-end">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary me-2"
                                data-produto-id="<?= (int) $produto->getId() ?>"
                                data-produto-nome="<?= htmlspecialchars($produto->getNome(), ENT_QUOTES) ?>"
                                data-produto-categoria="<?= htmlspecialchars($produto->getCategoria(), ENT_QUOTES) ?>"
                                data-produto-descricao="<?= htmlspecialchars($produto->getDescricao(), ENT_QUOTES) ?>"
                                data-produto-preco="<?= htmlspecialchars((string) $produto->getPreco(), ENT_QUOTES) ?>"
                                data-produto-fornecedor-id="<?= (int) $produto->getFornecedor()->getId() ?>"
                                onclick="editarProduto(this)"
                            >
                                Editar
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="excluirProduto(<?= (int) $produto->getId() ?>)"
                            >
                                Excluir
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
        return (string) ob_get_clean();
    }

    public static function checkboxes(array $produtos): string
    {
        if (!$produtos) {
            return '<div class="empty-state p-4 text-center text-muted">Cadastre produtos para montar a cesta.</div>';
        }

        ob_start();
        ?>
        <div class="row g-2">
            <?php foreach ($produtos as $produto): ?>
                <div class="col-md-6">
                    <label class="border rounded p-3 d-flex align-items-start gap-2 w-100">
                        <input class="form-check-input mt-1" type="checkbox" name="produtos[]" value="<?= (int) $produto->getId() ?>">
                        <span>
                            <strong><?= htmlspecialchars($produto->getNome()) ?></strong><br>
                            <small class="d-block text-secondary"><?= htmlspecialchars($produto->getCategoria()) ?></small>
                            <small class="text-muted">
                                <?= htmlspecialchars($produto->getFornecedor()->getNome()) ?> |
                                R$ <?= number_format($produto->getPreco(), 2, ',', '.') ?>
                            </small>
                        </span>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        <?php
        return (string) ob_get_clean();
    }
}
