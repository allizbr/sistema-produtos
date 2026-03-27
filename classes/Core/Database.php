<?php
namespace App\Core;

use PDO;

class Database
{
    private const DB_HOST = 'localhost';
    private const DB_PORT = '3306';
    private const DB_NAME = 'mini_gestao_produtos';
    private const DB_USER = 'root';
    private const DB_PASS = '';

    private static ?Database $instance = null;
    private ?PDO $serverConnection = null;
    private ?PDO $databaseConnection = null;

    private function __construct()
    {
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }

        return self::$instance;
    }

    public function initialize(): void
    {
        $server = $this->getServerConnection();
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . self::DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        $server->exec('USE `' . self::DB_NAME . '`');

        $server->exec(
            'CREATE TABLE IF NOT EXISTS usuarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nome VARCHAR(120) NOT NULL DEFAULT "",
                email VARCHAR(150) NOT NULL UNIQUE,
                senha CHAR(64) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );

        $server->exec(
            'CREATE TABLE IF NOT EXISTS fornecedores (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nome VARCHAR(120) NOT NULL,
                contato VARCHAR(150) NOT NULL,
                telefone VARCHAR(30) NOT NULL DEFAULT "",
                endereco VARCHAR(200) NOT NULL DEFAULT ""
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );

        $server->exec(
            'CREATE TABLE IF NOT EXISTS produtos (
                id INT AUTO_INCREMENT PRIMARY KEY,
                nome VARCHAR(120) NOT NULL,
                categoria VARCHAR(80) NOT NULL DEFAULT "",
                descricao TEXT NOT NULL,
                preco DECIMAL(10, 2) NOT NULL,
                fornecedor_id INT NOT NULL,
                CONSTRAINT fk_produtos_fornecedores
                    FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id)
                    ON DELETE RESTRICT
                    ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );

        $this->garantirColunasAdicionais($server);
    }

    public function getConnection(): PDO
    {
        if ($this->databaseConnection instanceof PDO) {
            return $this->databaseConnection;
        }

        $this->initialize();

        $dsn = 'mysql:host=' . self::DB_HOST . ';port=' . self::DB_PORT . ';dbname=' . self::DB_NAME . ';charset=utf8mb4';
        $this->databaseConnection = new PDO($dsn, self::DB_USER, self::DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return $this->databaseConnection;
    }

    public function getConfig(): array
    {
        return [
            'host' => self::DB_HOST,
            'port' => self::DB_PORT,
            'database' => self::DB_NAME,
            'user' => self::DB_USER,
        ];
    }

    private function getServerConnection(): PDO
    {
        if ($this->serverConnection instanceof PDO) {
            return $this->serverConnection;
        }

        $dsn = 'mysql:host=' . self::DB_HOST . ';port=' . self::DB_PORT . ';charset=utf8mb4';
        $this->serverConnection = new PDO($dsn, self::DB_USER, self::DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        return $this->serverConnection;
    }

    private function garantirColunasAdicionais(PDO $server): void
    {
        $colunasUsuarios = $server->query('SHOW COLUMNS FROM usuarios')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('nome', $colunasUsuarios, true)) {
            $server->exec('ALTER TABLE usuarios ADD COLUMN nome VARCHAR(120) NOT NULL DEFAULT "" AFTER id');
        }

        $colunasFornecedores = $server->query('SHOW COLUMNS FROM fornecedores')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('telefone', $colunasFornecedores, true)) {
            $server->exec('ALTER TABLE fornecedores ADD COLUMN telefone VARCHAR(30) NOT NULL DEFAULT "" AFTER contato');
        }
        if (!in_array('endereco', $colunasFornecedores, true)) {
            $server->exec('ALTER TABLE fornecedores ADD COLUMN endereco VARCHAR(200) NOT NULL DEFAULT "" AFTER telefone');
        }

        $colunasProdutos = $server->query('SHOW COLUMNS FROM produtos')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('categoria', $colunasProdutos, true)) {
            $server->exec('ALTER TABLE produtos ADD COLUMN categoria VARCHAR(80) NOT NULL DEFAULT "" AFTER nome');
        }
        if (!in_array('descricao', $colunasProdutos, true)) {
            $server->exec('ALTER TABLE produtos ADD COLUMN descricao TEXT NOT NULL AFTER categoria');
        }
    }
}
