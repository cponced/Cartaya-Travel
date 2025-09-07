<?php
class SendMailController {
    public function SendMail($id, $datosreserva, $tipo) {
        // Datos de la agencia
        $agency_logo_url = "https://i.ibb.co/Xp7fnPD/logo-largo.png";
        $agency_name = "Cartaya Travel";
        $agency_phone = "959310886";
        $agency_email = "info@cartayatravel.es";

        // Dirección de correo destinatario y asunto comunes
        $to = "cponced18@gmail.com";
        $subject = "Confirmación de Reserva - CartayaTravel";

        // Incluir archivo correspondiente según el tipo de reserva
        if ($tipo == "hotel") {
            include('controllers/paypal/correos/hotel.php');
        } elseif ($tipo  == "vuelo") {
            include('controllers/paypal/correos/vuelo.php');
        }

        // Encabezados para el correo en formato HTML
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: carmelo.ponce.2000@gmail.com" . "\r\n" .
                    "Reply-To: code@soft.com" . "\r\n" .
                    "X-Mailer: PHP/" . phpversion();

        // Envío del correo
        if (mail($to, $subject, $message, $headers)) {
            echo "El correo enviado a $to fue exitoso";
        } else {
            echo "El correo no se pudo enviar";
        }
    }
}
?>
