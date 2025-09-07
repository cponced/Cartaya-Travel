<?php 
require_once 'conexionBD.php';

class ApiHotelsModels{
    static public function mdlIngresoHotel($tabla,$precio, $namehotel, $descripcion, $ciudad, $checkin, $checkout, $idhotel, $nombrecliente, $telefono, $pais, $email, $dni){
        $conexion = Conexion::conectar();
        $tipo = "RH";
        $sentencia = $conexion->prepare("INSERT INTO $tabla (tipo, ciudad, nombrehotel, idhotel, descripcion,  check_in, check_out, precio, nombrecliente, telefonocliente, emailcliente, dnicliente) VALUES (:tipo, :ciudad, :namehotel, :idhotel, :descripcion,  :checkin, :checkout, :precio, :nombrecliente, :telefonocliente, :emailcliente, :dnicliente)");

        $sentencia->bindParam(':tipo', $tipo, PDO::PARAM_STR);
        $sentencia->bindParam(':namehotel', $namehotel, PDO::PARAM_STR);
        $sentencia->bindParam(':descripcion', $descripcion, PDO::PARAM_STR);
        $sentencia->bindParam(':ciudad', $ciudad, PDO::PARAM_STR);
        $sentencia->bindParam(':checkin', $checkin, PDO::PARAM_STR);
        $sentencia->bindParam(':checkout', $checkout, PDO::PARAM_STR);
        $sentencia->bindParam(':idhotel', $idhotel, PDO::PARAM_STR);
        $sentencia->bindParam(':nombrecliente', $nombrecliente, PDO::PARAM_STR);
        $sentencia->bindParam(':telefonocliente', $telefono, PDO::PARAM_INT);
        $sentencia->bindParam(':precio', $precio, PDO::PARAM_STR);
        $sentencia->bindParam(':emailcliente', $email, PDO::PARAM_STR);
        $sentencia->bindParam(':dnicliente', $dni, PDO::PARAM_STR);
        
    
        $sentencia->execute();
        $sentencia = null;
    }
}
?>