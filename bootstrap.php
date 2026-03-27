<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

spl_autoload_register(function (string $class): void {
    $prefixo = 'App\\';

    if (strncmp($class, $prefixo, strlen($prefixo)) !== 0) {
        return;
    }

    $caminhoRelativo = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefixo)));
    $arquivo = __DIR__ . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR . $caminhoRelativo . '.php';

    if (is_file($arquivo)) {
        require_once $arquivo;
    }
});

require_once __DIR__ . '/classes/Support/helpers.php';

use App\Core\Database;

Database::getInstance()->initialize();
