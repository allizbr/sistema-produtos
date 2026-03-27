<?php
require_once __DIR__ . '/bootstrap.php';

use App\Core\Database;
use App\Repositories\UsuarioRepository;
use App\Services\Auth;

function authServico(): Auth
{
    static $auth = null;

    if ($auth instanceof Auth) {
        return $auth;
    }

    $auth = new Auth(new UsuarioRepository(Database::getInstance()->getConnection()));

    return $auth;
}

function usuarioAutenticado(): bool
{
    return authServico()->estaAutenticado();
}

function exigirAutenticacao(): void
{
    authServico()->exigirAutenticacao();
}

function impedirAcessoSeAutenticado(): void
{
    authServico()->impedirAcessoSeAutenticado();
}
