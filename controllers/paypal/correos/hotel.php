<?php
            $hotel_name = $datosreserva['namehotel'];
            $price = $datosreserva['precio'];
            $checkin = $datosreserva['checkin'];
            $checkout = $datosreserva['checkout'];
            $num_people = 2;
            $reservation_id = "RH0000".$id;
            $client_name = $datosreserva['nombrecliente'] ;
            $description = $datosreserva['descripcion'];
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
    .hotel-image {
    width: 100%;
    height: auto;
    max-width: 600px;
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
        <p><strong>Nombre del Hotel:</strong> $hotel_name</p>
        <p><strong>Descripción:</strong> $description</p>
        <p><strong>Precio:</strong> $price</p>
        </div>
        <div>
        <p><strong>Check-in:</strong> $checkin</p>
        <p><strong>Check-out:</strong> $checkout</p>
        <p><strong>Nombre del Cliente:</strong> $client_name</p>
        </div>
    </div>
    </div>
    <div class='footer'>
    <p>&copy; 2024 $agency_name. Todos los derechos reservados.</p>
    </div>
</div>
</body>
</html>
"

?>