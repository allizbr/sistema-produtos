<?php
require_once __DIR__ . '/auth.php';

use App\Core\Database;
use App\Core\Response;
use App\Models\Produto;
use App\Repositories\FornecedorRepository;
use App\Repositories\ProdutoRepository;
use App\View\ProdutoView;

exigirAutenticacao();

$conexao = Database::getInstance()->getConnection();
$produtoRepository = new ProdutoRepository($conexao);
$fornecedorRepository = new FornecedorRepository($conexao);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? 'criar';
    $nome = trim($_POST['nome'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? ''));
    $fornecedorId = (int) ($_POST['fornecedor_id'] ?? 0);
    $id = (int) ($_POST['id'] ?? 0);

    if ($acao === 'excluir') {
        $produtoRepository->excluir($id);
        $produtos = $produtoRepository->listarTodos();

        Response::json([
            'sucesso' => true,
            'tipo' => 'success',
            'mensagem' => 'Produto excluído com sucesso.',
            'listagem' => ProdutoView::tabela($produtos),
            'checkboxes' => ProdutoView::checkboxes($produtos),
        ]);
    }

    if ($nome === '' || $categoria === '' || $descricao === '' || $preco === '' || $fornecedorId <= 0) {
        Response::json([
            'sucesso' => false,
            'tipo' => 'danger',
            'mensagem' => 'Preencha todos os campos do produto.',
        ]);
    }

    if (!is_numeric($preco) || (float) $preco < 0) {
        Response::json([
            'sucesso' => false,
            'tipo' => 'danger',
            'mensagem' => 'Informe um preço válido.',
        ]);
    }

    $fornecedor = $fornecedorRepository->buscarPorId($fornecedorId);

    if ($fornecedor === null) {
        Response::json([
            'sucesso' => false,
            'tipo' => 'danger',
            'mensagem' => 'Fornecedor inválido.',
        ]);
    }

    $produto = new Produto(
        $acao === 'editar' ? $id : null,
        $nome,
        $categoria,
        $descricao,
        (float) $preco,
        $fornecedor
    );

    if ($acao === 'editar') {
        $produtoRepository->atualizar($produto);
        $mensagem = 'Produto atualizado com sucesso.';
    } else {
        $produtoRepository->criar($produto);
        $mensagem = 'Produto cadastrado com sucesso.';
    }

    $produtos = $produtoRepository->listarTodos();

    Response::json([
        'sucesso' => true,
        'tipo' => 'success',
        'mensagem' => $mensagem,
        'listagem' => ProdutoView::tabela($produtos),
        'checkboxes' => ProdutoView::checkboxes($produtos),
    ]);
}

$produtos = $produtoRepository->listarTodos();
Response::json([
    'listagem' => ProdutoView::tabela($produtos),
    'checkboxes' => ProdutoView::checkboxes($produtos),
]);
