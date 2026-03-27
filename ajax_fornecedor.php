<?php
require_once __DIR__ . '/auth.php';

use App\Core\Database;
use App\Core\Response;
use App\Models\Fornecedor;
use App\Repositories\FornecedorRepository;
use App\View\FornecedorView;

exigirAutenticacao();

$repositorio = new FornecedorRepository(Database::getInstance()->getConnection());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? 'criar';
    $nome = trim($_POST['nome'] ?? '');
    $contato = trim($_POST['contato'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($acao === 'excluir') {
        try {
            $repositorio->excluir($id);
        } catch (\Throwable $erro) {
            Response::json([
                'sucesso' => false,
                'tipo' => 'danger',
                'mensagem' => 'Não foi possível excluir o fornecedor. Verifique se existem produtos vinculados.',
            ]);
        }

        Response::json([
            'sucesso' => true,
            'tipo' => 'success',
            'mensagem' => 'Fornecedor excluido com sucesso.',
            'html' => FornecedorView::tabela($repositorio->listarTodos()),
        ]);
    }

    if ($nome === '' || $contato === '' || $telefone === '' || $endereco === '') {
        Response::json([
            'sucesso' => false,
            'tipo' => 'danger',
            'mensagem' => 'Preencha todos os campos do fornecedor.',
        ]);
    }

    $fornecedor = new Fornecedor(
        $acao === 'editar' ? $id : null,
        $nome,
        $contato,
        $telefone,
        $endereco
    );

    if ($acao === 'editar') {
        $repositorio->atualizar($fornecedor);
        $mensagem = 'Fornecedor atualizado com sucesso.';
    } else {
        $repositorio->criar($fornecedor);
        $mensagem = 'Fornecedor cadastrado com sucesso.';
    }

    $fornecedores = $repositorio->listarTodos();

    Response::json([
        'sucesso' => true,
        'tipo' => 'success',
        'mensagem' => $mensagem,
        'html' => FornecedorView::tabela($fornecedores),
    ]);
}

$fornecedores = $repositorio->listarTodos();
echo FornecedorView::tabela($fornecedores);
