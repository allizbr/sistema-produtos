<?php
require_once __DIR__ . '/auth.php';
exigirAutenticacao();

$tituloPagina = 'Fornecedores';
require __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
    <div class="col-12">
        <div class="card shadow-soft section-intro">
            <div class="card-body p-4">
                <span class="badge-soft mb-3">Gestão de fornecedores</span>
                <h1 class="h3 mb-2">Administre os fornecedores do sistema</h1>
                <p class="text-muted mb-0">Mantenha os dados cadastrais organizados e atualizados para facilitar o controle das informações de contato e localização.</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-soft">
            <div class="card-body">
                <h2 class="h4 mb-3">Cadastro de fornecedor</h2>
                <form id="formFornecedor">
                    <input type="hidden" name="acao" id="fornecedorAcao" value="criar">
                    <input type="hidden" name="id" id="fornecedorId">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contato</label>
                        <input type="text" name="contato" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" name="telefone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Endereço</label>
                        <input type="text" name="endereco" class="form-control" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary w-100" id="botaoFornecedor">Salvar fornecedor</button>
                        <button type="button" class="btn btn-outline-secondary d-none" id="cancelarEdicaoFornecedor" onclick="resetarFornecedor()">Cancelar edição</button>
                    </div>
                </form>
                <div id="mensagemFornecedor" class="mt-3"></div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-soft">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 mb-0">Fornecedores cadastrados</h2>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="carregarFornecedores()">Atualizar</button>
                </div>
                <div id="listaFornecedores"></div>
            </div>
        </div>
    </div>
</div>

<script>
function exibirMensagemFornecedor(tipo, mensagem) {
    document.getElementById('mensagemFornecedor').innerHTML =
        `<div class="alert alert-${tipo} mb-0">${mensagem}</div>`;
}

function resetarFornecedor() {
    const form = document.getElementById('formFornecedor');
    form.reset();
    document.getElementById('fornecedorAcao').value = 'criar';
    document.getElementById('fornecedorId').value = '';
    document.getElementById('botaoFornecedor').textContent = 'Salvar fornecedor';
    document.getElementById('cancelarEdicaoFornecedor').classList.add('d-none');
}

function editarFornecedor(botao) {
    document.getElementById('fornecedorAcao').value = 'editar';
    document.getElementById('fornecedorId').value = botao.dataset.fornecedorId;
    document.querySelector('#formFornecedor [name="nome"]').value = botao.dataset.fornecedorNome;
    document.querySelector('#formFornecedor [name="contato"]').value = botao.dataset.fornecedorContato;
    document.querySelector('#formFornecedor [name="telefone"]').value = botao.dataset.fornecedorTelefone;
    document.querySelector('#formFornecedor [name="endereco"]').value = botao.dataset.fornecedorEndereco;
    document.getElementById('botaoFornecedor').textContent = 'Atualizar fornecedor';
    document.getElementById('cancelarEdicaoFornecedor').classList.remove('d-none');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

async function excluirFornecedor(id) {
    if (!confirm('Deseja realmente excluir este fornecedor?')) {
        return;
    }

    const dados = new FormData();
    dados.append('acao', 'excluir');
    dados.append('id', id);

    const resposta = await fetch('ajax_fornecedor.php', { method: 'POST', body: dados });
    const json = await resposta.json();
    exibirMensagemFornecedor(json.tipo, json.mensagem);

    if (json.sucesso) {
        document.getElementById('listaFornecedores').innerHTML = json.html;
        resetarFornecedor();
    }
}

async function carregarFornecedores() {
    await carregarConteudo('ajax_fornecedor.php', 'listaFornecedores');
}

document.getElementById('formFornecedor').addEventListener('submit', async function (event) {
    event.preventDefault();

    await enviarFormularioAjax(this, 'ajax_fornecedor.php', function (dados) {
        exibirMensagemFornecedor(dados.tipo, dados.mensagem);

        if (dados.sucesso) {
            resetarFornecedor();
            document.getElementById('listaFornecedores').innerHTML = dados.html;
        }
    });
});

carregarFornecedores();
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
