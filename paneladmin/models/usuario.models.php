<?php 
require_once 'conexionBD.php';

class ModeloUsuario{
    public static function mdlIniciarSesion($tabla, $campo, $valor){
        $conexion = Conexion::conectar();
        $sentencia=$conexion->prepare("SELECT * FROM $tabla WHERE $campo = :$campo");
        $sentencia->bindParam(":".$campo, $valor, PDO::PARAM_STR);
        $sentencia->execute();
        return $sentencia-> fetch();
    
        $sentencia->close();
        $sentencia=null;
        }    

        static public function mdlRegistroUsuario($tabla, $usuario, $pass, $nombre, $email, $telefono, $pais, $fecha_nacimiento){
            $conexion = Conexion::conectar();
        
            $stmtVerificar = $conexion->prepare("SELECT COUNT(*) as cantidad FROM $tabla WHERE usuario = :usuario OR email = :email");
            $stmtVerificar->bindParam(":usuario", $usuario, PDO::PARAM_STR);
            $stmtVerificar->bindParam(":email", $email, PDO::PARAM_STR);
            $stmtVerificar->execute();
        
            $resultado = $stmtVerificar->fetch(PDO::FETCH_ASSOC);
        
            if ($resultado['cantidad'] > 0) {
                return "NO";
            }
        
            $stmtVerificar = null;
        
            $sentencia = $conexion->prepare("INSERT INTO $tabla (nombre, fecha_nacimiento, telefono, pais, email, usuario, password) VALUES (:nombre, :fecha_nacimiento, :telefono, :pais, :email, :usuario, :pass)");
        
            $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_STR);
            $sentencia->bindParam(":pass", $pass, PDO::PARAM_STR);
            $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
            $sentencia->bindParam(":email", $email, PDO::PARAM_STR);
            $sentencia->bindParam(":fecha_nacimiento", $fecha_nacimiento, PDO::PARAM_STR);
            $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
            $sentencia->bindParam(":pais", $pais, PDO::PARAM_STR);
        
            $sentencia->execute();
            $sentencia = null;
        
            return "SI";
        }
        

    public static function mdlSacarDatosUsuario($usuario, $tabla){
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla WHERE COD_USUARIO = :usuario");
        $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_INT);
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }    

    static public function mdlliminarDatosUsuario($id){
        $conexion = Conexion::conectar();

        $sentencia = $conexion->prepare("DELETE FROM usuarios WHERE cod_usuario LIKE :id");
        $sentencia->bindParam(":id", $id, PDO::PARAM_INT);

        if ($sentencia->execute()) {
            return true;
        } else {
            return false; 
        }
    }
}

?>