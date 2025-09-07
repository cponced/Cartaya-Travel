<?php
$vuelo = $datosreserva['operator']." ".$datosreserva['numberflight'];
$salida = $datosreserva['departurecity'];
$destino = $datosreserva['destinationcity'];
$fechasalida = DateTime::createFromFormat('Y-m-d', $datosreserva['departuredate'])->format('d/m/Y') . " " . $datosreserva['departuretime'];
$fechallegada = DateTime::createFromFormat('Y-m-d', $datosreserva['arrivaldate'])->format('d/m/Y') . " " . $datosreserva['arrivaltime'];
$reservation_id = "RV0000".$id;
$client_name = $datosreserva['nombrecliente'];
$precio = $datosreserva['precio'];

$message = "
<html>
<head>
<title>Confirmación de Reserva</title>
<style>
    .email-container {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        color: #333;
        width: 600px;
        margin: 0 auto;
        border: 1px solid #ddd;
        padding: 20px;
    }
    .header, .footer {
        background-color: #f4f4f4;
        padding: 10px;
        text-align: center;
    }
    .header img {
        max-width: 150px;
    }
    .content {
        padding: 20px;
    }
    .content h1 {
        color: #333;
    }
    .content p {
        margin: 10px 0;
    }
    .details {
        display: flex;
        justify-content: space-between;
        margin-top: 20px;
    }
    .details div {
        width: 48%;
    }
    .footer p {
        font-size: 12px;
        color: #777;
    }
</style>
</head>
<body>
<div class='email-container'>
    <div class='header'>
        <img src='$agency_logo_url' alt='Logo de $agency_name'>
        <p>$agency_name<br>
        $agency_phone<br>
        <a href='mailto:$agency_email'>$agency_email</a></p>
    </div>
    <div class='content'>
        <h1>Confirmación de Reserva</h1>
        <p>Gracias por reservar con nosotros. Aquí están los detalles de su reserva:</p>
        <div class='details'>
            <div>
                <p><strong>ID de Reserva:</strong> $reservation_id</p>
                <p><strong>Vuelo:</strong> $vuelo</p>
                <p><strong>Salida:</strong> $salida</p>
                <p><strong>Destino:</strong> $destino</p>
            </div>
            <div>
                <p><strong>Fecha salida:</strong> $fechasalida</p>
                <p><strong>Fecha llegada:</strong> $fechallegada</p>
                <p><strong>Nombre del Cliente:</strong> $client_name</p>
                <p><strong>Precio:</strong> $precio</p>
            </div>
        </div>
    </div>
    <div class='footer'>
        <p>&copy; 2024 $agency_name. Todos los derechos reservados.</p>
    </div>
</div>
</body>
</html>
";
?>
