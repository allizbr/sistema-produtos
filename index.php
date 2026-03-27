<?php
require_once __DIR__ . '/auth.php';

if (usuarioAutenticado()) {
    redirecionar('dashboard.php');
}

redirecionar('login.php');
