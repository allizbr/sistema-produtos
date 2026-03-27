<?php
require_once __DIR__ . '/auth.php';

use App\Core\Flash;
use App\Core\Response;
use App\Services\Cesta;

exigirAutenticacao();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::redirect('produtos.php');
}

$produtosSelecionados = array_map('intval', $_POST['produtos'] ?? []);
$produtosSelecionados = array_values(array_unique(array_filter($produtosSelecionados)));

if (count($produtosSelecionados) === 0) {
    Flash::set('warning', 'Selecione pelo menos um produto para adicionar à cesta.');
    Response::redirect('produtos.php');
}

$cesta = new Cesta();
$cesta->adicionarProdutos($produtosSelecionados);

Flash::set('success', 'Produtos adicionados à cesta com sucesso.');
Response::redirect('cesta.php');
