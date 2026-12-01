<?php
function getDatabaseConnection() {
    $host = 'localhost';
    $db   = 'my_database';
    $user = 'my_user';
    $pass = 'my_password';
    return new PDO("mysql:host=$host;dbname=$db", $user, $pass);
}

