<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $errores = [];
    
    // Se valida el Nombre: no vacío //
    if (empty($_POST['nombre_usuario'])) {
        $errores[] = "El nombre es obligatorio.";
    }

    // Se valida el Apellido: no vacío //
    if (empty($_POST['apellido_usuario'])) {
        $errores[] = "El apellido es obligatorio.";
    }

    // Se Valida la Cédula: al menos 8 dígitos numéricos //
    if (empty($_POST['ci_usuario']) || !preg_match('/^\d{8,}$/', $_POST['ci_usuario'])) {
        $errores[] = "Por favor, ingrese una cédula válida.";
    }

    // Se valida el correo electrónico //
    if (empty($_POST['correo_usuario']) || !filter_var($_POST['correo_usuario'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Por favor, ingrese un correo electrónico válido.";
    }

    // Se valida la contraseña: mínimo 6 caracteres //
    if (empty($_POST['contra_usuario']) || strlen($_POST['contra_usuario']) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    // Mostrar los errores o proceder con la inserción //
    if (!empty($errores)) {
        echo "<h3>Errores:</h3><ul>";
        foreach ($errores as $error) {
            echo "<li>" . htmlspecialchars($error) . "</li>";
        }
        echo "</ul>";
        echo '<p><a href="javascript:history.back()">Volver atrás</a></p>';
    } else {
        // Recibe y almacena los datos en variables //
        $id_usuario = $_POST['id_usuario'];
        $nombre_usuario = $_POST['nombre_usuario'];
        $apellido_usuario = $_POST['apellido_usuario'];
        $ci_usuario = $_POST['ci_usuario'];
        $correo_usuario = $_POST['correo_usuario'];
        $contra_usuario = password_hash($_POST['contra_usuario'], PASSWORD_DEFAULT); // Hashear la contraseña por seguridad

        // Se conecta a la base de datos //
        $servername = "localhost"; // Cambia si es necesario
        $username = "root"; // Cambia por tu usuario de BD
        $password = ""; // Cambia por tu contraseña de BD
        $dbname = "sistema_biblioteca"; // Cambia por el nombre de tu BD

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Se verifica la conexión //
        if ($conn->connect_error) {
            die("Conexión fallida: " . $conn->connect_error);
        }

        // Prepara la consulta de inserción //
        $stmt = $conn->prepare("INSERT INTO usuarios (id_usuario, nombre_usuario, apellido_usuario, ci_usuario, correo_usuario, contra_usuario) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $id_usuario, $nombre_usuario, $apellido_usuario, $ci_usuario, $correo_usuario, $contra_usuario);

        // Ejecuta la inserción //
        if ($stmt->execute()) {
            // Redirigir a index.php si la inserción es exitosa
            header("Location: index.php");
            exit(); // Asegurarse de que el script termine después de la redirección
        } else {
            echo "<h3>Error al registrar: " . $stmt->error . "</h3>";
            echo '<p><a href="javascript:history.back()">Volver atrás</a></p>';
        }

        // Cerrar la conexión //
        $stmt->close();
        $conn->close();
    }
} else {
    echo "<p>No se enviaron datos del formulario.</p>";
}
?>
