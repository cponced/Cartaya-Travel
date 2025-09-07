<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pago</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .container {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .content {
            text-align: center;
        }
        .logo {
            margin-bottom: 20px;
        }
        .label-reservation {
            color: #FF5722;
            font-size: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content">
            <a href="http://localhost/site/index.php">
                <img src="../../images/logos/logo-largo.png" alt="Logo" class="logo">
            </a>
            
            <h3 class="label-reservation">
                <?php
                require 'config.php';

                use PayPal\Api\Payment;
                use PayPal\Api\PaymentExecution;

                if (isset($_GET['paymentId']) && isset($_GET['PayerID'])) {
                    $paymentId = $_GET['paymentId'];
                    $payerId = $_GET['PayerID'];

                    $payment = Payment::get($paymentId, $apiContext);

                    $execution = new PaymentExecution();
                    $execution->setPayerId($payerId);

                    try {
                        $result = $payment->execute($execution, $apiContext);
                        //echo "Pago completado, se le enviara un correo con todos los datos de la reserva, Gracias";
                    } catch (Exception $ex) {
                        // Manejo de errores
                        echo "Error en el pago.";
                        exit(1);
                    }
                } else {
                    echo "Pago cancelado o no autorizado.";
                }
                ?>
            </h3>
        </div>
    </div>
    <script>
        setTimeout(function() {
            window.location.href = 'http://localhost/site/index.php';
        }, 5000); // Redirigir a la página principal después de 5 segundos
    </script>
</body>
</html>
