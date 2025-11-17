<?php

class Libro {
  private $conn;
  private $table = 'libros';

  public $id;
  public $titulo;
  public $id_autor;
  public $año;
  public $isbn;
  public $disponible;

  public function __construct($db) {
    $this->conn = $db;
  }

  public function crear() {
    $query = 'INSERT INTO '.$this->table.' SET titulo = :titulo, id_autor = :id_autor, año = :año, isbn = :isbn, disponible = 1';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':titulo', $this->titulo);
    $stmt->bindParam(':id_autor', $this->id_autor);
    $stmt->bindParam(':año', $this->año);
    $stmt->bindParam(':isbn', $this->isbn);
    return $stmt->execute();
  }

  public function leer() {
    $query = 'SELECT l.id, l.titulo, a.nombre, a.apellido, l.año, l.isbn, l.disponible 
              FROM '.$this->table.' l 
              JOIN autores a ON l.id_autor = a.id 
              ORDER BY l.titulo';
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
  }

  public function actualizar() {
    $query = 'UPDATE '.$this->table.' SET titulo = :titulo, id_autor = :id_autor, año = :año, isbn = :isbn WHERE id = :id';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':titulo', $this->titulo);
    $stmt->bindParam(':id_autor', $this->id_autor);
    $stmt->bindParam(':año', $this->año);
    $stmt->bindParam(':isbn', $this->isbn);
    $stmt->bindParam(':id', $this->id);
    return $stmt->execute();
  }

  public function eliminar() {
    $query = 'DELETE FROM '.$this->table.' WHERE id = :id';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $this->id);
    return $stmt->execute();
  }

  public function cambiarDisponibilidad($id, $disponible) {
    $query = 'UPDATE '.$this->table.' SET disponible = :disponible WHERE id = :id';
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':disponible', $disponible, PDO::PARAM_BOOL);
    $stmt->bindParam(':id', $id);
    return $stmt->execute();
  }
}
?>