<style>
    .dropdown-menu {
        display: none;
        position: absolute;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        z-index: 1000;
    }

    .dropdown:hover .dropdown-menu {
        display: block;
    }
</style>

<?php
    $datosempresa= $ind['datosempresa'];
?>
      <!-- Page Header-->
      <header class="section page-header">
        <!-- RD Navbar-->
        <div class="rd-navbar-wrap rd-navbar-corporate">
          <nav class="rd-navbar" data-layout="rd-navbar-fixed" data-sm-layout="rd-navbar-fixed" data-md-layout="rd-navbar-fixed" data-md-device-layout="rd-navbar-fixed" data-lg-layout="rd-navbar-fullwidth" data-xl-layout="rd-navbar-static" data-lg-device-layout="rd-navbar-fixed" data-xl-device-layout="rd-navbar-static" data-md-stick-up-offset="130px" data-lg-stick-up-offset="100px" data-stick-up="true" data-sm-stick-up="true" data-md-stick-up="true" data-lg-stick-up="true" data-xl-stick-up="true">
            <div class="rd-navbar-collapse-toggle" data-rd-navbar-toggle=".rd-navbar-collapse"><span></span></div>
            <div class="rd-navbar-top-panel rd-navbar-collapse novi-background">
              <div class="rd-navbar-top-panel-inner">
                <ul class="list-inline">
                  <li class="box-inline list-inline-item"><span class="icon novi-icon icon-md-smaller icon-secondary mdi <?= $datosempresa[0]['imagen']?>"></span>
                    <ul class="list-comma">
                      <li><a href="tel:#"><?= $datosempresa[0]['contenido']?></a></li>
                    </ul>
                  </li>
                  <li class="box-inline list-inline-item"><span class="icon novi-icon icon-md-smaller icon-secondary mdi <?= $datosempresa[1]['imagen']?>"></span><a href="mailto: <?= $datosempresa[1]['contenido']?>"><?= $datosempresa[1]['contenido']?></a></li>
                  <li class="box-inline list-inline-item"><span class="icon novi-icon icon-md-smaller icon-secondary mdi <?= $datosempresa[2]['imagen']?>"></span><a href="https://www.google.com/maps/place/Cartaya+Travel/@37.2897477,-7.1502657,16z/data=!3m1!4b1!4m6!3m5!1s0xd10324c270cdf01:0xed9c65992afc8d05!8m2!3d37.2897477!4d-7.1502657!16s%2Fg%2F11fm3mn0ll?entry=ttu"><?= $datosempresa[2]['contenido']?></a></li>
                </ul>
                <ul class="list-inline">
                <?php
                      $redessociales= $ind['redessociales'];
                      foreach ($redessociales as $datos) {
                ?>
                  <li class="list-inline-item"><a class="icon novi-icon icon-sm-bigger icon-gray-1 mdi <?= $datos['imagen']?>" href="index"></a></li>
                <?php } ?>
                </ul>
              </div>
              <div class="rd-navbar-top-panel-inner"><a class="button button-sm button-secondary button-nina" href="login" target="_blank">Iniciar Sesion</a></div>
            </div>
            <div class="rd-navbar-inner">
              <!-- RD Navbar Panel-->
              <div class="rd-navbar-panel">
                <!-- RD Navbar Toggle-->
                <button class="rd-navbar-toggle" data-rd-navbar-toggle=".rd-navbar-nav-wrap"><span></span></button>
                <!-- RD Navbar Brand-->
                <div class="rd-navbar-brand"><a class="brand-name" href="index"><img class="logo-default" src="images/logos/logo-largo.png" alt="" width="208" height="46"/><img class="logo-inverse" src="images/logo-inverse-208x46.png" alt="" width="208" height="46"/></a></div>
              </div>
              <div class="rd-navbar-aside-center">
                <div class="rd-navbar-nav-wrap">
                  <!-- RD Navbar Nav-->
                  <ul class="rd-navbar-nav">
                    <li class=""><a href="index">Inicio</a>
                    </li>
                    <li><a href="sobrenosotros">Sobre Nosotros</a>
                    </li>
                    <li><a href="contacto">Contactos</a>
                  </ul>
                </div>
              </div>
              
              <?php if(isset($_SESSION["usuario"])){?>
                <div class="rd-navbar-aside-right dropdown">
                    <button class="button button-sm button-secondary button-nina" href="#" id="dropdownMenuButton"><?= $_SESSION['usuario'] ?></button>
                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                      <?= isset($_SESSION['rol']) && $_SESSION['rol'] === 'Admin' ? '<a class="dropdown-item" href="paneladmin">Panel Admin</a>' : '' ?>
                      <a class="dropdown-item" href="vermisreservas">Ver mis Reservas</a>      
                      <a class="dropdown-item" href="perfil">Ver mi Perfil</a>    
                      <a class="dropdown-item" href="logout">Cerrar sesión</a>
                        
                    </div>
                </div>
                <?php }else{ ?>
                <div class="rd-navbar-aside-right"><a class="button button-sm button-secondary button-nina" href="login">INICIAR SESION</a></div>
              <?php }?>
            
                </div>
          </nav>
        </div>
      </header>