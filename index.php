<?php
session_start();

require __DIR__ . '/vendor/autoload.php';
Dotenv\Dotenv::createImmutable(__DIR__)->load();

// Contrôleurs (fonctions uniquement)
require_once __DIR__ . '/controllers/helpers.php';
require_once __DIR__ . '/controllers/MusiqueController.php';
require_once __DIR__ . '/controllers/LoginController.php';
require_once __DIR__ . '/controllers/BibliothequeController.php';
require_once __DIR__ . '/controllers/CompteController.php';



chargerEnvironnement();

// "/MusiCode" en local, "" en ligne : vient du .env
$base = rtrim($_ENV['BASE_URL'] ?? '', '/');

$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path   = '/' . trim(substr($uri, strlen($base)), '/');
$method = $_SERVER['REQUEST_METHOD'];

$routes = require __DIR__ . '/config/routes.php';

foreach ($routes as $route => $fonction) {
    [$routeMethod, $routePath] = explode(' ', $route, 2);
    if ($routeMethod !== $method) continue;

    $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $routePath) . '$#';

    if (preg_match($regex, $path, $m)) {
        // Paramètres nommés seulement (ex : id) passés à la fonction
        $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
        $fonction(...array_map('intval', array_values($params)));
        exit;
    }
}

http_response_code(404);
require __DIR__ . '/views/404.php';

php?>