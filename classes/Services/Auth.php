<?php
namespace App\Services;

use App\Core\Flash;
use App\Core\Response;
use App\Models\Usuario;
use App\Repositories\UsuarioRepository;

class Auth
{
    private const HASH_ALGORITHM = 'sha256';

    public function __construct(private UsuarioRepository $usuarios)
    {
    }

    public function registrar(string $nome, string $email, string $senha): void
    {
        $usuario = new Usuario(null, $nome, $email, hash(self::HASH_ALGORITHM, $senha));
        $this->usuarios->criar($usuario);
    }

    public function autenticar(string $email, string $senha): bool
    {
        $usuario = $this->usuarios->buscarPorEmail($email);

        if ($usuario === null) {
            return false;
        }

        if (hash(self::HASH_ALGORITHM, $senha) !== $usuario->getSenhaHash()) {
            return false;
        }

        $_SESSION['usuario_id'] = $usuario->getId();
        $_SESSION['usuario_email'] = $usuario->getEmail();
        $_SESSION['usuario_nome'] = $usuario->getNome();

        return true;
    }

    public function estaAutenticado(): bool
    {
        return isset($_SESSION['usuario_id'], $_SESSION['usuario_email'], $_SESSION['usuario_nome']);
    }

    public function exigirAutenticacao(): void
    {
        if (!$this->estaAutenticado()) {
            Flash::set('warning', 'Faça login para acessar o sistema.');
            Response::redirect('login.php');
        }
    }

    public function impedirAcessoSeAutenticado(): void
    {
        if ($this->estaAutenticado()) {
            Response::redirect('dashboard.php');
        }
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
    }
}
