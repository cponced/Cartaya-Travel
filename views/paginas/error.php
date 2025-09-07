<?php
// Verificamos si el mensaje de error está presente en $_GET
if(isset($_GET['mensajeError'])) {
    // Asignamos el mensaje de error a una variable
    $mensajeError = $_GET['mensajeError'];
} else {
    // Si no se proporciona un mensaje de error, mostramos un mensaje predeterminado
    $mensajeError = "No se proporcionó un mensaje de error.";
}
?>

<style>
    body, html {
        height: 100%;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Bebas Neue', sans-serif;
    }

    .container {
        text-align: center;
    }

    .logo {
        width: 50%;
    }

    .error-message {
        color: red; 
        font-size: 18px; 
    }

    .error-label {
        color: black;
        font-weight: bold; 
    }
</style>

<div class="container">
    <!-- Agregamos un enlace a la página principal con el logo -->
    <a href="../../index"><img class="logo" src="../../images/logos/logo-largo.png" alt=""></a>
    <!-- Mostramos el mensaje de error con los estilos correspondientes -->
    <p class="error-message"><span class="error-label">ERROR:</span> <?= $mensajeError ?></p>
</div>
