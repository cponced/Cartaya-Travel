<?php 
require_once 'conexionBD.php';

class OffersModels{
    static public function mdlRegistroOffers($tabla, $titulo, $descripcion, $imagen, $precio, $numperson, $fechasalida, $fechallegada){
        try {
            $conexion = Conexion::conectar();
    
            $sentencia = $conexion->prepare("INSERT INTO $tabla (titulo, descripcion, precio, imagen, num_personas, fecha_fin, fecha_inicio) VALUES (:titulo, :descripcion, :precio, :imagen, :num_personas, :fecha_fin, :fecha_inicio)");
    
            $sentencia->bindParam(":titulo", $titulo, PDO::PARAM_STR);
            $sentencia->bindParam(":descripcion", $descripcion, PDO::PARAM_STR);
            $sentencia->bindParam(":imagen", $imagen, PDO::PARAM_STR);
            $sentencia->bindParam(":precio", $precio, PDO::PARAM_STR);
            $sentencia->bindParam(":num_personas", $numperson, PDO::PARAM_INT);
            $sentencia->bindParam(":fecha_fin", $fechasalida, PDO::PARAM_STR);
            $sentencia->bindParam(":fecha_inicio", $fechallegada, PDO::PARAM_STR);
    
            $sentencia->execute();
            $sentencia = null;
    
            return "SI";
        } catch (PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }
    
        

    public static function mdlSacarDatosUsuario($usuario, $tabla){
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla WHERE COD_USUARIO = :usuario");
        $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_INT);
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }    
}

?>