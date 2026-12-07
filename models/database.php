<?php
require_once __DIR__ . '/../vendor/autoload.php';

function chargerEnvironnement(): void
{
    static $charge = false;
    if (!$charge) {
        Dotenv\Dotenv::createImmutable(__DIR__ . '/..')->safeLoad();
        $charge = true;
    }
}

function getDatabaseConnection(): PDO
{
    static $bdd = null;
    if ($bdd === null) {
        chargerEnvironnement();
        $host = $_ENV['localhost'] ?? 'localhost';
        $db   = $_ENV['my_database'] ?? '';
        $user = $_ENV['my_user'] ?? 'root';
        $pass = $_ENV['my_password'] ?? '';
        $bdd = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $bdd;
}
