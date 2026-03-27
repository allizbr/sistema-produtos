<?php
require_once __DIR__ . '/bootstrap.php';

use App\Core\Database;
use App\Core\Flash;
use App\Core\Response;

try {
    Database::getInstance()->initialize();
    Flash::set('success', 'Banco de dados e tabelas verificados com sucesso.');
} catch (Throwable $erro) {
    Flash::set('danger', 'Erro ao criar banco/tabelas: ' . $erro->getMessage());
}

Response::redirect('login.php');
