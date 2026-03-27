<?php
use App\Core\Flash;
use App\Core\Response;

function redirecionar(string $destino): void
{
    Response::redirect($destino);
}

function definirFlash(string $tipo, string $mensagem): void
{
    Flash::set($tipo, $mensagem);
}

function obterFlash(): ?array
{
    return Flash::get();
}
