<?php
    $datos = new AdminDatosController();
    $usuarioscount = $datos ->ctrContarDatosAdminUsuarios();
    $usuariosSemana = $datos->ctrContarDatosAdminUsuariosSemanas();
    $reservecount = $datos ->ctrContarDatosReservaVuelo();
    

    //var_dump($usuariosSemana);
    
?>
<div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?= $usuarioscount[0]['count(cod_usuario)'] ?></h3>
                <p>Usuarios Registrados</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
              <a href="#" class="small-box-footer" onclick="openTab(event, 'users')">Mas Informacion <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $reservecount['total_hoteles']+$reservecount['total_vuelos'] ?></h3>
                <p>Ver Reservas</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="#" class="small-box-footer" onclick="openTab(event, 'reservas')">Mas Informacion <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>10</h3>
                <p>Añadir Ofertas</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="#" class="small-box-footer" onclick="openTab(event, 'offers')">Mas Informacion <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>

          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>PARA IR</h3>
                <p>A LA WEB</p>
              </div>
              <div class="icon">
                <i class="fas fa-globe"></i>
              </div>
              <a href="../index" class="small-box-footer">Mas Informacion <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>
    <div>


    