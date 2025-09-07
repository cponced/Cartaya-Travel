<style>
    .tabsmisreservas {
        display: flex;
        justify-content: center; 
        margin-bottom: 1rem; 
    }

    .tab-button {
        background-color: #007bff; 
        color: #fff; 
        border: none; 
        padding: 10px 20px; 
        cursor: pointer; 
        border-radius: 5px; 
        margin: 0 10px; 
    }

    .tab-button.active {
        background-color: #0056b3; 
    }

    .tab-content {
        display: none; 
    }

    .tab-content.active {
        display: block; 
    }
        .table-container {
            width: 100%;
            display: flex;
            justify-content: center;
            overflow-x: auto;
            padding-bottom: 15%;
        }
        

        .table {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            background-color: transparent;
        }

        .table th, .table td {
            padding: 0.75rem;
            vertical-align: top;
            border-top: 1px solid #dee2e6;
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #dee2e6;
        }

        .table tbody + tbody {
            border-top: 2px solid #dee2e6;
        }

        .table-hover tbody tr:hover {
            color: #212529;
            background-color: rgba(0, 0, 0, 0.075);
        }
        #vuelos{
            margin-top: 1%;
        }
        /* Responsive table */
        @media (max-width: 768px) {
            .table-responsive {
                display: block;
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                -ms-overflow-style: -ms-autohiding-scrollbar;
            }

            .table-responsive > .table {
                margin-bottom: 0;
            }

            .table-responsive > .table > thead,
            .table-responsive > .table > tbody,
            .table-responsive > .table > tfoot,
            .table-responsive > .table > thead > tr,
            .table-responsive > .table > tbody > tr,
            .table-responsive > .table > tfoot > tr,
            .table-responsive > .table > thead > tr > th,
            .table-responsive > .table > tbody > tr > th,
            .table-responsive > .table > tfoot > tr > th,
            .table-responsive > .table > thead > tr > td,
            .table-responsive > .table > tbody > tr > td,
            .table-responsive > .table > tfoot > tr > td {
                white-space: nowrap;
            }
        }

        /* Estilos para pantallas pequeñas */
        @media (max-width: 576px) {
            .table thead {
                display: none;
            }

            .table tr {
                display: block;
                margin-bottom: 0.625rem;
            }

            .table td {
                display: block;
                text-align: right;
                font-size: 0.8rem;
                border-bottom: 1px solid #dee2e6;
                position: relative;
                padding-left: 50%;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 50%;
                padding-left: 0.75rem;
                font-weight: bold;
                text-align: left;
            }
        }
        .title-container {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-bottom: 1rem; 
        }

        .reservations-title {
            font-size: 2rem; 
            text-align: center;
            color: #333; /
        }

        @media (max-width: 768px) {
            .reservations-title {
                font-size: 1.5rem; 
                margin-top: 1rem; 
            }
        }

        @media (max-width: 576px) {
            .reservations-title {
                font-size: 1.25rem; 
                margin-top: 1.5rem; 
            }
        }
    </style>

<?php
include('views/modulos/menus/header.php');

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['ruta']) && $_GET['ruta'] == 'vermisreservas' && isset($_GET['cod_reserva'])) {
      $idreserva = $_GET['cod_reserva'];
      $datos = new bookHotelController();
      $datos->ctrEliminarDatosReserva($idreserva);
   }

$ShowHotel= new bookHotelController();
$ShowHotelReservation=$ShowHotel->ctrShowHotelReservation();
?>

<div class="title-container">
        <h1 class="reservations-title">Mis Reservas</h1>
    </div>

<div class="tabsmisreservas">
        <button class="tab-button" onclick="openTab(event, 'hotel')">HOTEL</button>
        <button class="tab-button" onclick="openTab(event, 'vuelos')">VUELOS</button>
</div>

<div id="hotel" class="tab-content">
    <?php
        $ShowHotel= new bookHotelController();
        $ShowHotelReservation=$ShowHotel->ctrShowHotelReservation();
        $shownReservations = []; 

        function calcularTiempoRestante($horareserva) {
            $horaReserva = new DateTime($horareserva);
            $fechaActual = new DateTime();
            $diferencia = $fechaActual->diff($horaReserva);
            $horasRestantes = 24 - $diferencia->h - ($diferencia->i > 0 || $diferencia->s > 0 ? 1 : 0);
            $minutosRestantes = $diferencia->i > 0 ? 60 - $diferencia->i : 0;
            $segundosRestantes = $diferencia->s > 0 ? 60 - $diferencia->s : 0;
            $tiempoRestante = $horasRestantes * 3600 + $minutosRestantes * 60 + $segundosRestantes;
            
            return $tiempoRestante;
        }
    ?>

    <div class="table-container">
        <?php if (empty($ShowHotelReservation)) { ?>
            <p>NO TIENES RESERVAS DISPONIBLES</p>
        <?php } else { ?>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID RESERVA</th>
                        <th>NOMBRE HOTEL</th>
                        <th>CHECK IN</th>
                        <th>CHECK OUT</th>
                        <th>PRECIO</th>
                        <th>FECHA RESERVA</th>
                        <th>CANCELACION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ShowHotelReservation as $datos) {
                        if (in_array($datos['id'], $shownReservations)) {
                            continue; // Omitir entradas duplicadas
                        }
                        $shownReservations[] = $datos['id']; // Agregar el ID al arreglo de rastreo

                        $tiempoRestante = calcularTiempoRestante($datos['hora_reserva']);
                        $horasRestantes = intdiv($tiempoRestante, 3600);
                        $minutosRestantes = intdiv($tiempoRestante % 3600, 60);
                        $segundosRestantes = $tiempoRestante % 60;
                    ?>
                    <tr>
                        <td data-label="ID RESERVA"><?php echo $datos['tipo']."00000".$datos['id']; ?></td>
                        <td data-label="NOMBRE HOTEL"><?= $datos['nombre']; ?></td>
                        <td data-label="CHECK IN"><?= DateTime::createFromFormat('Y-m-d', $datos['fecha_inicio'])->format('d/m/Y')." ".$datos['check_in']; ?></td>
                        <td data-label="CHECK OUT"><?= DateTime::createFromFormat('Y-m-d', $datos['fecha_fin'])->format('d/m/Y')." ".$datos['check_out']; ?></td>
                        <td data-label="PRECIO"><?= $datos['precio']." €"; ?></td>
                        <td data-label="FECHA RESERVA"><?= $datos['hora_reserva']; ?></td>
                        <td data-label="CANCELACION">
                            <?php 
                            if($datos['cancelacion'] == 0){
                                if ($tiempoRestante > 0) { 
                            ?>
                            <div>
                                <span>Tiempo restante: <?= sprintf('%02d:%02d:%02d', $horasRestantes, $minutosRestantes, $segundosRestantes); ?></span>
                                <button class="btn btn-danger btnEliminarReserva" cod_reserva="<?= $datos['id'] ?>">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                            <?php } else { ?>
                            No es posible cancelar
                            <?php } ?>
                        </td>
                    </tr>
                    <?php }else{ echo "<td>No es posible cancelar</td>"; }
                    } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</div>
</div>

<div id="vuelos" class="tab-content">
    <?php
        $ShowFlight = new bookFlightsController();
        $ShowFlightReservation = $ShowFlight->ctrShowFlightReservation();

        //var_dump($ShowFlightReservation);
    ?>

    <?php
    $shownFlightReservations = []; // Arreglo para rastrear reservas mostradas

    function calcularTiempoRestanteVuelo($fechareserva) {
        $horaReserva = new DateTime($fechareserva);
        $fechaActual = new DateTime();
        $diferencia = $fechaActual->diff($horaReserva);
        $horasRestantes = 24 - $diferencia->h - ($diferencia->i > 0 || $diferencia->s > 0 ? 1 : 0);
        $minutosRestantes = $diferencia->i > 0 ? 60 - $diferencia->i : 0;
        $segundosRestantes = $diferencia->s > 0 ? 60 - $diferencia->s : 0;
        $tiempoRestante = $horasRestantes * 3600 + $minutosRestantes * 60 + $segundosRestantes;

        return $tiempoRestante;
    }
    ?>

    <div class="table-container">
        <?php if (empty($ShowFlightReservation)) { ?>
            <p>NO TIENES RESERVAS DISPONIBLES</p>
        <?php } else { ?>
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID RESERVA</th>
                        <th>NUMERO DE VUELO</th>
                        <th>OPERADOR</th>
                        <th>CIUDAD SALIDA</th>
                        <th>CIUDAD DESTINO</th>
                        <th>HORA SALIDA</th>
                        <th>HORA LLEGADA</th>
                        <th>FECHA RESERVA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ShowFlightReservation as $datos) {
                        if (in_array($datos['id'], $shownFlightReservations)) {
                            continue; // Omitir entradas duplicadas
                        }
                        $shownFlightReservations[] = $datos['id']; // Agregar el ID al arreglo de rastreo

                        $tiempoRestante = calcularTiempoRestanteVuelo($datos['hora_reserva']);
                        $horasRestantes = intdiv($tiempoRestante, 3600);
                        $minutosRestantes = intdiv($tiempoRestante % 3600, 60);
                        $segundosRestantes = $tiempoRestante % 60;
                    ?>
                    <tr>
                        <td data-label="ID RESERVA"><?php echo $datos['tipo'] . "00000" . $datos['id']; ?></td>
                        <td data-label="NUMERO DE VUELO"><?= $datos['numerovuelo']; ?></td>
                        <td data-label="OPERADOR"><?= $datos['operador']; ?></td>
                        <td data-label="CIUDAD SALIDA"><?= $datos['ciudad_salida']; ?></td>
                        <td data-label="CIUDAD DESTINO"><?= $datos['ciudad_destino']; ?></td>
                        <td data-label="HORA SALIDA"><?= $datos['check_in']; ?></td>
                        <td data-label="HORA LLEGADA"><?= $datos['check_out']; ?></td>
                        <td data-label="FECHA RESERVA"><?= $datos['hora_reserva']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    </div>
</div>


    </div>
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
    