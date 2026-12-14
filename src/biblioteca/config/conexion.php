<?php

function variableEntorno(string $nombre): string
{
    $valor = getenv($nombre);

    if ($valor === false || $valor === '') {
        throw new RuntimeException("Falta la variable de entorno $nombre");
    }

    return $valor;
}

function conectar(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $host = variableEntorno('DB_HOST');
        $db   = variableEntorno('DB_NAME');
        $user = variableEntorno('DB_USER');
        $pass = variableEntorno('DB_PASS');

        $pdo = new PDO(
            "mysql:host=$host;dbname=$db;charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
    }

    return $pdo;
}