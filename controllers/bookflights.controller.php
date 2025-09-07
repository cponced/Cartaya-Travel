<?php

//Este controlador es donde pondremos 
class bookFlightsController {
    public function ctrDatepassengers() {
        if (isset($_POST['passengers']) && is_array($_POST['passengers'])) {
            $passengersData = array();
    
            foreach ($_POST['passengers'] as $index => $passenger) {
                $datos_pasajero = array(
                    'nombre' => filter_var($passenger['nombre'], FILTER_SANITIZE_STRING),
                    'apellidos' => filter_var($passenger['apellidos'], FILTER_SANITIZE_STRING),
                    'telefono' => filter_var($passenger['telefono'], FILTER_SANITIZE_STRING),
                    'genero' => filter_var($passenger['genero'], FILTER_SANITIZE_STRING),
                    'fechaNacimiento' => filter_var($passenger['fechaNacimiento'], FILTER_SANITIZE_STRING)
                );
    
                $passengersData[] = $datos_pasajero;
            }
    
            // Aquí puedes procesar los datos de los pasajeros como necesites
            var_dump($passengersData); // Solo para propósitos de depuración
        } else {
            echo "No se encontraron datos de pasajeros.";
        }
    }
    
    public function ctrFlightReservationEntry($datos) {
        $tablaReserva = "reservas";
        $tablaReservaVuelo = "reservas_vuelos";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            if(isset($_SESSION['id'])){
                $idUsuario = $_SESSION['id'];
            }else{
                $idUsuario=null;
            }
            

            $flightNumber = filter_var($_POST["numberflight"], FILTER_SANITIZE_STRING);
            $operator = filter_var($_POST["operator"], FILTER_SANITIZE_STRING);
            $token = filter_var($_POST["token"], FILTER_SANITIZE_STRING);
            $departureCity = filter_var($_POST["departurecity"], FILTER_SANITIZE_STRING);
            $destinationCity = filter_var($_POST["destinationcity"], FILTER_SANITIZE_STRING);
            $departuredate = filter_var($_POST["departuredate"], FILTER_SANITIZE_STRING);
            $departuretime = filter_var($_POST["departuretime"], FILTER_SANITIZE_STRING);
            $arrivaldate = filter_var($_POST["arrivaldate"], FILTER_SANITIZE_STRING);
            $arrivaltime = filter_var($_POST["arrivaltime"], FILTER_SANITIZE_STRING);
            $nombrecliente = filter_var($_POST["nombrecliente"], FILTER_SANITIZE_STRING);
            $telefono = filter_var($_POST["telefono"], FILTER_SANITIZE_NUMBER_INT);
            $pais = filter_var($_POST["pais"], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $dni = filter_var($_POST["dni"], FILTER_SANITIZE_STRING);
            $precio = filter_var($_POST["precio"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);

            // Insertar los datos del vuelo
            //$reservationId = BookFlightsModels::mdlFlightsBokking($tablaReserva, $tablaReservaVuelo, $nombrecliente, $telefono, $pais, $email, $dni, $precio,$idUsuario, $flightNumber, $operator, $token, $departureCity, $destinationCity, $departureTime, $arrivalTime);
            $registro = BookFlightsModels::mdlIngresoReservaVuelo($tablaReserva, $tablaReservaVuelo, $nombrecliente, $telefono, $pais, $email, $dni, $precio,$idUsuario, $flightNumber, $operator, $token, $departureCity, $destinationCity, $departuredate, $departuretime, $arrivaldate, $arrivaltime);
            
            if ($registro && isset($registro['id'])) {
                $idReserva = $registro['id'];
                $tipo = "vuelo";
                $email = new SendMailController();
                $email->SendMail($idReserva, $datos, $tipo);
            } else {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Error al realizar la reserva</center></div>';
            }
        }
    }
    public function ctrShowFlightReservation(){
        $id = $_SESSION['id'];
        $tabla = 'reservas';
        $datos = BookFlightsModels::mdlShowFlightReservation($id,$tabla);
        return $datos;
    }

}

?>
