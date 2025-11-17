<?
class Autor {
  private $conn;
  private $table = 'autores';

  public $id;
  public $nombre;
  public $apellido;

  public function __construct($db) {
    $this->conn = $db;
  }
//Aqui se crea// 
  public function crear() {
    $query = 'INSERT INTO '.$this->table.' SET nombre = :nombre, apellido = :apellido';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':nombre', $this->nombre);
    $stmt->bindParam(':apellido', $this->apellido);
    return $stmt->execute();
  }
// LEE// 
  public function leer() {
    $query = 'SELECT * FROM '.$this->table.' ORDER BY apellido';
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
  }

  public function actualizar() {
    $query = 'UPDATE '.$this->table.' SET nombre = :nombre, apellido = :apellido WHERE id = :id';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':nombre', $this->nombre);
    $stmt->bindParam(':apellido', $this->apellido);
    $stmt->bindParam(':id', $this->id);
    return $stmt->execute();
  }

  public function eliminar() {
    $query = 'DELETE FROM '.$this->table.' WHERE id = :id';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $this->id);
    return $stmt->execute();
  }
}
?>






<?php
require_once 'Database.php';
// Se define la clase Autor//
class Autor {
    private $conn;
    public function __construct($db) {
        $this->conn = $db;
    }
    // Aqui el metodo para leer los autores ya existentes//
    public function leer() {
        $query = "SELECT id, nombre, apellido FROM autores";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    // Metodo para insertar un nuevo autor//
    public function insertar($nombre, $apellido) {
        $query = "INSERT INTO autores (nombre, apellido) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        if ($stmt->execute([$nombre, $apellido])) {
            return true;  // Inserción exitosa //
        }
        return false;  // Error en inserción //
    }
  }