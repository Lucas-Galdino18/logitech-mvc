<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ChamadoController;
use App\Controllers\TecnicoController;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/':
    case '/chamados':
        $controller = new ChamadoController();
        $controller->index();
        break;

    case '/tecnicos':
        $controller = new TecnicoController();
        $controller->index();
        break;

    default:
        http_response_code(404);
        echo '<h1>404 - Página não encontrada</h1>';
        break;
}