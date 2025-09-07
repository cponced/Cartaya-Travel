<?php
require_once 'conexionBD.php';

class OfertsModels{
    static public function mdlOferts($tabla){
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla");
        $sentencia -> execute();

        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function mdlShowOffers($tabla, $id){

        $conexion = Conexion::conectar();
        
        // Preparar la consulta
        $sentencia = $conexion->prepare("SELECT * FROM $tabla WHERE id = :id");
        $sentencia->bindParam(":id", $id, PDO::PARAM_INT);
        
        // Ejecutar la consulta
        $sentencia->execute();
        
        // Obtener los resultados
        $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        
        //var_dump($resultados);
        
        return $resultados;
    }

    public static function mdlShowOffersIndex($tabla){

        $conexion = Conexion::conectar();
        
        // Preparar la consulta para obtener los 3 últimos registros
        $sentencia = $conexion->prepare("SELECT * FROM $tabla ORDER BY id DESC LIMIT 3");
        
        // Ejecutar la consulta
        $sentencia->execute();
        $resultados = $sentencia->fetchAll(PDO::FETCH_ASSOC);

        return $resultados;
    }    
}

?>