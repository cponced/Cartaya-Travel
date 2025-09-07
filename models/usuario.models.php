<?php 
require_once 'conexionBD.php';

class ModeloUsuario{
    public static function mdlIniciarSesion($tabla, $campo, $valor){
        // MODELO DONDE INICIAMOS SESION
        $conexion = Conexion::conectar();
        $sentencia=$conexion->prepare("SELECT * FROM $tabla WHERE $campo = :$campo");
        $sentencia->bindParam(":".$campo, $valor, PDO::PARAM_STR);
        $sentencia->execute();
        return $sentencia-> fetch();
    
        $sentencia->close();
        $sentencia=null;
        }    

        static public function mdlRegistroUsuario($tabla, $usuario, $dni, $direccion, $pass, $nombre, $email, $telefono, $pais, $fecha_nacimiento, $img_perfil){

            // MODELO DONDE EJECUTAMOS EL REGISTRO
            $conexion = Conexion::conectar();
        
            // PRIMERO VALIDAMOS QUE TANTO EL NOMBRE DE USUARIO COMO EL EMAIL DE REGISTRO NO SEAN REPETIDOS
            $stmtVerificar = $conexion->prepare("SELECT COUNT(*) as cantidad FROM $tabla WHERE usuario = :usuario OR email = :email");
            $stmtVerificar->bindParam(":usuario", $usuario, PDO::PARAM_STR);
            $stmtVerificar->bindParam(":email", $email, PDO::PARAM_STR);
            $stmtVerificar->execute();
        
            $resultado = $stmtVerificar->fetch(PDO::FETCH_ASSOC);
            
            if ($resultado['cantidad'] > 0) {
                return "NO";
            }
        
            $stmtVerificar = null;
            // SI NO ES REPETIDO CON LOS DATOS ENVIAMOS POR EL CONTROLADOR, LOS INTRODUCIMOS EN 
            // EN LA BASE DE DATOS

            $sentencia = $conexion->prepare("INSERT INTO $tabla (nombre, dni, fecha_nacimiento, telefono, pais,direccion, email, usuario, password, img_perfil) VALUES (:nombre, :dni, :fecha_nacimiento, :telefono, :pais,:direccion, :email, :usuario, :pass, :img_perfil)");
        
            $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_STR);
            $sentencia ->bindParam(":dni", $dni, PDO::PARAM_STR);
            $sentencia->bindParam(":pass", $pass, PDO::PARAM_STR);
            $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
            $sentencia->bindParam(":email", $email, PDO::PARAM_STR);
            $sentencia->bindParam(":fecha_nacimiento", $fecha_nacimiento, PDO::PARAM_STR);
            $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
            $sentencia->bindParam(":pais", $pais, PDO::PARAM_STR);
            $sentencia->bindParam(":direccion", $direccion, PDO::PARAM_STR);
            $sentencia->bindParam(":img_perfil", $img_perfil,PDO::PARAM_STR);
        
            $sentencia->execute();
            $sentencia = null;
        
            return "SI";
        }
        

    public static function mdlSacarDatosUsuario($usuario, $tabla){
        // ESTA FUNCION SIRVE PARA MOSTRAR LOS DATOS DE TODOS LOS USUARIOS
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla WHERE COD_USUARIO = :usuario");
        $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_INT);
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function mdlModificarUsuario($tabla,$rutaImagenBD, $id, $dni, $nombre, $email, $fecha_nacimiento, $telefono, $pais, $direccion) {
        // Conectarse a la base de datos
        $conexion = Conexion::conectar();
    
        // Preparar la consulta SQL para actualizar los datos del usuario
        $sentencia = $conexion->prepare("UPDATE $tabla SET nombre = :nombre, DNI = :dni, fecha_nacimiento = :fecha_nacimiento,telefono = :telefono, PAIS = :pais, direccion = :direccion, email = :email, img_perfil = :imagen WHERE cod_usuario = :id");
    
        // Asignar los valores de los parámetros
        //$sentencia->bindParam(":usuario", $usuario, PDO::PARAM_INT);
        $sentencia->bindParam(":id", $id, PDO::PARAM_INT);
        $sentencia->bindParam(":dni", $dni, PDO::PARAM_STR);
        //$sentencia->bindParam(":pass", $pass, PDO::PARAM_STR);
        $sentencia->bindParam(":nombre", $nombre, PDO::PARAM_STR);
        $sentencia->bindParam(":email", $email, PDO::PARAM_STR);
        $sentencia->bindParam(":fecha_nacimiento", $fecha_nacimiento, PDO::PARAM_STR);
        $sentencia->bindParam(":telefono", $telefono, PDO::PARAM_INT);
        $sentencia->bindParam(":pais", $pais, PDO::PARAM_STR);
        $sentencia->bindParam(":direccion", $direccion, PDO::PARAM_STR);
        $sentencia->bindParam(":imagen", $rutaImagenBD, PDO::PARAM_STR);

        // Ejecutar la consulta SQL
        if ($sentencia->execute()) {
            // Si la consulta se ejecuta correctamente, devolver true
            return true;
        } else {
            // Si hay un error, devolver false
            return false;
        }
    }
    
}
?>