<?php

    require 'funciones/funciones.php';

    $select = new select();
    if (isset($_SESSION['id'])) {
        $user = $select->SelectuserByUser($_SESSION['id']);
    }else {
        header('Location: ../index.php');
    }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {  
    // Las validaciones// 
    if (empty($errores)) {
        $prestamo = new Prestamo($conn);
        $prestamo->id_libro = $id_libro;
        $prestamo->nombre_usuario = $nombre_usuario;
        $prestamo->fecha_prestamo = $fecha_prestamo;
        $prestamo->fecha_devolucion = $fecha_devolucion;

        if ($prestamo->crear()) {
            // Redirecciona al archivo prestamos.php luego de guardar //
            header("Location: index.php");
            exit();
        } else {
            $errores[] = "Error al registrar el préstamo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
    content="width=device-width,initial-scale=1.0">
    <title>Beatriz</title>
</head>
<body>
    <a href="funciones/cerrarSesion.php">Cerrar sesion</a><br>
    <a href="vistaLibros.php">Administrar Libros</a>
    <a href="prestamos.php">Prestamos</a>
     <a href="autores.php">Autores</a>

    
</body>
</html>
