<?php
require_once __DIR__ . '/auth.php';

use App\Core\Database;
use App\Repositories\FornecedorRepository;

exigirAutenticacao();

$repositorioFornecedores = new FornecedorRepository(Database::getInstance()->getConnection());
$fornecedores = $repositorioFornecedores->listarPorNome();

$tituloPagina = 'Produtos';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-soft section-intro">
            <div class="card-body p-4">
                <span class="badge-soft mb-3">Gestão de produtos</span>
                <h1 class="h3 mb-2">Organize o catálogo de produtos</h1>
                <p class="text-muted mb-0">Registre informações detalhadas sobre cada item, incluindo categoria, descrição, valor e fornecedor responsável.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-soft">
            <div class="card-body">
                <h2 class="h4 mb-3">Cadastro de produto</h2>
                <form id="formProduto">
                    <input type="hidden" name="acao" id="produtoAcao" value="criar">
                    <input type="hidden" name="id" id="produtoId">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <input type="text" name="categoria" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preço</label>
                        <input type="number" name="preco" class="form-control" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fornecedor</label>
                        <select name="fornecedor_id" id="fornecedorSelect" class="form-select" required>
                            <option value="">Selecione um fornecedor</option>
                            <?php foreach ($fornecedores as $fornecedor): ?>
                                <option value="<?= (int) $fornecedor->getId() ?>"><?= htmlspecialchars($fornecedor->getNome()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (!$fornecedores): ?>
                        <div class="alert alert-warning">Cadastre ao menos um fornecedor antes de incluir produtos.</div>
                    <?php endif; ?>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary w-100" id="botaoProduto">Salvar produto</button>
                        <button type="button" class="btn btn-outline-secondary d-none" id="cancelarEdicaoProduto" onclick="resetarProduto()">Cancelar edição</button>
                    </div>
                </form>
                <div id="mensagemProduto" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-soft mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Produtos cadastrados</h2>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="carregarProdutos()">Atualizar</button>
                </div>
                <div id="listaProdutos"></div>
            </div>
        </div>

        <div class="card shadow-soft">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Seleção de produtos para a cesta</h2>
                    <a href="cesta.php" class="btn btn-outline-primary btn-sm">Ver cesta</a>
                </div>
                <form method="post" action="adicionar_cesta.php" id="formCesta">
                    <div id="checklistProdutos"></div>
                    <button type="submit" class="btn btn-success mt-3">Adicionar selecionados</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function exibirMensagemProduto(tipo, mensagem) {
    document.getElementById('mensagemProduto').innerHTML =
        `<div class="alert alert-${tipo} mb-0">${mensagem}</div>`;
}

function resetarProduto() {
    const form = document.getElementById('formProduto');
    form.reset();
    document.getElementById('produtoAcao').value = 'criar';
    document.getElementById('produtoId').value = '';
    document.getElementById('botaoProduto').textContent = 'Salvar produto';
    document.getElementById('cancelarEdicaoProduto').classList.add('d-none');
}

function editarProduto(botao) {
    document.getElementById('produtoAcao').value = 'editar';
    document.getElementById('produtoId').value = botao.dataset.produtoId;
    document.querySelector('#formProduto [name="nome"]').value = botao.dataset.produtoNome;
    document.querySelector('#formProduto [name="categoria"]').value = botao.dataset.produtoCategoria;
    document.querySelector('#formProduto [name="descricao"]').value = botao.dataset.produtoDescricao;
    document.querySelector('#formProduto [name="preco"]').value = botao.dataset.produtoPreco;
    document.querySelector('#formProduto [name="fornecedor_id"]').value = botao.dataset.produtoFornecedorId;
    document.getElementById('botaoProduto').textContent = 'Atualizar produto';
    document.getElementById('cancelarEdicaoProduto').classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function excluirProduto(id) {
    if (!confirm('Deseja realmente excluir este produto?')) {
        return;
    }

    const dados = new FormData();
    dados.append('acao', 'excluir');
    dados.append('id', id);

    const resposta = await fetch('ajax_produto.php', { method: 'POST', body: dados });
    const json = await resposta.json();
    exibirMensagemProduto(json.tipo, json.mensagem);

    if (json.sucesso) {
        document.getElementById('listaProdutos').innerHTML = json.listagem;
        document.getElementById('checklistProdutos').innerHTML = json.checkboxes;
        resetarProduto();
    }
}

async function carregarProdutos() {
    const resposta = await fetch('ajax_produto.php');
    const dados = await resposta.json();
    document.getElementById('listaProdutos').innerHTML = dados.listagem;
    document.getElementById('checklistProdutos').innerHTML = dados.checkboxes;
}

document.getElementById('formProduto').addEventListener('submit', async function (event) {
    event.preventDefault();

    await enviarFormularioAjax(this, 'ajax_produto.php', function (dados) {
        exibirMensagemProduto(dados.tipo, dados.mensagem);

        if (dados.sucesso) {
            resetarProduto();
            document.getElementById('listaProdutos').innerHTML = dados.listagem;
            document.getElementById('checklistProdutos').innerHTML = dados.checkboxes;
        }
    });
});

document.getElementById('formCesta').addEventListener('submit', function (event) {
    const selecionados = document.querySelectorAll('input[name="produtos[]"]:checked');

    if (selecionados.length === 0) {
        event.preventDefault();
        exibirMensagemProduto('warning', 'Selecione pelo menos um produto antes de adicionar à cesta.');
    }
});

carregarProdutos();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
