<?php
namespace App\Models;

class Produto
{
    private ?int $id;
    private string $nome;
    private string $categoria;
    private string $descricao;
    private float $preco;
    private Fornecedor $fornecedor;

    public function __construct(
        ?int $id,
        string $nome,
        string $categoria,
        string $descricao,
        float $preco,
        Fornecedor $fornecedor
    )
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->categoria = $categoria;
        $this->descricao = $descricao;
        $this->preco = $preco;
        $this->fornecedor = $fornecedor;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getFornecedor(): Fornecedor
    {
        return $this->fornecedor;
    }
}
