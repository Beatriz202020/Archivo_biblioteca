<?php

class Conexion 
{
    public $host = 'localhost';
    public $usuario = 'root';
    public $password = '';
    public $nombreBaseDatos = "sistema_biblioteca";
    public $conexion;

    public function __construct()
{
    $this->conexion= mysqli_connect(
    $this->host,
    $this->usuario,
    $this->password,
    $this->nombreBaseDatos
    );
  }
}