<?php
class SendMailContactController{
    public function SendMailContact(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $datos = $_POST;
            $to = "carmelo.ponce.2000@gmail.com";
            $subject = "Confirmación de Reserva - CartayaTravel";
    
            // Detalles de la reserva (estos datos podrían provenir de una base de datos o formulario)
    
            $nombre = $datos['name'];
            $apellidos = $datos['last-name'];
            $email = $datos['email'];
            $phone = $datos['phone'];
            $mensaje = $datos['message'];
    
            $agency_logo_url = "https://i.ibb.co/Xp7fnPD/logo-largo.png";
            $agency_name = "Cartaya Travel";
            $agency_phone = "959310886";
            $agency_email = "info@cartayatravel.es";
    
    
            // Plantilla HTML del correo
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
                <h1>MENSAJE DE CONTACTO </h1>
                <div class='details'>
                    <div>
                    <p><strong>Nombre:</strong> $nombre </p>
                    <p><strong>Apellidos:</strong> $apellidos</p>
                    <p><strong>Telefono:</strong> $phone</p>
                    </div>
                    <div>
                    <p><strong>Email:</strong> $email</p>
                    <p><strong>Mensaje</strong> $mensaje</p>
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
    
            // Encabezados para el correo en formato HTML
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
            $headers .= "From: carmelo.ponce.2000@gmail.com" . "\r\n" .
                        "Reply-To: code@soft.com" . "\r\n" .
                        "X-Mailer: PHP/" . phpversion();
    
            // Intentar enviar el correo
            if (mail($to, $subject, $message, $headers)){
                echo '<br><div class="custom-alert custom-alert-success"><center>El correo fue enviado con exito</center></div>'; 
            } else {
                // Si falla, mostrar mensaje de error y detalles del error
                echo '<br><div class="alert alert-danger">Error al enviar el correo</div>'; 
                $error_details = error_get_last();
                if ($error_details) {
                     $mensajeError= $error_details['message'];
                    header("Location: views/paginas/error.php?mensajeError=". urlencode($mensajeError));
                }
            }
        }
    }
    
}

?>