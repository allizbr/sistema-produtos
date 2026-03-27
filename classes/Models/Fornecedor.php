<?php
namespace App\Models;

class Fornecedor
{
    private ?int $id;
    private string $nome;
    private string $contato;
    private string $telefone;
    private string $endereco;

    public function __construct(?int $id, string $nome, string $contato, string $telefone, string $endereco)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->contato = $contato;
        $this->telefone = $telefone;
        $this->endereco = $endereco;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getContato(): string
    {
        return $this->contato;
    }

    public function getTelefone(): string
    {
        return $this->telefone;
    }

    public function getEndereco(): string
    {
        return $this->endereco;
    }
}
