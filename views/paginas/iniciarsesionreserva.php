<?php  include('views/modulos/menus/header.php'); ?>

<style>

h2 {
    font-size: 18px;
    margin-bottom: 10px;
}

h3 {
    font-size: 16px;
    margin-bottom: 20px;
    color: #555;
}

</style>

<?php 
  $tipo = $_GET['tipo'];
  echo $tipo;

if(!isset($_SESSION['usuario'])){?>
<div class="container-box">
        <div class="login-register">
        <div>
</div>

<form method="POST" action="" class="form-fix" style="width:30%;">
<h2>IDENTIFICATE SI YA TIENES UNA CUENTA</h2>
  <div class="row row-20 row-fix">
    <div class="col-sm-12">
      <label class="form-label-outside" style="font-size: 18px;">Usuario</label>
      <div class="form-wrap form-wrap-inline">
        <input type="text" class="form-input" name="usuario" placeholder="Introduce el usuario">
      </div>
    </div>
    <div class="col-sm-12">
      <label class="form-label-outside" style="font-size: 18px;">Contraseña</label>
      <div class="form-wrap form-wrap-inline">
        <input type="password" class="form-input" name="password" placeholder="Introduce la contraseña">
      </div>
    </div>
  </div>
  <div class="form-wrap form-button">
    <button class="button button-block button-secondary" type="submit">Iniciar Sesión</button>
    <a href="register" style="margin-top:7%;">¿Desesas Registrarte?</a>
  </div>
</form>
<?php
    $login= new UsuarioController();
    $log=$login->ctrCompletarReserva($tipo);
    //var_dump($respuesta);
  ?>
            <div class="register">
                <h2>CONTINUAR</h2>
                <p>SI LO DESEAS, PUEDES HACER LA RESERVA COMO MODO INVITADO, ES RECOMENDABLE QUE SE INICIE SESION PARA FACILITAR LOS DATOS NECESARIOS</p>
                <!-- <button class="button button-block button-secondary" type="submit">CONTINUAR</button> -->
                <a href="completarreservahotel" class="button button-block button-secondary">CONTINUAR</a>
            </div>
        </div>
    </div>
<?php }else{
  if($tipo == "hotel"){
    echo '<script>window.location="completarreservahotel";</script>';
  }elseif($tipo=="vuelo"){
    echo '<script>window.location="completarreservavuelo";</script>';
  }else{
    echo '<script>window.location="completarreserofertas";</script>';
  }
} ?>