<!-- <?php
$user = new UsuarioController();
$userinfo = $user->ctrSacardatosUsuario();
?> -->

<?php 
include('views/modulos/menus/menu2perfil.php');
$numberOfAdults = $_GET['adults'];
//echo $numberOfAdults;
if(isset($_SESSION['listflight'])){ 
    $resultados = json_decode($_SESSION['listflight'], true);  
    //echo $_SESSION['listflight'];
?>

<H1 class="titulo">DATOS DE LA RESERVA</H1>
<div class="user-info-container">
    <div class="reserva-info">
        <?php 
        if ($resultados && isset($resultados['data']['flightOffers'])) {
            foreach ($resultados['data']['flightOffers'] as $vuelo) {
                $segment = $vuelo['segments'][0] ?? null;
                $flightNumber = $segment['legs'][0]['flightInfo']['flightNumber'] ?? 'N/A';
                $cabinClass = $segment['legs'][0]['cabinClass'] ?? 'N/A';
                $departureCity = $segment['departureAirport']['cityName'] ?? 'N/A';
                $departureCode = $segment['departureAirport']['code'] ?? 'N/A';
                $departureTime = $segment['departureTime'] ?? 'N/A';
                $departureTime2 = str_replace('T', ' ', $departureTime);
                list($departureTime2date, $departureTime2time) = explode(' ', $departureTime2);
                $arrivalCity = $segment['arrivalAirport']['cityName'] ?? 'N/A';
                $arrivalCode = $segment['arrivalAirport']['code'] ?? 'N/A';
                $arrivalTime = $segment['arrivalTime'] ?? 'N/A';
                $arrivalTime2 = str_replace('T', ' ', $arrivalTime);
                list($arrivalTime2date, $arrivalTime2time) = explode(' ', $arrivalTime2);
                $carriersData = $segment['legs'][0]['carriersData'][0]['name'] ?? 'NA';
                $logo = $segment['legs'][0]['carriersData'][0]['logo'];
                $price = $vuelo['priceBreakdown']['total']['units'];

                if ($vuelo['token'] == $_GET['token']) { 
        ?>
        <div class="hotel">
            <img src="<?php echo $logo ?>" alt="Logo">
            <div class="hotel-details">
                <h2><?php echo $carriersData; ?> <?php echo $flightNumber; ?> (<?php echo $cabinClass; ?>)</h2>
                <p><strong>Salida:</strong> <?php echo $departureCity; ?> (<?php echo $departureCode; ?>) - <?php echo DateTime::createFromFormat('Y-m-d', $departureTime2date)->format('d/m/Y')." - ".$departureTime2time; ?></p>
                <p><strong>Llegada:</strong> <?php echo $arrivalCity; ?> (<?php echo $arrivalCode; ?>) - <?php echo DateTime::createFromFormat('Y-m-d', $arrivalTime2date)->format('d/m/Y')." - ".$arrivalTime2time; ?></p>
                <p><strong>Operado por:</strong> <?php echo $carriersData; ?></p>
                <div class="price-container"></div>
            </div>
        </div>
        <?php
                }}
            } 
        ?>
    </div>
</div>
<?php } ?>


<form action="" method="POST">
<div class="user-info-container">
    <?php if(isset($_SESSION['usuario'])){ ?>
    <h2>Datos del Usuario</h2>
    <div class="user-info">
        <div class="user-info-item">
            <span class="label">Nombre:</span>
            <span class="value"><?= $userinfo[0]['nombre'] ?></span>
        </div>
        <div class="user-info-item">
            <span class="label">Teléfono:</span>
            <span class="value"><?= $userinfo[0]['telefono'] ?></span>
        </div>
        <div class="user-info-item">
            <span class="label">País:</span>
            <span class="value"><?= $userinfo[0]['pais'] ?></span>
        </div>
        <div class="user-info-item">
            <span class="label">Email:</span>
            <span class="value"><?= $userinfo[0]['email'] ?></span>
        </div>
        <div class="user-info-item">
            <span class="label">Fecha de Nacimiento:</span>
            <span class="value"><?=  DateTime::createFromFormat('Y-m-d', $userinfo[0]['fecha_nacimiento'])->format('d/m/Y') ?></span>
        </div>
        <div class="user-info-item">
            <span class="label">DNI:</span>
            <span class="value"><?= $userinfo[0]['dni'] ?></span>
        </div>
    </div>
    <?php } else { ?>
    <center>
        <div>
            <a href="index"><img src="images/logos/logo-largo.png" alt="" style="width:50%; margin-top:10%;"></a>
        </div>

            <div class="row">
                <div class="col-sm-12">
                    <div class="row row-20 row-fix">
                        <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">Nombre Completo</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="text" class="form-input" name="nombrecliente" placeholder="Introduce tu nombre" required>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">DNI</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="text" class="form-input" name="dni" placeholder="Documento de identidad" required>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">Teléfono</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="tel" class="form-input" name="telefono" placeholder="Introduce tu teléfono" required>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">Email</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="email" class="form-input" name="email" placeholder="Introduce tu email" required>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">País</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="text" class="form-input" name="pais" placeholder="Introduce tu país" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </center>
    <?php } ?>
</div>

    <input type="hidden" id="numberflight" name="numberflight" value="<?= $flightNumber?>">
    <input type="hidden" id="operator" name="operator" value="<?= $carriersData ?>">
    <input type="hidden" id="token" name="token" value="<?= $_GET['token']; ?>">
    <input type="hidden" id="departurecity" name="departurecity" value="<?= $departureCity?>">
    <input type="hidden" id="destinationcity" name="destinationcity" value="<?= $arrivalCity?>">
    <input type="hidden" id="departuredate" name="departuredate" value="<?= $departureTime2date?>">
    <input type="hidden" id="departuretime" name="departuretime" value="<?= $departureTime2time?>">
    <input type="hidden" id="arrivaldate" name="arrivaldate" value="<?= $arrivalTime2date?>">
    <input type="hidden" id="arrivaltime" name="arrivaltime" value="<?= $arrivalTime2time?>">
    <!-- <input type="hidden" id="departuretime" name="departuretime" value="<?= $departureTime?>">
    <input type="hidden" id="arrivaltime" name="arrivaltime" value="<?= $arrivalTime?>"> -->
    <input type="hidden" id="precio" name="precio" value="<?= $price ?>">
    <input type="hidden" id="tipo" name="tipo" value="vuelo">
    <?php if(isset($_SESSION['usuario'])) { ?>
        <input type="hidden" id="nombrecliente" name="nombrecliente" value="<?= $userinfo[0]['nombre'] ?>">
        <input type="hidden" id="telefono" name="telefono" value="<?= $userinfo[0]['telefono'] ?>">
        <input type="hidden" id="pais" name="pais" value="<?= $userinfo[0]['pais'] ?>">
        <input type="hidden" id="email" name="email" value="<?= $userinfo[0]['email'] ?>">
        <input type="hidden" id="dni" name="dni" value="<?= $userinfo[0]['dni'] ?>">
        
    <?php } ?>
    <div class="text-center">
        <button id="" class="btn btn-primary btn-flight"><?= $price." €" ?> COMPLETAR LA RESERVA</button>
    </div>
    <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $ingreso = new PaypalController();
            $ingresoReserva = $ingreso->ctrPayPal();
        }
    ?>

</form>



<!-- <script>
document.addEventListener('DOMContentLoaded', () => {
    const numberOfPassengers = <?php echo $numberOfAdults ?>;
    const container = document.getElementById('passengerCardsContainer');

    // Almacenar datos de los pasajeros
    const passengerData = {};

    for (let i = 1; i <= numberOfPassengers; i++) {
        const card = document.createElement('div');
        card.className = 'card';
        card.innerText = `Adulto ${i}`;
        card.dataset.index = i;
        card.addEventListener('click', () => {
            openModal(i);
        });
        container.appendChild(card);
    }

    const openModal = (index) => {
        const modalTitle = document.getElementById('modalTitle');
        modalTitle.innerText = `Adulto ${index}`;

        // Restablecer campos del formulario
        document.getElementById('modalForm').reset();

        // Si existen datos para este pasajero, rellenarlos
        const passenger = passengerData[index];
        if (passenger) {
            document.getElementById('nombre').value = passenger.nombre;
            document.getElementById('apellidos').value = passenger.apellidos;
            document.getElementById('telefono').value = passenger.telefono;
            document.getElementById('genero').value = passenger.genero;
            document.getElementById('fechaNacimiento').value = passenger.fechaNacimiento;
        }

        // Mostrar el modal
        const modal = new bootstrap.Modal(document.getElementById('modalTemplate'));
        modal.show();

        document.getElementById('modalForm').onsubmit = (e) => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const passengerInfo = Object.fromEntries(formData);
            passengerData[index] = passengerInfo;
            console.log(`Datos del Adulto ${index}:`, passengerInfo);
            modal.hide();
        };
    };

    document.getElementById('completarReservaBtn').addEventListener('click', () => {
        // Agregar los datos de los pasajeros al formulario principal como campos ocultos
        for (const index in passengerData) {
            if (passengerData.hasOwnProperty(index)) {
                const passenger = passengerData[index];
                Object.keys(passenger).forEach(key => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = `passengers[${index}][${key}]`;
                    input.value = passenger[key];
                    document.getElementById('mainForm').appendChild(input);
                });
            }
        }
    });
});
</script> -->
