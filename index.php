<?php

require_once 'funciones/funciones.php';

$iniciosesion = new Inicio_sesion();

if(isset($_POST['submit'])) {
    $result = $iniciosesion->InicioSesion($_POST['usuario_correo'], $_POST['password']);

    if ($result == 1) {
        $_SESSION['iniciosesion'] = true;
        $_SESSION['id'] = $iniciosesion->IdUsuario();
        header('Location: home.php');
        exit(); // Salir después de redirección
    } else if ($result == 10) {
        echo "<script>alert('Contraseña Incorrecta');</script>";
    } else if ($result == 100) {
        echo "<script>alert('Usuario no registrado:".$_POST['usuario_correo']."');</script>"; 
    }
}
?>


<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, inicial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">

          <title>Beatriz</title> 
          </head>
          <body>
            
            <div class="caja_inicio_sesion">
                <div class="titulo">
                <h1>Biblioteca</h1>
                <div class="caja_inicio_sesion--formulario">
                         <form action="" method="POST">
                    <div class="caja_formulario--fields">
                        <input type="text" name="usuario_correo" placeholder="Nombre de usuario"><br><br>
                        <input type="password" name="password">
                    </div>
                    <div class="caja_formulario--botones">
                        <button type="submit" name="submit">Ingresar</button> 
                        <a href="registro.php">registrarse</a>
                        
                </div>
            </form>
        </div>
    </div> 
</body>

</html>