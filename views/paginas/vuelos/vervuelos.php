
   <style>
        .flight {
            border: 1px solid #ccc;
            margin-bottom: 20px;
            padding: 10px;
            overflow: hidden;
            width: 80%; 
            margin-left: auto;
            margin-right: auto;
            position: relative;
            display: flex; /* Use flexbox to align items */
            flex-wrap: wrap; /* Allow wrapping for responsive design */
        }
        .flight img {
            width: 150px; /* Adjust the size as needed */
            height: auto;
            margin-right: 20px; /* Space between image and text */
        }
        .flight-details {
            flex: 1; /* Allow the text to take up remaining space */
            min-width: 200px; /* Ensure a minimum width for the text */
        }
        .price-container {
            text-align: center;
            margin-top: 10px;
            width: 100%;
        }
        .button-container {
            text-align: center;
            margin-top: 10px;
        }
        .button {
            padding: 10px 20px;
            font-size: 16px;
        }
        .price {
            text-align: center;
            font-size: 18px;
        }

        .seeker {
            width: 80%; 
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
            .flight {
                flex-direction: column;
                align-items: center;
            }
            .flight img {
                width: 100%;
                height: auto;
                margin-bottom: 10px;
            }
            .flight-details {
                width: 100%;
                text-align: center;
            }
            .price-container,
            .button-container {
                width: 100%;
                text-align: center;
            }
        }
    </style>
<?php
include('views/modulos/menus/header.php');

$numbersofadults = $_SESSION['numbersadults'];
?>
<div class="seeker">          
    <h4>Busca Tu Vuelo</h4>
    <form method="POST" action="" class="form-fix">
        <div class="row row-10">
            <div class="col-sm-6">
                <label class="form-label-outside">Introduce el nombre de la ciudad de Salida</label>
                <div class="form-wrap form-wrap-inline autocomplete-container">
                    <input class="form-input" type="text" name="city1" id="location-input" placeholder="Salida" onkeyup="fetchSuggestions()">
                    <div id="suggestions-list"></div>
                </div>
            </div>
            <div class="col-sm-6">
                <label class="form-label-outside">Introduce el nombre de la ciudad de destino</label>
                <div class="form-wrap form-wrap-inline autocomplete-container">
                    <input class="form-input" type="text" name="city2" id="location-input" placeholder="Destino" onkeyup="fetchSuggestions()">
                    <div id="suggestions-list"></div>
                </div>
            </div>
            <div class="col-sm-3">
                <label class="form-label-outside">Fecha de Ida</label>
                <div class="form-wrap form-wrap-validation">
                    <input class="form-input" id="dateDeparture" name="departDate" type="text" data-time-picker="date">
                    <label class="form-label" for="dateDeparture">Seleccionar fecha de ida</label>
                </div>
            </div>
            <div class="col-sm-3">
                <label class="form-label-outside">Fecha de Vuelta</label>
                <div class="form-wrap form-wrap-validation">
                    <input class="form-input" id="dateReturn" name="returnDate" type="text" data-time-picker="date">
                    <label class="form-label" for="dateReturn">Seleccionar fecha de vuelta</label>
                </div>
            </div>           
            <div class="col-sm-3">
                <label class="form-label-outside">Adultos</label>
                <div class="form-wrap form-wrap-modern">
                    <input class="form-input input-append" id="adultCount" type="number" min="0" max="300" value="1" name="adults">
                </div>
            </div>
            <div class="col-sm-2">
                <label class="form-label-outside"></label>
                <div class="form-wrap form-wrap-modern">
                    <button class="button button-block button-secondary" type="submit">BUSCAR</button>
                </div>
            </div>
        </div>
        <div class="form-wrap form-button">

        </div>
    </form>    
</div>
<?php 
//echo $_SESSION['listflight'];
// Decodificar el JSON de los resultados
if (isset($_SESSION['listflight'])) {
    $resultados = json_decode($_SESSION['listflight'], true);

    if ($resultados && isset($resultados['data']['flightOffers'])) {
        // Iterar sobre cada vuelo y mostrar su información
        foreach ($resultados['data']['flightOffers'] as $vuelo) {
            $segment = $vuelo['segments'][0] ?? null;
            $flightNumber = $segment['legs'][0]['flightInfo']['flightNumber'] ?? 'N/A';
            $cabinClass = $segment['legs'][0]['cabinClass'] ?? 'N/A';
            $departureCity = $segment['departureAirport']['cityName'] ?? 'N/A';
            $departureCode = $segment['departureAirport']['code'] ?? 'N/A';
            $departureTime = $segment['departureTime'] ?? 'N/A';
            $arrivalCity = $segment['arrivalAirport']['cityName'] ?? 'N/A';
            $arrivalCode = $segment['arrivalAirport']['code'] ?? 'N/A';
            $arrivalTime = $segment['arrivalTime'] ?? 'N/A';
            $carriersData = $segment['legs'][0]['carriersData'][0]['name'] ?? 'NA';
            $logo = $segment['legs'][0]['carriersData'][0]['logo'];

            $price = $vuelo['totalPrice']['amount'] ?? 'N/A';
            $currency = $vuelo['totalPrice']['currency'] ?? 'N/A';
            ?>
            <div class="flight">
                <img src="<?php echo $logo ?>" alt="Logo">
                <div class="flight-details">
                    <h2><?php echo $carriersData; ?> <?php echo $flightNumber; ?> (<?php echo $cabinClass; ?>)</h2>
                    <p><strong>Salida:</strong> <?php echo $departureCity; ?> (<?php echo $departureCode; ?>) - <?php echo $departureTime; ?></p>
                    <p><strong>Llegada:</strong> <?php echo $arrivalCity; ?> (<?php echo $arrivalCode; ?>) - <?php echo $arrivalTime; ?></p>
                    <p><strong>Operado por:</strong> <?php echo $carriersData; ?></p>
                    <div class="price-container">
                        <h3 class="price"><?php echo  $vuelo['priceBreakdown']['total']['units']; ?> €</h3>
                        <div class="button-container">
                            <a href="index.php?ruta=completarreservavuelo&token=<?php echo $vuelo['token']; ?>&adults=<?= $numbersofadults?>" class="button button-block button-secondary">RESERVAR AHORA</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<br><div class="d-flex justify-content-center">
        <div class="custom-alert custom-alert-danger text-center">
            No hay resultados de búsqueda de vuelos disponibles.
        </div>
    </div>';
    }
} else {
        echo '<br><div class="d-flex justify-content-center">
        <div class="custom-alert custom-alert-danger text-center">
            No hay resultados de búsqueda de vuelos disponibles.
        </div>
    </div>';
}
?>

</body>
</html>
