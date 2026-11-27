<?php
declare(strict_types=1);

// Autoloader PSR-4: converte 'App\Controllers\Classe' em '../app/Controllers/Classe.php'
spl_autoload_register(function (string $classe): void {
    $prefixo = 'App\\';
    $diretorioBase = __DIR__ . '/../app/';

    $tamanhoPrefixo = strlen($prefixo);
    if (strncmp($prefixo, $classe, $tamanhoPrefixo) !== 0) {
        return;
    }

    $classeRelativa = substr($classe, $tamanhoPrefixo);
    $arquivo = $diretorioBase . str_replace('\\', '/', $classeRelativa) . '.php';

    if (file_exists($arquivo)) {
        require $arquivo;
    }
});

// 1. Captura a rota via $_GET['url'] ou diretamente da URL limpa ($_SERVER['REQUEST_URI'])
$rotaBruta = $_GET['url'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$urlLimpa = trim((string) $rotaBruta, '/');

// Define rota padrão caso acesse a raiz '/'
if ($urlLimpa === '') {
    $urlLimpa = 'chamado/index';
}

// 2. Divide a URL em segmentos
$segmentos = explode('/', $urlLimpa);

// 3. Define o nome da classe Controller com Namespace
$controllerNome = ucfirst($segmentos[0]) . 'Controller';
$classeCompleta = 'App\\Controllers\\' . $controllerNome;

// 4. Define o método (padrão: 'index') e parâmetros adicionais
$metodo = $segmentos[1] ?? 'index';
$parametros = array_slice($segmentos, 2);

// 5. Validação e Instanciação Dinâmica via Autoload
if (class_exists($classeCompleta)) {
    $controller = new $classeCompleta();

    if (method_exists($controller, $metodo)) {
        call_user_func_array([$controller, $metodo], $parametros);
    } else {
        http_response_code(404);
        echo "<h1>Erro 404</h1><p>Ação '{$metodo}' não encontrada no controlador.</p>";
    }
} else {
    http_response_code(404);
    echo "<h1>Erro 404</h1><p>Página ou recurso '{$segmentos[0]}' não existe.</p>";
}