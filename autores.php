<?php
require_once 'Database.php';
// Defininida la clase autor
class Autor {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }
    public function leer() {
        $query = "SELECT id, nombre, apellido FROM autores";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
// Aqui se usa la clase
$db = new Database();
$conn = $db->connect();
if ($conn === null) {
    echo "Error: No se pudo conectar a la base de datos.";
    exit;
}
$autor = new Autor($conn);
$stmt = $autor->leer();
?>

<table border="1">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['apellido']); ?></td>
            <td>
                <a href="autor_form.php?id=<?php echo $row['id']; ?>">Actualizar</a> |
                <a href="autor_eliminar.php?id=<?php echo $row['id']; ?>" onclick="return confirm('¿Está seguro de eliminar este autor?');">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>