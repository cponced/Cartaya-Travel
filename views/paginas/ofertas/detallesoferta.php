

<?php

        
?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
<style>

</style>

<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

<?php
//echo $_SESSION['review_hotel'];
include('views/modulos/menus/header.php');

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id'])) {
    $id = $_GET['id'];
    $datos = new OfertsController();
    $mostrarDatos = $datos->ctrShowOffers($id);
    
    // Imprimir para depuración
  // var_dump($mostrarDatos);
}
?>

<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">
    <div class="container-details">
        <div class="image-gallery">
            <div class="main-image">
                <img id="main-img" src="images/ofertas_viajes/<?= $mostrarDatos[0]['imagen'];?>" alt="Imagen principal del hotel">
            </div>

            <div class="thumbnail-images">
                <img src="" alt="">
            </div>
        </div>
        <div class="product-details">
            <h1 id="hotel-title"><?= $mostrarDatos[0]['titulo'];?></h1>
            <p id="hotel-description"><?= $mostrarDatos[0]['descripcion'];?></p>
            <div class="date-hotel">
                <table border="0" class="table-data">
                    <!-- Encabezado de la tabla -->
                    <thead>
                        <tr>
                            <th><i class="fa fa-calendar-o" aria-hidden="true"></i>NUMERO DE PERSONAS</th>
                            <th><i class="fa fa-calendar-o" aria-hidden="true"></i>FECHA SALIDA</th>
                            <th><i class="fa fa-calendar-o" aria-hidden="true"></i>FECHA LLEGADA</th>
                        </tr>
                    </thead>
                    <!-- Cuerpo de la tabla -->
                    <tbody>
                        <tr>
                            <td><?= $mostrarDatos[0]['num_personas'];?></td>
                            <td><?= DateTime::createFromFormat('Y-m-d', $mostrarDatos[0]['fecha_inicio'])->format('d/m/Y'); ?></td>
                            <td><?= DateTime::createFromFormat('Y-m-d', $mostrarDatos[0]['fecha_fin'])->format('d/m/Y'); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
                <h3 class="price"><?= $mostrarDatos[0]['precio']. " €";?></h3>
                <a href="index.php?ruta=completarreservaoferta&id=<?= $id ?>" class="button button-block button-secondary">RESERVAR AHORA</a>
        </div>
    </div>



