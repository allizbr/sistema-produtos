<?php
require_once __DIR__ . '/bootstrap.php';

use App\Core\Database;
use PDO;

function conectarBanco(): PDO
{
    return Database::getInstance()->getConnection();
}

function criarBancoETabelas(): void
{
    Database::getInstance()->initialize();
}
