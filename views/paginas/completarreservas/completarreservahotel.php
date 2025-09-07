
<style>
    
</style>

<?php 
if(isset($_SESSION['usuario'])){
    $user = new UsuarioController();
    $userinfo = $user->ctrSacardatosUsuario();
}
?>

<?php 
include('views/modulos/menus/menu2perfil.php');
$fotos = json_decode($_SESSION['phohohotels'], true);
$resultados = json_decode($_SESSION['hoteles'], true); 
?>
<h1 class="titulo">DATOS DE LA RESERVA</h1>

<div class="user-info-container">
    <div class="reserva-info">
        <?php 
        foreach ($resultados['results'] as $hotel) {
            if ($hotel['id'] == $_SESSION['id_hotel']) { 
                $hotelimage = $hotel['photoMainUrl'];
                $hotelname = $hotel['name'];
                $hotelid = $hotel['id'];
                $hotelcity = $hotel['wishlistName'];
                $hoteldescription= implode(', ', $hotel['proposedAccommodation']);
                $checkinFrom = $hotel['checkin']['fromTime'];
                $checkoutFrom = $hotel['checkout']['fromTime'];
                $checkinUntil = $hotel['checkin']['untilTime'];
                $checkoutDate = $hotel['checkoutDate'];
                $checkinDate = $hotel['checkinDate'];
                $checkoutUntil = $hotel['checkout']['untilTime'];
                $precio = $hotel['priceBreakdown']['grossPrice']['value'];
                $cancelacion = !empty($hotel['additionalLabels']) ? 1 : 0;
        ?>
        <div class="hotel">
            <img src="<?php echo $hotelimage; ?>" alt="<?php echo $hotelname; ?>" class="hotel-image">
            <div class="hotel-details">
                <h2><?php echo $hotelname; ?> (<?php echo $hotel['reviewScore']; ?>)</h2>
                <p><strong>Ciudad:</strong> <?php echo $hotelcity; ?></p>
                <p><strong>Descripción:</strong> <?php echo $hoteldescription; ?></p>
                <p><strong>Check-in:</strong> <?php echo DateTime::createFromFormat('Y-m-d', $checkinDate)->format('d/m/Y') . " - " . $checkinFrom; ?> - <?php echo $checkinUntil; ?> <strong>Check-out:</strong> <?php echo DateTime::createFromFormat('Y-m-d', $checkoutDate)->format('d/m/Y') . " - " . $checkoutFrom; ?> - <?php echo $checkoutUntil; ?></p>
                <p><strong>Precio:</strong> <?php echo $precio; ?> <?php echo $hotel['currency']; ?></p> 
            </div>
        </div>
        <?php
            }
        } 
        ?>
    </div>
</div>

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
            <span class="value"><?= $userinfo[0]['fecha_nacimiento'] ?></span>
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
        <form method="POST" action="" class="form-fix" style="width:60%;" enctype="multipart/form-data">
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
                            <label class="form-label-outside" style="font-size: 18px;">Fecha de nacimiento</label>
                            <div class="form-wrap form-wrap-inline">
                                <input class="form-input" id="dateDeparture" name="fecha_nacimiento" type="date">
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

<form method="POST" action="" class="form-fix" style="width:60%;" enctype="multipart/form-data">
    <?php 
    foreach ($resultados['results'] as $hotel) {
        if ($hotel['id'] == $_SESSION['id_hotel']) { 
    ?>
    <input type="hidden" id="namehotel" name="namehotel" value="<?= $hotelname ?>">
    <input type="hidden" id="descripcion" name="descripcion" value="<?= $hoteldescription ?>">
    <input type="hidden" id="ciudad" name="ciudad" value="<?= $hotelcity ?>">
    <input type="hidden" id="checkin" name="checkin" value="<?= $checkinFrom ?> - <?= $checkinUntil ?>">
    <input type="hidden" id="checkout" name="checkout" value="<?= $checkoutFrom ?> - <?= $checkoutUntil ?>">
    <input type="hidden" id="checkindate" name="checkindate" value="<?= $checkinDate ?>">
    <input type="hidden" id="checkoutdate" name="checkoutdate" value="<?= $checkoutDate ?>">
    <input type="hidden" id="idhotel" name="idhotel" value="<?= $hotelid ?>">
    <input type="hidden" id="precio" name="precio" value="<?= $precio ?>">
    <input type="hidden" id="cancelacion" name="cancelacion" value="<?= $cancelacion ?>">
    <input type="hidden" id="tipo" name="tipo" value="hotel">
    <?php 
        }
    }
    if(isset($_SESSION['usuario'])) { ?>
    <input type="hidden" id="nombrecliente" name="nombrecliente" value="<?= $userinfo[0]['nombre'] ?>">
    <input type="hidden" id="telefono" name="telefono" value="<?= $userinfo[0]['telefono'] ?>">
    <input type="hidden" id="pais" name="pais" value="<?= $userinfo[0]['pais'] ?>">
    <input type="hidden" id="email" name="email" value="<?= $userinfo[0]['email'] ?>">
    <input type="hidden" id="fecha_nacimiento" name="fecha_nacimiento" value="<?= $userinfo[0]['fecha_nacimiento'] ?>">
    <input type="hidden" id="dni" name="dni" value="<?= $userinfo[0]['dni'] ?>">
    <?php } ?>
    <div class="text-center">
        <button id="" class="btn btn-primary"><?php echo $precio; ?> <?php echo $hotel['currency']; ?> RESERVAR</button>
    </div>


</form>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ingreso = new PaypalController();
    $ingresoReserva = $ingreso->ctrPayPal();
}
?>
