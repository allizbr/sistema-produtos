<?php
namespace App\Repositories;

use App\Models\Fornecedor;
use App\Models\Produto;
use PDO;

class ProdutoRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function criar(Produto $produto): void
    {
        $stmt = $this->connection->prepare(
            'INSERT INTO produtos (nome, categoria, descricao, preco, fornecedor_id)
             VALUES (:nome, :categoria, :descricao, :preco, :fornecedor_id)'
        );
        $stmt->execute([
            ':nome' => $produto->getNome(),
            ':categoria' => $produto->getCategoria(),
            ':descricao' => $produto->getDescricao(),
            ':preco' => $produto->getPreco(),
            ':fornecedor_id' => $produto->getFornecedor()->getId(),
        ]);
    }

    public function atualizar(Produto $produto): void
    {
        $stmt = $this->connection->prepare(
            'UPDATE produtos
             SET nome = :nome, categoria = :categoria, descricao = :descricao, preco = :preco, fornecedor_id = :fornecedor_id
             WHERE id = :id'
        );
        $stmt->execute([
            ':id' => $produto->getId(),
            ':nome' => $produto->getNome(),
            ':categoria' => $produto->getCategoria(),
            ':descricao' => $produto->getDescricao(),
            ':preco' => $produto->getPreco(),
            ':fornecedor_id' => $produto->getFornecedor()->getId(),
        ]);
    }

    public function excluir(int $id): bool
    {
        $stmt = $this->connection->prepare('DELETE FROM produtos WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    public function listarTodos(): array
    {
        $sql = 'SELECT
                    produtos.id AS produto_id,
                    produtos.nome AS produto_nome,
                    produtos.categoria AS produto_categoria,
                    produtos.descricao AS produto_descricao,
                    produtos.preco AS produto_preco,
                    fornecedores.id AS fornecedor_id,
                    fornecedores.nome AS fornecedor_nome,
                    fornecedores.contato AS fornecedor_contato,
                    fornecedores.telefone AS fornecedor_telefone,
                    fornecedores.endereco AS fornecedor_endereco
                FROM produtos
                INNER JOIN fornecedores ON fornecedores.id = produtos.fornecedor_id
                ORDER BY produtos.id DESC';

        $stmt = $this->connection->query($sql);
        $produtos = [];

        foreach ($stmt->fetchAll() as $dados) {
            $fornecedor = new Fornecedor(
                (int) $dados['fornecedor_id'],
                $dados['fornecedor_nome'],
                $dados['fornecedor_contato'],
                $dados['fornecedor_telefone'],
                $dados['fornecedor_endereco']
            );

            $produtos[] = new Produto(
                (int) $dados['produto_id'],
                $dados['produto_nome'],
                $dados['produto_categoria'],
                $dados['produto_descricao'],
                (float) $dados['produto_preco'],
                $fornecedor
            );
        }

        return $produtos;
    }

    public function listarPorIds(array $ids): array
    {
        if (!$ids) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "SELECT
                    produtos.id AS produto_id,
                    produtos.nome AS produto_nome,
                    produtos.categoria AS produto_categoria,
                    produtos.descricao AS produto_descricao,
                    produtos.preco AS produto_preco,
                    fornecedores.id AS fornecedor_id,
                    fornecedores.nome AS fornecedor_nome,
                    fornecedores.contato AS fornecedor_contato,
                    fornecedores.telefone AS fornecedor_telefone,
                    fornecedores.endereco AS fornecedor_endereco
                FROM produtos
                INNER JOIN fornecedores ON fornecedores.id = produtos.fornecedor_id
                WHERE produtos.id IN ($placeholders)
                ORDER BY produtos.nome";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($ids);
        $produtos = [];

        foreach ($stmt->fetchAll() as $dados) {
            $fornecedor = new Fornecedor(
                (int) $dados['fornecedor_id'],
                $dados['fornecedor_nome'],
                $dados['fornecedor_contato'],
                $dados['fornecedor_telefone'],
                $dados['fornecedor_endereco']
            );

            $produtos[] = new Produto(
                (int) $dados['produto_id'],
                $dados['produto_nome'],
                $dados['produto_categoria'],
                $dados['produto_descricao'],
                (float) $dados['produto_preco'],
                $fornecedor
            );
        }

        return $produtos;
    }

    public function buscarPorId(int $id): ?Produto
    {
        $sql = 'SELECT
                    produtos.id AS produto_id,
                    produtos.nome AS produto_nome,
                    produtos.categoria AS produto_categoria,
                    produtos.descricao AS produto_descricao,
                    produtos.preco AS produto_preco,
                    fornecedores.id AS fornecedor_id,
                    fornecedores.nome AS fornecedor_nome,
                    fornecedores.contato AS fornecedor_contato,
                    fornecedores.telefone AS fornecedor_telefone,
                    fornecedores.endereco AS fornecedor_endereco
                FROM produtos
                INNER JOIN fornecedores ON fornecedores.id = produtos.fornecedor_id
                WHERE produtos.id = :id
                LIMIT 1';

        $stmt = $this->connection->prepare($sql);
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch();

        if (!$dados) {
            return null;
        }

        $fornecedor = new Fornecedor(
            (int) $dados['fornecedor_id'],
            $dados['fornecedor_nome'],
            $dados['fornecedor_contato'],
            $dados['fornecedor_telefone'],
            $dados['fornecedor_endereco']
        );

        return new Produto(
            (int) $dados['produto_id'],
            $dados['produto_nome'],
            $dados['produto_categoria'],
            $dados['produto_descricao'],
            (float) $dados['produto_preco'],
            $fornecedor
        );
    }

    public function contar(): int
    {
        return (int) $this->connection->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
    }
}
