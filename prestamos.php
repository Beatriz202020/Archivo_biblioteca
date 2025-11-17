<?php
require_once 'Database.php'; // Se incluye la clase//

// Se instancia la clase y conecta a la base de datos//
$db = new Database();
$conn = $db->connect();

// Función para obtener todos los libros //
function obtenerLibros($conn) {
    $stmt = $conn->prepare("SELECT titulo FROM libros"); 
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para obtener todos los usuarios//
function obtenerUsuarios($conn) {
$stmt = $conn->prepare("SELECT  nombre_usuario FROM usuarios");
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Se itera para mostrar o usar $usuarios //
foreach($usuarios as $usuario) {
    echo htmlspecialchars($usuario['nombre_usuario']);
}



}

// Se usa la función para obtener todos los préstamos con nombres de libros y usuarios //
function obtenerPrestamos($conn) {
    $stmt = $conn->prepare("
        SELECT p.id, l.titulo AS libro, u.nombre AS usuario, p.fecha_prestamo, p.fecha_devolucion, p.devuelto
        FROM prestamos p
        JOIN libros l ON p.id_libro = l.id
        JOIN usuarios u ON p.id_usuario = u.id
    ");
$stmt = $conn->prepare("SELECT nombre_usuario FROM usuarios");
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Luego se itera para mostrar o usar $usuarios //
foreach($usuarios as $usuario) {
    echo htmlspecialchars($usuario['nombre_usuario']);
}
     

}

// Aqui se procesa el formulario de la inserción// 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_libro= $_POST['id_libro'];
    $id_usuario = $_POST['id_usuario'];
    $fechaPrestamo = $_POST['fechaPrestamo'];
    $fechaDevolucion = $_POST['fechaDevolucion'];
    $devuelto = $_POST['devuelto'];


    $stmt = $conn->prepare("INSERT INTO prestamos (id_libro, id_usuario, fecha_prestamo, fecha_devolucion, devuelto) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$id_libro, $id_usuario, $fechaPrestamo, $fechaDevolucion, $devuelto]);

    $stmt = $conn->prepare("SELECT id_usuario, nombre_usuario FROM usuarios");
    echo htmlspecialchars($usuario['nombre_usuario']);
    

    // Redirige a la pagina //
    header("Location: home.php");
    exit;
}

// Se obtiene los datos para el formulario y la tabla //
$libros = obtenerLibros($conn);
$usuarios = obtenerUsuarios($conn);
$prestamos = obtenerPrestamos($conn);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Préstamos</title>
</head>
<body>
    <h1>Libros Prestados</h1>
    
    <!-- Se crea el formulario para agregar un nuevo préstamo -->
    <form id="prestamoForm" method="POST" action="">
        <h2>Agregar Nuevo Préstamo</h2>
        
        <label for="id_libro">Libro:</label>
        <select id="id_libro" name="id_libro" required>
            <option value="">Selecciona un libro</option>
            <?php foreach ($libros as $libro): ?>
                <option value="<?php echo $libro['titulo']; ?>"><?php echo htmlspecialchars($libro['titulo']); ?></option>
            <?php endforeach; ?>
        </select>
        
        <label for="id_usuario">Usuario:</label>
        <select id="id_usuario" name="id_usuario" required>
            <option value="">Selecciona un usuario</option>
            <option value="">1</option>
            <?php foreach ($usuarios as $usuario): ?>
                <option value="<?php echo $usuario['id']; ?>"><?php echo htmlspecialchars($usuario['nombre']); ?></option>
            <?php endforeach; ?>
        </select>
        
        <label for="fechaPrestamo">Fecha Préstamo:</label>
        <input type="date" id="fechaPrestamo" name="fechaPrestamo" required>
        
        <label for="fechaDevolucion">Fecha Devolución:</label>
        <input type="date" id="fechaDevolucion" name="fechaDevolucion" required>
        
        <label for="devuelto">Devuelto:</label>
        <select id="devuelto" name="devuelto">
            <option value="No">No</option>
            <option value="Sí">Sí</option>
        </select>

        <button type="submit">Agregar Préstamo</button>
    </form>

    <!-- Tabla para mostrar los préstamos -->
    <table border="1">
        <thead>
            <tr>
                <th>Libro</th>
                <th>Usuario</th>
                <th>Fecha Préstamo</th>
                <th>Fecha Devolución</th>
                <th>Devuelto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        </tbody>
    </table>

    <script>
        // Se usa la función para eliminar un préstamo //
        function eliminarPrestamo(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este préstamo?')) {
                fetch('eliminar_prestamo.php', { 
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                .then(response => response.text())
                .then(data => {
                    if (data === 'success') {
                        location.reload(); // Se recarga la página para actualizar la tabla //
                    } else {
                        alert('Error al eliminar');
                    }
                });
            }
        }
    </script>
</body>
</html>