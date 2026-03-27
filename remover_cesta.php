<?php
require_once __DIR__ . '/auth.php';

use App\Core\Flash;
use App\Core\Response;
use App\Services\Cesta;

exigirAutenticacao();

$cesta = new Cesta();
$cesta->limpar();
Flash::set('success', 'Cesta limpa com sucesso.');
Response::redirect('cesta.php');
