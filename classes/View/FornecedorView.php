<?php
namespace App\View;

class FornecedorView
{
    public static function tabela(array $fornecedores): string
    {
        if (!$fornecedores) {
            return '<div class="empty-state p-4 text-center text-muted">Nenhum fornecedor cadastrado.</div>';
        }

        ob_start();
        ?>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Contato</th>
                        <th>Telefone</th>
                        <th>Endereço</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($fornecedores as $fornecedor): ?>
                    <tr>
                        <td><?= (int) $fornecedor->getId() ?></td>
                        <td><?= htmlspecialchars($fornecedor->getNome()) ?></td>
                        <td><?= htmlspecialchars($fornecedor->getContato()) ?></td>
                        <td><?= htmlspecialchars($fornecedor->getTelefone()) ?></td>
                        <td><?= htmlspecialchars($fornecedor->getEndereco()) ?></td>
                        <td class="text-end">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary me-2"
                                data-fornecedor-id="<?= (int) $fornecedor->getId() ?>"
                                data-fornecedor-nome="<?= htmlspecialchars($fornecedor->getNome(), ENT_QUOTES) ?>"
                                data-fornecedor-contato="<?= htmlspecialchars($fornecedor->getContato(), ENT_QUOTES) ?>"
                                data-fornecedor-telefone="<?= htmlspecialchars($fornecedor->getTelefone(), ENT_QUOTES) ?>"
                                data-fornecedor-endereco="<?= htmlspecialchars($fornecedor->getEndereco(), ENT_QUOTES) ?>"
                                onclick="editarFornecedor(this)"
                            >
                                Editar
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="excluirFornecedor(<?= (int) $fornecedor->getId() ?>)"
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
}
