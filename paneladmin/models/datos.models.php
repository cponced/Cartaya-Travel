<?php
require_once 'conexionBD.php';

Class AdminDatosModels{
    static public function mdlMostrarDatosAdmin($tabla) {
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla");
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }
    static public function mdlMostrarDatosAdminReserva($tabla) {
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM reservas LEFT JOIN $tabla on reservas.id = $tabla.id");
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }
    static public function mdlContarDatosAdminUsuarios($tabla){
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT count(cod_usuario) FROM $tabla");
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }

    static public function mdlContarDatosAdminUsuariosSemanas($tabla){
        $conexion = Conexion::conectar();
        
        // Obtener la fecha de hace una semana atrás
        $fecha_hace_una_semana = date('Y-m-d H:i:s', strtotime('-1 week'));
    
        // Consulta SQL para contar los nuevos usuarios registrados en la última semana
        $sql = "SELECT COUNT(cod_usuario) AS total_nuevos_usuarios 
                FROM $tabla 
                WHERE fecha_alta >= :fecha_hace_una_semana";
    
        // Preparar y ejecutar la consulta SQL
        $sentencia = $conexion->prepare($sql);
        $sentencia->bindParam(':fecha_hace_una_semana', $fecha_hace_una_semana, PDO::PARAM_STR);
        $sentencia->execute();
    
        // Obtener el resultado como un array asociativo
        $resultado = $sentencia->fetch(PDO::FETCH_ASSOC);
    
        // Devolver el resultado
        return $resultado;
    }
    

    static public function mdlContarDatosReserva($reservas) {
        $conexion = Conexion::conectar();
    
        $sqlHoteles = "SELECT COUNT(*) AS total_hoteles FROM $reservas WHERE tipo = :tipoHoteles";
        $sqlVuelos = "SELECT COUNT(*) AS total_vuelos FROM $reservas WHERE tipo = :tipoVuelos";
    
        // Preparar las sentencias
        $sentenciaHoteles = $conexion->prepare($sqlHoteles);
        $sentenciaVuelos = $conexion->prepare($sqlVuelos);
    
        // Bindear parámetros y ejecutar las consultas
        $tipoHoteles = "RH";
        $tipoVuelos = "RV";
    
        $sentenciaHoteles->bindParam(":tipoHoteles", $tipoHoteles, PDO::PARAM_STR);
        $sentenciaHoteles->execute();
        $resultadoHoteles = $sentenciaHoteles->fetch(PDO::FETCH_ASSOC);
    
        $sentenciaVuelos->bindParam(":tipoVuelos", $tipoVuelos, PDO::PARAM_STR);
        $sentenciaVuelos->execute();
        $resultadoVuelos = $sentenciaVuelos->fetch(PDO::FETCH_ASSOC);
    
        // Retornar los resultados como un array asociativo
        return array(
            'total_hoteles' => $resultadoHoteles['total_hoteles'],
            'total_vuelos' => $resultadoVuelos['total_vuelos']
        );
    }
    
    

    // static public function mdlEliminarDatosAdminUsuario($id){
    //     $conexion = Conexion::conectar();

    //     $sentencia = $conexion->prepare("DELETE FROM reservahoteles WHERE id LIKE :id");
    //     $sentencia->bindParam(":id", $id, PDO::PARAM_INT);

    //     if ($sentencia->execute()) {
    //         return true;
    //     } else {
    //         return false; 
    //     }
    // }

    static public function mdlEliminarDatosOferta($id){
        $conexion = Conexion::conectar();

        $sentencia = $conexion->prepare("DELETE FROM ofertas WHERE id LIKE :id");
        $sentencia->bindParam(":id", $id, PDO::PARAM_INT);

        if ($sentencia->execute()) {
            return true;
        } else {
            return false; 
        }
    }

    static public function mdlEliminarDatosReservas($id){
        $conexion = Conexion::conectar();

        $sentencia = $conexion->prepare("DELETE FROM reservas WHERE id LIKE :id");
        $sentencia->bindParam(":id", $id, PDO::PARAM_INT);

        if ($sentencia->execute()) {
            return true;
        } else {
            return false; 
        }
    }

    static public function ctrObtenerModificarDatosUsuario($campo, $id, $tabla) {
        $conexion = Conexion::conectar();
    
        $sentencia = $conexion->prepare("SELECT * FROM $tabla WHERE cod_usuario LIKE :id");
        $sentencia -> bindParam(":id", $id, PDO::PARAM_INT);
        $sentencia->execute();
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }


}

?>