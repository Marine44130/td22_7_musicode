<?php
session_start();

require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Dossier du site : "/MusiCode" sur XAMPP, "" en ligne
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_URL', $base);

// Chemin demandé, ex : "/musics/3"
$uri  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = '/' . trim(substr($uri, strlen($base)), '/');

$routes = require '/config/routes.php';

foreach ($routes as $route => $controller) {
    // "/musics/{id}" devient la regex "#^/musics/(?P<id>\d+)$#"
    $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>\d+)', $route) . '$#';

    if (preg_match($regex, $path, $matches)) {
        $params = $matches;   // $params['id'] disponible dans le contrôleur
        require $controller;
        exit;
    }
}

http_response_code(404);
require 'views/404.php';