<?php
namespace App\Repositories;

use App\Models\Fornecedor;
use PDO;

class FornecedorRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function criar(Fornecedor $fornecedor): void
    {
        $stmt = $this->connection->prepare(
            'INSERT INTO fornecedores (nome, contato, telefone, endereco) VALUES (:nome, :contato, :telefone, :endereco)'
        );
        $stmt->execute([
            ':nome' => $fornecedor->getNome(),
            ':contato' => $fornecedor->getContato(),
            ':telefone' => $fornecedor->getTelefone(),
            ':endereco' => $fornecedor->getEndereco(),
        ]);
    }

    public function atualizar(Fornecedor $fornecedor): void
    {
        $stmt = $this->connection->prepare(
            'UPDATE fornecedores
             SET nome = :nome, contato = :contato, telefone = :telefone, endereco = :endereco
             WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $fornecedor->getId(),
            ':nome' => $fornecedor->getNome(),
            ':contato' => $fornecedor->getContato(),
            ':telefone' => $fornecedor->getTelefone(),
            ':endereco' => $fornecedor->getEndereco(),
        ]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->connection->prepare('DELETE FROM fornecedores WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function listarTodos(): array
    {
        $stmt = $this->connection->query(
            'SELECT id, nome, contato, telefone, endereco FROM fornecedores ORDER BY id DESC'
        );
        $fornecedores = [];

        foreach ($stmt->fetchAll() as $dados) {
            $fornecedores[] = new Fornecedor(
                (int) $dados['id'],
                $dados['nome'],
                $dados['contato'],
                $dados['telefone'],
                $dados['endereco']
            );
        }

        return $fornecedores;
    }

    public function listarPorNome(): array
    {
        $stmt = $this->connection->query(
            'SELECT id, nome, contato, telefone, endereco FROM fornecedores ORDER BY nome'
        );
        $fornecedores = [];

        foreach ($stmt->fetchAll() as $dados) {
            $fornecedores[] = new Fornecedor(
                (int) $dados['id'],
                $dados['nome'],
                $dados['contato'],
                $dados['telefone'],
                $dados['endereco']
            );
        }

        return $fornecedores;
    }

    public function buscarPorId(int $id): ?Fornecedor
    {
        $stmt = $this->connection->prepare(
            'SELECT id, nome, contato, telefone, endereco FROM fornecedores WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch();

        if (!$dados) {
            return null;
        }

        return new Fornecedor(
            (int) $dados['id'],
            $dados['nome'],
            $dados['contato'],
            $dados['telefone'],
            $dados['endereco']
        );
    }

    public function contar(): int
    {
        return (int) $this->connection->query('SELECT COUNT(*) FROM fornecedores')->fetchColumn();
    }
}
