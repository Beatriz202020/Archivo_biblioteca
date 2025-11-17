<?php
require_once 'libros/libro.php'; 
require_once 'Database.php';
require_once 'libros/libro.php';

    require 'funciones/funciones.php';

    $select = new select();
    if (isset($_SESSION['id'])) {
        $user = $select->SelectuserByUser($_SESSION['id']);
    }else {
        header('Location: index.php');
    }

$db = new Database();
$conn = $db->connect();

if (!$conn) {
    die("Error en la conexión a la base de datos.");
}

$libro = new Libro($conn);
$stmt = $libro->leer();

if (!$stmt) {
    die("Error al obtener los libros.");
}
?>
<table border="1">
    <thead>
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Año</th>
            <th>ISBN</th>
            <th>Disponible</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?php echo htmlspecialchars($row['titulo']); ?></td>
            <td><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['apellido']); ?></td>
            <td><?php echo $row['año']; ?></td>
            <td><?php echo htmlspecialchars($row['isbn']); ?></td>
            <td><?php echo $row['disponible'] ? 'Sí' : 'No'; ?></td>
            <td>
                <a href="libro_form.php?id=<?php echo $row['id']; ?>">Editar</a> |
                <a href="libro_eliminar.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Está seguro de eliminar este libro?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
