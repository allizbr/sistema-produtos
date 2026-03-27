<?php
namespace App\Core;

class Response
{
    public static function redirect(string $destination): void
    {
        header('Location: ' . $destination);
        exit;
    }

    public static function json(array $payload): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
        exit;
    }
}
