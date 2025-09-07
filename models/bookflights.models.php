<?php 
require_once 'conexionBD.php';

class BookFlightsModels {

    static public function mdlIngresoReservaVuelo($tablaReserva, $tablaReservaVuelo, $nombrecliente, $telefono, $pais, $email, $dni, $precio, $idUsuario, $flightNumber, $operator, $token, $departureCity, $destinationCity, $departuredate, $departuretime, $arrivaldate, $arrivaltime) {
        $conexion = Conexion::conectar();
        $tipo = "RV";
        $idusuario = isset($_SESSION['id']) ? $_SESSION['id'] : null;
    
        // Primera consulta preparada para insertar en la tabla reservas
        $sentenciaReserva = $conexion->prepare("INSERT INTO $tablaReserva (tipo, ciudad_destino, fecha_inicio, fecha_fin, check_in, check_out, precio, clienteid, nombrecliente, telefonocliente, pais, emailcliente, dni) 
                                                VALUES (:tipo, :ciudad, :fecha_inicio, :fecha_fin, :checkin, :checkout, :precio, :clientesesion, :nombrecliente, :telefonocliente, :pais, :emailcliente, :dni)");
        
        $sentenciaReserva->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $sentenciaReserva->bindParam(':ciudad', $destinationCity, PDO::PARAM_STR);
        $sentenciaReserva->bindParam(':fecha_inicio', $departuredate, PDO::PARAM_STR);
        $sentenciaReserva->bindParam(':fecha_fin', $arrivaldate, PDO::PARAM_STR);
        $sentenciaReserva->bindParam(':checkin', $departuretime, PDO::PARAM_STR);
        $sentenciaReserva->bindParam(':checkout', $arrivaltime, PDO::PARAM_STR);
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
    
            // Segunda consulta preparada para insertar en la tabla reservas_vuelos
            $sentenciaReservaHotel = $conexion->prepare("INSERT INTO $tablaReservaVuelo (id, numerovuelo, operador, token, ciudad_salida) 
                                                        VALUES (:id, :numerovuelo, :operador, :token, :ciudad_salida)");
            $sentenciaReservaHotel->bindParam(':id', $lastInsertId, PDO::PARAM_INT);
            $sentenciaReservaHotel->bindParam(':numerovuelo', $flightNumber, PDO::PARAM_STR);
            $sentenciaReservaHotel->bindParam(':operador', $operator, PDO::PARAM_STR);
            $sentenciaReservaHotel->bindParam(':token', $token, PDO::PARAM_STR);
            $sentenciaReservaHotel->bindParam(':ciudad_salida', $departureCity, PDO::PARAM_STR);
    
            if ($sentenciaReservaHotel->execute()) {
                // Devolver el registro insertado en la tabla reservas (opcional)
                $consulta = $conexion->prepare("SELECT * FROM $tablaReserva WHERE id = :lastInsertId");
                $consulta->bindParam(':lastInsertId', $lastInsertId, PDO::PARAM_INT);
                $consulta->execute();
            
                return $consulta->fetch(PDO::FETCH_ASSOC);
            } else {
                return "no";
            }
        } else {
            return "no";
        }
    }
    

    static public function mdlCustomerEntry($tabla, $reservationId, $nombre, $apellidos, $telefono, $genero, $fechaNacimiento) {
        $conexion = Conexion::conectar();
        $sentencia = $conexion->prepare("INSERT INTO $tabla (nombre, apellidos, telefono, fecha_nacimiento, idreserva) VALUES (:nombre, :apellidos, :telefono, :fecha_nacimiento, :idreserva)");

        $sentencia->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $sentencia->bindParam(':apellidos', $apellidos, PDO::PARAM_STR);
        $sentencia->bindParam(':telefono', $telefono, PDO::PARAM_STR);
        $sentencia->bindParam(':fecha_nacimiento', $fechaNacimiento, PDO::PARAM_STR);
        $sentencia->bindParam(':idreserva', $reservationId, PDO::PARAM_INT);

        $sentencia->execute();
    }
            
    public static function mdlShowFlightReservation($usuario, $tabla) {
        $conexion = Conexion::conectar();

        $sentencia = $conexion->prepare("
            SELECT * FROM $tabla 
            LEFT JOIN reservas_vuelos ON $tabla.id = reservas_vuelos.id 
            WHERE $tabla.clienteid = :usuario AND $tabla.tipo = 'RV'
        ");
        $sentencia->bindParam(":usuario", $usuario, PDO::PARAM_INT);
        $sentencia->execute();
        
        return $sentencia->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>