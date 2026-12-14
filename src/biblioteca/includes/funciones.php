<?php

require_once __DIR__ . '/../config/conexion.php';

function e(mixed $valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

function redirigir(string $destino): never
{
    header('Location: ' . $destino);
    exit;
}

function leerId(array $origen): string
{
    if (!isset($origen['id']) || !is_string($origen['id']) || !ctype_digit($origen['id'])) {
        redirigir('error.php?error=id');
    }

    return $origen['id'];
}

function buscarLibro(string $id): array
{
    try {
        $sentencia = conectar()->prepare('SELECT * FROM libros WHERE id = :id');
        $sentencia->execute(['id' => $id]);
        $libro = $sentencia->fetch();
    } catch (Throwable $error) {
        error_log($error->getMessage());
        redirigir('error.php?error=bd');
    }

    if (!$libro) {
        redirigir('error.php?error=libro');
    }

    return $libro;
}

function datosLibroDesdePost(): array
{
    $campos = ['titulo', 'autor', 'isbn', 'fecha_publicacion', 'paginas', 'precio'];

    foreach ($campos as $campo) {
        if (!isset($_POST[$campo]) || !is_string($_POST[$campo])) {
            redirigir('error.php?error=datos');
        }
    }

    $titulo            = trim($_POST['titulo']);
    $autor             = trim($_POST['autor']);
    $isbn              = trim($_POST['isbn']);
    $fecha_publicacion = trim($_POST['fecha_publicacion']);
    $paginas           = trim($_POST['paginas']);
    $precio            = trim($_POST['precio']);

    if ($precio === '') {
        $precio = '0';
    }

    $fecha = DateTime::createFromFormat('Y-m-d', $fecha_publicacion);

    if (
        $titulo === '' ||
        $autor === '' ||
        !preg_match('/^[0-9]{13}$/', $isbn) ||
        !$fecha || $fecha->format('Y-m-d') !== $fecha_publicacion ||
        ($paginas !== '' && !ctype_digit($paginas)) ||
        !is_numeric($precio) || $precio < 0
    ) {
        redirigir('error.php?error=datos');
    }

    return [
        'titulo'            => $titulo,
        'autor'             => $autor,
        'isbn'              => $isbn,
        'fecha_publicacion' => $fecha_publicacion,
        'paginas'           => ($paginas === '') ? null : (int)$paginas,
        'precio'            => $precio,
    ];
}