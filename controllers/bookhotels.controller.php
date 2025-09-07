<?php

class bookHotelController{
    public function ctrReservationEntry($datos) {
        // Seleccionar la tabla
        $tablaReserva = "reservas";
        $tablaReservaHotel = "reserva_hoteles";
    
        // Almacenar los datos de reserva recibidos
        $datosreserva = $_POST;
        $_SESSION['datosreserva'] = $datosreserva;
    
        // Filtrar y sanear los datos de entrada
        $namehotel = filter_input(INPUT_POST, "namehotel", FILTER_SANITIZE_STRING);
        $descripcion = filter_input(INPUT_POST, "descripcion", FILTER_SANITIZE_STRING);
        $ciudad = filter_input(INPUT_POST, "ciudad", FILTER_SANITIZE_STRING);
        $checkin = filter_input(INPUT_POST, "checkin", FILTER_SANITIZE_STRING);
        $checkout = filter_input(INPUT_POST, "checkout", FILTER_SANITIZE_STRING);
        $checkindate = filter_input(INPUT_POST, "checkindate", FILTER_SANITIZE_STRING);
        $checkoutdate = filter_input(INPUT_POST, "checkoutdate", FILTER_SANITIZE_STRING);
        $idhotel = filter_input(INPUT_POST, "idhotel", FILTER_SANITIZE_STRING);
        $nombrecliente = filter_input(INPUT_POST, "nombrecliente", FILTER_SANITIZE_STRING);
        $telefono = filter_input(INPUT_POST, "telefono", FILTER_SANITIZE_NUMBER_INT);
        $cancelacion = filter_input(INPUT_POST, "cancelacion", FILTER_SANITIZE_NUMBER_INT);
        $pais = filter_input(INPUT_POST, "pais", FILTER_SANITIZE_STRING);
        $emailcliente = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
        $dni = filter_input(INPUT_POST, "dni", FILTER_SANITIZE_STRING);
        $precio = filter_input(INPUT_POST, "precio", FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

        //var_dump($_POST);
        // Llamar al modelo para registrar la reserva
            $registro = BookHotelsModels::mdlIngresoReservaHotel($tablaReserva, $tablaReservaHotel, $checkindate, $checkoutdate, $cancelacion, $precio, $namehotel, $descripcion, $ciudad, $checkin, $checkout, $idhotel, $nombrecliente, $telefono, $pais, $emailcliente, $dni);

       // Verificar si la reserva se realizó correctamente
        if ($registro && isset($registro['id'])) {
            $idReserva = $registro['id'];
            $tipo = "hotel";
            $email = new SendMailController();
            $email->SendMail($idReserva, $datos, $tipo);
        } else {
            echo '<br><div class="custom-alert custom-alert-danger"><center>Error al realizar la reserva</center></div>';
        }
    }
    

    public function ctrShowHotelReservation(){
        $id = $_SESSION['id'];
        $tabla = 'reservas';
        $datos = BookHotelsModels::mdlShowHotelReservation($id,$tabla);
        return $datos;
    }

    public function ctrEliminarDatosReserva($id) {
        // Llamar al modelo para eliminar los datos de la reserva
        $resultado = BookHotelsModels::mdlEliminarDatosReserva($id);
    
        // Verificar si la operación fue exitosa
        if ($resultado) {
            echo '<br><div class="custom-alert custom-alert-success"><center>Reserva eliminada con exito</center></div>';
        } else {
            echo '<br><div class="custom-alert custom-alert-danger"><center>Error al eliminar la reserva</center></div>';
        }
    }
    

}
?>