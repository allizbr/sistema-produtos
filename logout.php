<?php
require_once __DIR__ . '/auth.php';

use App\Core\Flash;
use App\Core\Response;

authServico()->logout();
Flash::set('success', 'Sessão encerrada com sucesso.');
Response::redirect('login.php');
