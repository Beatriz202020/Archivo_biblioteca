<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE-edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
 
	<title>Registrarse</title>
</head>
<body>

<form id="usuarioForm" action="registrov.php" method="post" novalidate>

  <label for="nombre_usuario">Nombre:</label>
  <input type="text" id="nombre_usuario" name="nombre_usuario" required><br><br>

  <label for="apellido_usuario">Apellido:</label>
  <input type="text" id="apellido_usuario" name="apellido_usuario" required><br><br>

  <label for="ci_usuario">Cédula de Identidad:</label><br>
  <input type="text" id="ci_usuario" name="ci_usuario" required pattern="\d{8,}"><br>
  <span class="error" id="errorCi"></span><br>

  <label for="correo_usuario">Correo Electrónico:</label><br>
  <input type="email" id="correo_usuario" name="correo_usuario" required><br>

  <label for="contra_usuario">Contraseña:</label><br>
  <input type="password" id="contra_usuario" name="contra_usuario" required minlength="6"><br>

  <input type="submit" value="Enviar">
  
</form>
</html>

