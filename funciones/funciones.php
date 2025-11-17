<?php

session_start();

require_once 'configuracion/conexion.php';

class Inicio_sesion
{
    public $id;
    private $password;
    private $conexionDB;

    public function InicioSesion($usuario_correo,$password)
    {

    $this->conexionDB=new Conexion;

    $sql="SELECT * FROM usuarios WHERE correo_usuario = '$usuario_correo'";

    $consultaSql  = mysqli_query($this->conexionDB->conexion, $sql);

    $filaConsulta  = mysqli_fetch_array($consultaSql);

    $contra = (!isset($filaConsulta['contra_usuario'])) ? null : $filaConsulta['contra_usuario'];

    if(mysqli_num_rows($consultaSql) > 0) {
        if ($contra == $filaConsulta['contra_usuario']) {
            $this->id = $filaConsulta['id_usuario'];
            return 1;
            /**Registro exitoso */
        } else {
            return 10;
            /**Contraseña incorrecta */
        }
    } else {
        return 100;
        /**usuario no registrado */

    }
}
public function IdUsuario()
{
    return $this->id;
  } 
}

class Select extends Conexion
{
    public function SelectUserByUser($id)
    {
        $resultado = mysqli_query($this->conexion, "SELECT * FROM usuarios WHERE id_usuario = '$id'"); 

        return mysqli_fetch_assoc($resultado);

    }
}
?>
