<?php
/*
    class Modelo
    {
        protected $table;

        public function __construct()
        {
            echo 'esto se ejecuta primero';
        }

        public function obtener($id)
        {
            echo 'hola'.$id;
        }

        public static function obtenerOtro($variable)
        {
            echo 'hola desde la funcion obtenerOtro: '.$variable;
        }

        private function holaBea()
        {
            echo 'esto es privado';
        }

        public function mostrarMensaje()
        {
            $this->holaBea();
        }
    }

    Modelo::obtenerOtro(34);

    $class = new Modelo;

    $idNuevo=1;

    $class->obtener(3); UTILIZAR ESTA

    //$class->holaBea(); //no se ejecuta por ser privado//

    $class->mostrarMensaje();

*/

require_once '../configuracion/conexion.php';

class Modelo
{
    protected $tabla;

    public function __construct()
    {

    }

    public function obtenerTodos($campo, $operador, $id)
    {
        $sql="SELECT * FROM {$this->tabla} WHERE {$campo} {$operador} {$id}";
        $execute= mysqli_query();
        $row=;

    } 

}

    