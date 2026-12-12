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
        $host = $_ENV['BDD_HOST'] ?? 'localhost';
        $db   = $_ENV['BDD_NAME'] ?? '';
        $user = $_ENV['BDD_USER'] ?? 'root';
        $pass = $_ENV['BDD_PASSWORD'] ?? '';
        $bdd = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $bdd;
}
