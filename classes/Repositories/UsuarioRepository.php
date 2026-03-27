<?php
namespace App\Repositories;

use App\Models\Usuario;
use PDO;

class UsuarioRepository
{
    public function __construct(private PDO $connection)
    {
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        $stmt = $this->connection->prepare('SELECT id, nome, email, senha FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $dados = $stmt->fetch();

        if (!$dados) {
            return null;
        }

        return new Usuario((int) $dados['id'], $dados['nome'], $dados['email'], $dados['senha']);
    }

    public function criar(Usuario $usuario): void
    {
        $stmt = $this->connection->prepare('INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)');
        $stmt->execute([
            ':nome' => $usuario->getNome(),
            ':email' => $usuario->getEmail(),
            ':senha' => $usuario->getSenhaHash(),
        ]);
    }
}
