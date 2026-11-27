<?php
declare(strict_types=1);

$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$arquivoFisico = __DIR__ . $caminho;

// Se o arquivo existir fisicamente na pasta public (ex: CSS, imagem), serve diretamente
if ($caminho !== '/' && file_exists($arquivoFisico) && !is_dir($arquivoFisico)) {
    return false;
}

// Caso contrário, repassa a requisição para o Front Controller
require_once __DIR__ . '/index.php';