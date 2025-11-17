<?php

require_once 'Database.php';
require_once 'Libro.php';

$db = new Database();
$conn = $db->connect();
$libro = new Libro($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libro->titulo = $_POST['titulo'];
    $libro->id_autor = $_POST['id_autor'];
    $libro->año = $_POST['año'];
    $libro->isbn = $_POST['isbn'];

    if (!empty($_POST['id'])) {
        $libro->id = $_POST['id'];
        $libro->actualizar();
        header('Location: vistaLibro.php');
    } else {
        $libro->crear();
        header('Location: vistaLibro.php');
    }
}
?>