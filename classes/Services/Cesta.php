<?php
namespace App\Services;

use App\Models\Produto;

class Cesta
{
    private const SESSION_KEY = 'cesta';

    public function __construct()
    {
        if (!isset($_SESSION[self::SESSION_KEY]) || !is_array($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    public function adicionarProdutos(array $produtoIds): void
    {
        $produtoIds = array_map('intval', $produtoIds);
        $produtoIds = array_values(array_unique(array_filter($produtoIds)));

        $_SESSION[self::SESSION_KEY] = array_values(
            array_unique(array_merge($_SESSION[self::SESSION_KEY], $produtoIds))
        );
    }

    public function limpar(): void
    {
        $_SESSION[self::SESSION_KEY] = [];
    }

    public function getProdutoIds(): array
    {
        return $_SESSION[self::SESSION_KEY];
    }

    public function contarItens(): int
    {
        return count($_SESSION[self::SESSION_KEY]);
    }

    public function calcularTotal(array $produtos): float
    {
        $total = 0.0;

        foreach ($produtos as $produto) {
            if ($produto instanceof Produto) {
                $total += $produto->getPreco();
            }
        }

        return $total;
    }
}
