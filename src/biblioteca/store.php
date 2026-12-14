<?php

require __DIR__ . '/config/conexion.php';
require __DIR__ . '/includes/funciones.php';

$datos = datosLibroDesdePost();

try {
    $sql = "INSERT INTO libros (titulo, autor, isbn, fecha_publicacion, paginas, precio)
            VALUES (:titulo, :autor, :isbn, :fecha_publicacion, :paginas, :precio)";

    $sentencia = conectar()->prepare($sql);
    $sentencia->execute($datos);

    redirigir('success.php?ok=store');
} catch (Throwable $error) {
    error_log($error->getMessage());

    if ($error->getCode() === '23000') {
        redirigir('error.php?error=duplicado');
    }

    redirigir('error.php?error=store');
}