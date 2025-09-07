<?php 
require_once 'conexionBD.php';

class BookHotelsModels{
    // static public function mdlIngresoHotel($tabla, $checkindate, $checkoutdate, $cancelacion, $precio, $namehotel, $descripcion, $ciudad, $checkin, $checkout, $idhotel, $nombrecliente, $telefono, $pais, $email, $dni) {
    //     try {
    //         $conexion = Conexion::conectar();
    //         $tipo = "RH";
    
    //         $idusuario = isset($_SESSION['id']) ? $_SESSION['id'] : null;
    
    //         // Mensajes de depuración
    //         error_log("Fecha de inicio: " . $checkindate);
    //         error_log("Fecha de fin: " . $checkoutdate);
    
    //         $sentencia = $conexion->prepare("INSERT INTO $tabla (tipo, ciudad, nombrehotel, idhotel, descripcion, fecha_inicio, fecha_fin, check_in, check_out, precio, clientesesion, nombrecliente, telefonocliente, emailcliente, dnicliente, cancelacion) VALUES (:tipo, :ciudad, :namehotel, :idhotel, :descripcion, :fecha_inicio, :fecha_fin, :checkin, :checkout, :precio, :clientesesion, :nombrecliente, :telefonocliente, :emailcliente, :dnicliente, :cancelacion)");
    
    //         $sentencia->bindParam(':tipo', $tipo, PDO::PARAM_STR);
    //         $sentencia->bindParam(':namehotel', $namehotel, PDO::PARAM_STR);
    //         $sentencia->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
    //         $sentencia->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
    //         $sentencia->bindParam(':checkin', $checkin, PDO::PARAM_STR);
    //         $sentencia->bindParam(':checkout', $checkout, PDO::PARAM_STR);
    //         $sentencia->bindParam(':fecha_inicio', $checkindate, PDO::PARAM_STR);
    //         $sentencia->bindParam(':fecha_fin', $checkoutdate, PDO::PARAM_STR);
    //         $sentencia->bindParam(':idhotel', $idhotel, PDO::PARAM_STR);
    //         $sentencia->bindParam(':nombrecliente', $nombrecliente, PDO::PARAM_STR);
    //         $sentencia->bindParam(':telefonocliente', $telefono, PDO::PARAM_INT);
    //         $sentencia->bindParam(':precio', $precio, PDO::PARAM_STR);
    //         $sentencia->bindParam(':emailcliente', $email, PDO::PARAM_STR);
    //         $sentencia->bindParam(':dnicliente', $dni, PDO::PARAM_STR);
    //         $sentencia->bindParam(':cancelacion', $cancelacion, PDO::PARAM_STR);
    //         $sentencia->bindParam(':clientesesion', $idusuario, PDO::PARAM_INT);
    
    //         if ($sentencia->execute()) {
    //             // Obtener el ID del último registro insertado
    //             $lastInsertId = $conexion->lastInsertId();
                
    //             // Seleccionar el registro recién insertado
    //             $consulta = $conexion->prepare("SELECT * FROM $tabla WHERE id = :lastInsertId");
    //             $consulta->bindParam(':lastInsertId', $lastInsertId, PDO::PARAM_INT);
    //             $consulta->execute();
                
    //             // Devolver el registro
    //             return $consulta->fetch(PDO::FETCH_ASSOC);
    //         } else {
    //             error_log("Error en la ejecución de la sentencia: " . implode(", ", $sentencia->errorInfo()));
    //             return "no";
    //         }
    //     } catch (PDOException $e) {
    //         error_log("Error PDO: " . $e->getMessage());
    //         return "no";
    //     } finally {
    //         $sentencia = null;
    //     }
    // }
    
    static public function mdlIngresoReservaHotel($tablaReserva, $tablaReservaHotel, $checkindate, $checkoutdate, $cancelacion, $precio, $namehotel, $descripcion, $ciudad, $checkin, $checkout, $idhotel, $nombrecliente, $telefono, $pais, $email, $dni) {
        try {
            $conexion = Conexion::conectar();
            $tipo = "RH";
            $idusuario = isset($_SESSION['id']) ? $_SESSION['id'] : null;
    
            // Inserción en la tabla de reservas
            $sentenciaReserva = $conexion->prepare("INSERT INTO $tablaReserva (tipo, ciudad_destino, fecha_inicio, fecha_fin, check_in, check_out, precio, clienteid, nombrecliente, telefonocliente, pais, emailcliente, dni) VALUES (:tipo, :ciudad, :fecha_inicio, :fecha_fin, :checkin, :checkout, :precio, :clientesesion, :nombrecliente, :telefonocliente, :pais, :emailcliente, :dni)");
    
            $sentenciaReserva->bindParam(':tipo', $tipo, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':fecha_inicio', $checkindate, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':fecha_fin', $checkoutdate, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':checkin', $checkin, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':checkout', $checkout, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':precio', $precio, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':clientesesion', $idusuario, PDO::PARAM_INT);
            $sentenciaReserva->bindParam(':nombrecliente', $nombrecliente, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':telefonocliente', $telefono, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':pais', $pais, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':emailcliente', $email, PDO::PARAM_STR);
            $sentenciaReserva->bindParam(':dni', $dni, PDO::PARAM_STR);
    
            if ($sentenciaReserva->execute()) {
                // Obtener el ID del último registro insertado en reservas
                $lastInsertId = $conexion->lastInsertId();
    
                // Inserción en la tabla de reserva_hotel
                $sentenciaReservaHotel = $conexion->prepare("INSERT INTO $tablaReservaHotel (id, nombre, id_hotel, descripcion, cancelacion) VALUES (:id, :namehotel, :id_hotel, :descripcion, :cancelacion)");
                $sentenciaReservaHotel->bindParam(':id', $lastInsertId, PDO::PARAM_INT);
                $sentenciaReservaHotel->bindParam(':namehotel', $namehotel, PDO::PARAM_STR);
                $sentenciaReservaHotel->bindParam(':id_hotel', $idhotel, PDO::PARAM_STR); 
                $sentenciaReservaHotel->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
                $sentenciaReservaHotel->bindParam(':cancelacion', $cancelacion, PDO::PARAM_STR);
    
                if ($sentenciaReservaHotel->execute()) {
                    // Seleccionar el registro recién insertado de la tabla de reservas
                    $consulta = $conexion->prepare("SELECT * FROM $tablaReserva WHERE id = :lastInsertId");
                    $consulta->bindParam(':lastInsertId', $lastInsertId, PDO::PARAM_INT);
                    $consulta->execute();
                    
                    // Devolver el registro
                    return $consulta->fetch(PDO::FETCH_ASSOC);
                } else {
                    return "no";
                }
            } else {
                return "no";
            }
        } catch (PDOException $e) {
            error_log("Error PDO: " . $e->getMessage());
            return "no";
        }
    }
    
    
    public static function mdlShowHotelReservation($usuario, $tabla) {
        $conexion = Conexion::conectar();

        $sentencia = $conexion->prepare("
            SELECT * FROM $tabla 
            LEFT JOIN reserva_hoteles ON $tabla.id = reserva_hoteles.id 
            WHERE $tabla.clienteid = :usuario AND $tabla.tipo = 'RH'
        ");
        $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_INT);
        $sentencia->execute();
        
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }
    
    

    static public function mdlEliminarDatosReserva($id){
        try {
            $conexion = Conexion::conectar();
    
            $sentencia = $conexion->prepare("DELETE FROM reservas WHERE id = :id AND tipo = :tipo");
            $sentencia->bindParam(":id", $id, PDO::PARAM_INT);
            $sentencia->bindValue(":tipo", "RH", PDO::PARAM_STR); 
    
            if ($sentencia->execute()) {
                return true; 
            } else {
                return false; 
            }
        } catch (PDOException $e) {
            error_log("Error al eliminar reserva: " . $e->getMessage());
            return false; 
        }
    }
    
    
}
?>