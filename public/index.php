<?php

declare(strict_types=1);

// Carrega o autoload PSR-4 gerado pelo composer
$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    http_response_code(500);
    exit('Erro: execute "composer dump-autoload" para gerar o autoload');
}

require_once $autoloadPath;

if (isset($_GET['url'])) {
    $url = $_GET['url'];
} else {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
    $url = trim($uri, '/');
    if ($url === '') {
        $url = 'chamado/index';
    }
}

$segmentos = explode('/', trim($url, '/'));

// Encontra o nome do controller
$controllerNome = ucfirst($segmentos[0]) . 'Controller';

// Encontra o método
$metodo = $segmentos[1] ?? 'index';

// Encontra o parâmetro
$parametros = array_slice($segmentos, 2);

// Encontrar e instanciar o controller
$controllerClasse = "App\\Controllers\\{$controllerNome}";

if (class_exists($controllerClasse)) {
    $controller = new $controllerClasse();
    if (method_exists($controller, $metodo)) {
        call_user_func_array([$controller, $metodo], $parametros);
    } else {
        http_response_code(404);
        echo "Método '{$metodo}' não encontrado.";
    }
} else {
    http_response_code(404);
    echo "Controller '{$controllerNome}' não encontrado.";
}