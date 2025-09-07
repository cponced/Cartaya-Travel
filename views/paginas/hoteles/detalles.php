

<?php
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id = $_GET['id'];
        $datos= new ApiController();
        $hotelsdetails=$datos->hoteldetails($id);
        $photohotels=$datos->FotoHotelId($id);
        $review_hotel=$datos->reviewhotel($id);
        $localitation = $datos-> localitation_hotel($id);
        
?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
<style>
    .tabs{
        width:100%;
    }
      
</style>

<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

<?php
//echo $_SESSION['review_hotel'];
include('views/modulos/menus/header.php');
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $id = $_GET['id'];
        $datos= new ApiController();
        $hotelsdetails=$datos->hoteldetails($id);

        //echo $_SESSION['hoteldetails'];
        //echo $_SESSION['hoteles'];
                
?>

<link rel="stylesheet" href="styles.css">
<link rel="stylesheet" href="path/to/font-awesome/css/font-awesome.min.css">

<?php //ar_dump($_SESSION['hoteldetails']);?>
<?php
if (isset($_SESSION['hoteldetails'])) {
    $datos_hotel = json_decode($_SESSION['hoteldetails'], true);
    $fotos = json_decode($_SESSION['phohohotels'], true);
    $review = json_decode($_SESSION['review_hotel'], true);
    $local = json_decode($_SESSION['localitation'], true);
?>
    <div class="container-details">
        <div class="image-gallery">
            <div class="main-image">
                <img id="main-img" src="images/hotelesdetalles/1.png" alt="Imagen principal del hotel">
            </div>

            <div class="thumbnail-images">
                <?php 
                $contador=0;
                foreach ($fotos as $foto) { 
                    $contador++;
                    if ($contador <= 5) { ?>
                        <img src="<?= $foto['url_1440'] ?>" alt="Imagen 1" onclick="changeImage('<?= $foto['url_1440'] ?>')">
                    <?php } else {
                        break;
                    } ?>
                <?php } ?>
                <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-xl">
                  +
                </button>
            </div>
        </div>
        <div class="product-details">
            <h1 id="hotel-title"><?= $datos_hotel['hotel_name']; ?></h1>
            <p id="hotel-description"><?php $mostrarDatos = $datos->DetallesHotel($id); ?></p>
            <?php 
            //echo $_SESSION['hoteles'];
            if (isset($_SESSION['hoteles'])) {
                $resultados = json_decode($_SESSION['hoteles'], true);
                foreach ($resultados['results'] as $hotel) {
                    if ($hotel['id'] == $id) { 
                        $_SESSION['id_hotel']= $hotel['id'];
                        ?>
                                    <div class="date-hotel">
                <table border="0" class="table-data">
                    <!-- Encabezado de la tabla -->
                    <thead>
                        <tr>
                            <th><i class="fa fa-calendar-o" aria-hidden="true"></i>CheckIn</th>
                            <th><i class="fa fa-calendar-o" aria-hidden="true"></i>CheckOut</th>
                            <th><i class="fa fa-info-circle" aria-hidden="true"></i>Descripcion</th>
                        </tr>
                    </thead>
                    <!-- Cuerpo de la tabla -->
                    <tbody>
                        <tr>
                            <td><?= DateTime::createFromFormat('Y-m-d', $hotel['checkinDate'])->format('d/m/Y'); ?> - <?php echo $hotel['checkin']['fromTime']; ?> - <?php echo $hotel['checkin']['untilTime']; ?></td>
                            <td><?= DateTime::createFromFormat('Y-m-d', $hotel['checkoutDate'])->format('d/m/Y'); ?> - <?php echo $hotel['checkout']['fromTime']; ?> - <?php echo $hotel['checkout']['untilTime']; ?></td>
                            <td><?php echo implode(', ', $hotel['proposedAccommodation']); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
                        <h3 class="price"><?php echo $hotel['priceDetails']['gross']; ?> <?php echo $hotel['currency']; ?></h3>
            <?php   }
                }
            } ?>
            <a href="index.php?ruta=iniciarsesionreserva&id=<?= $id ?>&tipo=hotel" class="button button-block button-secondary">RESERVAR</a>
        </div>
    </div>
    <div class="tabs">
        <button class="tab-button" onclick="openTab(event, 'more-info')">Localizacion</button>
        <button class="tab-button" onclick="openTab(event, 'more-services')">Más Servicios y Otros</button>
        <button class="tab-button" onclick="openTab(event, 'comments')">Comentarios</button>
    </div>
    <div id="more-info" class="tab-content">
    <?php
        if (isset($local['landmarks']) && !empty($local['landmarks'])) {
            $latitud = $local['landmarks'][0]['latitude'];
            $longitud = $local['landmarks'][0]['longitude']; ?>
    <div class="map-container">
            <a href="https://www.google.com/maps/search/?api=1&query=<?= $latitud?>,<?= $longitud?>&zoom=20">
                <img src="<?= $local['map_preview_url'] ?>" alt="Ubicación del hotel">
            </a>
            </div> 
        <?php } else {
            $latitud = null;
            $longitud = null;
            // Puedes mostrar un mensaje de error o hacer alguna acción alternativa
            echo '<br><div class="d-flex justify-content-center">W
            <div class="custom-alert custom-alert-danger text-center">
                Actualmente no contamos con la ubicacion GPS del lugar.
                </div>
             </div>';
        }
    ?>

        <!-- <?= $_SESSION['localitation']; ?> -->
   </div>
    <div id="more-services" class="tab-content">
        <div class="service-grid">
            <?php foreach ($datos_hotel['property_highlight_strip'] as $servicio) { ?>
                <div class="service-item">
                    <i class="fa-solid fa-<?= $servicio['icon_list'][0]['icon'] ?>"></i>
                    <span class="nameservice"><?= $servicio['name'] ?></span>
                </div>
            <?php } ?>
        </div>
        <hr>
        <div class="service-grid">
            <?php foreach ($datos_hotel['facilities_block']['facilities'] as $facilidades) { ?>
                <div class="service-item">
                    <i class="fa-solid fa-<?= $facilidades['icon'] ?>"></i>
                    <span class="nameservice"><?= $facilidades['name'] ?></span>
                </div>
            <?php } ?>
        </div>
    </div>
    <div id="comments" class="tab-content">
    <section class="section section-lg text-center  novi-background bg-cover">
        <div class="container container-bigger">
            <h3>Opiniones</h3>
            <div class="owl-carousel owl-layout-1" data-items="1" data-dots="true" data-nav="true" data-stage-padding="0" data-loop="true" data-margin="30" data-mouse-drag="false" data-autoplay="true">
                <?php foreach ($review['result'] as $rew) { ?>
                    <article class="quote-boxed">
                        <div class="quote-boxed-main">
                            <div class="quote-boxed-text">
                                <p><strong>Pros:</strong> <?= $rew['pros']; ?></p>

                            </div>
                            <div class="quote-boxed-meta">
                                <p class="quote-boxed-cite"><?= $rew['author']['name']; ?></p>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        </div>
    </section>
        </div>

    <!-- Modal GALLERY -->
    <div class="modal fade" id="modal-xl" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $datos_hotel['hotel_name']; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="gallery-container">
                        <?php
                        foreach ($fotos as $foto) { 
                            echo '
                            <div class="gallery-item">
                                <a href="' . $foto['url_1440'] . '" data-lightbox="hotel-gallery">
                                    <img src="' . $foto['url_1440'] . '">
                                </a>
                            </div>
                            ';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tabbuttons;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tabbuttons = document.getElementsByClassName("tab-button");
            for (i = 0; i < tabbuttons.length; i++) {
                tabbuttons[i].className = tabbuttons[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }
    </script>

    <script>
        function changeImage(imageUrl) {
            document.getElementById('main-img').src = imageUrl;
        }

        // Inicializar la imagen principal con la primera imagen de la galería
        $(document).ready(function(){
            var firstImage = $('.gallery-item img').first().attr('src');
            $('#main-img').attr('src', firstImage);
        });

        lightbox.option({
          'resizeDuration': 200,
          'wrapAround': true
        });
    </script>
    <script src="scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<?php }
    }
?>
<?php }
?>



