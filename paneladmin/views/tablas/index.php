<style>
  .tabs2 {
    width: 80%;
    margin: 0 auto; 
    align-items: center; 
  }
</style>

<?php
    // if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['ruta']) && $_GET['ruta'] == 'paneladmin' && isset($_GET['cod_usuario'])) {
    //   $id = $_GET['cod_usuario'];
    //   $datos = new AdminDatosController();
    //   $datos->ctrEliminarDatosAdminUsuario($id);
    // }

    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['ruta']) && $_GET['ruta'] == 'paneladmin' && isset($_GET['cod_oferta'])) {
      $id = $_GET['cod_oferta'];
      $datos = new AdminDatosController();
      $datos->ctrEliminarDatosOferta($id);
    }

    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['ruta']) && $_GET['ruta'] == 'paneladmin' && isset($_GET['cod_usuario'])) {
      $id = $_GET['cod_usuario'];
      $datos = new UsuarioController();
      $datos->ctrEliminarDatosUsuario($id);
    }

  $usuarios= $mostrarDatos['usuarios'];
  $hoteles = $mostrarDatosReservas['reserva_hoteles'];
  //var_dump($hoteles);

?>

<div id="users" class="tab-content active">
  <?php include('views/tablas/contenido/table-users.php') ?>  
</div>

<div id="offers" class="tab-content">
  <?php include('views/tablas/contenido/table-offers.php') ?>  
</div>

<div id="reservas" class="tab-content">
  <?php include('views/tablas/contenido/menu-reserve.php') ?>  
</div>

<div id="flights" class="tab-content">
  <?php include('views/tablas/contenido/table-flights.php') ?>  
</div>

<div id="hotels" class="tab-content">
  <?php include('views/tablas/contenido/table-hotels.php') ?>  
</div>

<div class="modal fade" id="anadirusuario">
  <?php include('views/tablas/modals/modal-users.php') ?> 
</div>

<div class="modal fade" id="modificarUsuario">
  <?php include('views/tablas/modals/modal-modifyusers.php') ?> 
</div>

<div class="modal fade" id="addoffers">
  <?php include('views/tablas/modals/modal-offers.php') ?> 
</div>










