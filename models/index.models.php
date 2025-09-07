<?php
require_once 'conexionBD.php';

Class IndexModels{
    // ESTE ES EL MODELOS DONDE RECOGEMOS POR UN ARRAY 
    // X TABLA PARA PODER ASI SACAR LOS DATOS QUE CORRESPONA
    static public function mdlMostrarDatosIndex($tabla) {
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla");
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>