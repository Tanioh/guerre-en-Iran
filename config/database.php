<?php
// Database connection helper used by front and admin pages.
function getDbConnection(): mysqli
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = (int) (getenv('DB_PORT') ?: 3306);
    $name = getenv('DB_NAME') ?: 'guerre_iran';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASSWORD') ?: '';

    $mysqli = new mysqli($host, $user, $pass, $name, $port);

    if ($mysqli->connect_error) {
        die('Erreur de connexion a la base de donnees.');
    }

    $mysqli->set_charset('utf8mb4');

    return $mysqli;
}
