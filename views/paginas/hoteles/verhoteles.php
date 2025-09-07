<style>
    .hotel {
        border: 1px solid #ccc;
        margin-bottom: 20px;
        padding: 10px;
        overflow: hidden;
        width: 80%; 
        margin-left: auto;
        margin-right: auto;
        position: relative;
        display: flex;
        flex-wrap: wrap;
    }
    .hotel img {
        width: 100%;
        max-width: 300px; 
        height: 300px; 
        object-fit: cover; 
        padding-right: 1%;
    }
    .hotel-details {
        flex: 1;
        min-width: 200px; 
    }
    .price-container {
        width: 100%;
        text-align: center;
        margin-top: 10px;
    }
    .button-container {
        text-align: center;
        margin-top: 10px;
    }
    .button {
        padding: 10px 20px;
        font-size: 14px;

    }

    .price {
        text-align: center;
        font-size: 18px;
    }

    .seeker {
        width: 80%; /* Ajustamos el ancho para dejar 1% de espacio en cada lado */
        margin: 25px auto;
        padding: 1%;
        background: white;
        background-color: #F9F9F9;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    .form-input {
        background: white;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 768px) {
        .seeker{
            margin-top:15%;
        }
        .hotel {
            flex-direction: column;
            align-items: center;
        }
        .hotel img {
            margin-bottom: 10px;
        }
        .hotel-details {
            width: 100%;
            text-align: center;
        }
        .price-container,
        .button-container {
            position: static;
            width: 100%;
        }
    }
</style>
<?php

include('views/modulos/menus/header.php');
//$datosreserva = $_SESSION['datosreserva'];

//echo $_SESSION['checkin_date'];

//var_dump($_SESSION['hoteles']);
?>
<div class="seeker">          
    <h4>Busca Tu Hotel</h4>
    <form method="POST" action="" class="form-fix">
        <div class="row row-10">
            <div class="col-sm-6">
                <label class="form-label-outside">Introduce el nombre de la ciudad</label>
                <div class="form-wrap form-wrap-inline">
                    <input class="form-input" type="text" name="destino" placeholder="Ej: Madrid">
                </div>
            </div>
            <div class="col-sm-3">
                <label class="form-label-outside">Fecha de Ida</label>
                <div class="form-wrap form-wrap-validation">
                    <input class="form-input" id="dateDeparture" name="arrival_date" type="date" value="">
                    
                </div>
            </div>
            <div class="col-sm-3">
                <label class="form-label-outside">Fecha de Vuelta</label>
                <div class="form-wrap form-wrap-validation">
                    <input class="form-input" id="dateReturn" name="departure_date" type="date" value="">  
                </div>
            </div>
            <div class="col-sm-3">
                <label class="form-label-outside">Adultos</label>
                <div class="form-wrap form-wrap-modern">
                    <input class="form-input input-append" id="adultCount" type="number" min="0" max="300" value="1" name="adults">
                </div>
            </div>
            <div class="col-sm-3">
                <label class="form-label-outside">Habitaciones</label>
                <div class="form-wrap form-wrap-modern">
                    <input class="form-input input-append" id="roomCount" type="number" min="0" max="300" value="1" name="room_qty">
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label-outside"></label>
                <div class="form-wrap form-wrap-modern">
                    <button class="button button-block button-secondary" type="submit">BUSCAR</button>
                </div>
            </div>
        </div>
        <div class="form-wrap form-button">

        </div>
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $ap = new ApiController();
            $api = $ap->ctrApiCoordenadas();
        }
        ?> 
    </form>    
</div>

<?php 
// Decodificar el JSON de los resultados
if (isset($_SESSION['hoteles'])) {
    $resultados = json_decode($_SESSION['hoteles'], true);

    // Iterar sobre cada hotel y mostrar su información
    foreach ($resultados['results'] as $hotel) {
        ?>
            <div class="hotel">
                <img src="<?php echo $hotel['photoMainUrl']; ?>" alt="<?php echo $hotel['name']; ?>">
                <div class="hotel-details">
                    <h2><?php echo $hotel['name']; ?> (<?php echo $hotel['reviewScore']; ?>)</h2>
                    <p><strong>Ciudad:</strong> <?php echo $hotel['wishlistName']; ?></p>
                    <p><strong>Descripción:</strong> <?php echo implode(', ', $hotel['proposedAccommodation']); ?></p>
                    <p><strong>Check-in:</strong> <?php echo $hotel['checkin']['fromTime']; ?> - <?php echo $hotel['checkin']['untilTime']; ?><strong> Check-out:</strong> <?php echo $hotel['checkout']['fromTime']; ?> - <?php echo $hotel['checkout']['untilTime']; ?></p>
                    <div class="price-container">
                        <h3 class="price"><?php echo $hotel['priceDetails']['gross']; ?> <?php echo $hotel['currency']; ?></h3>
                        <div class="button-container">
                            <a href="index.php?ruta=detalles&id=<?php echo $hotel['id']; ?>" class="button button-block button-secondary">VER DETALLES</a>

                        </div>
                    </div>
                </div>
            </div>
        <?php
    }
} else {
    echo "No hay resultados de búsqueda de hoteles disponibles.";
}
?>
