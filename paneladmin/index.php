<?php

  require_once 'controllers/navegation_controller.php';
  
  require_once 'controllers/datos.controller.php';
  require_once 'controllers/usuario.controller.php';
  require_once 'controllers/offers.controller.php';

  require_once 'models/datos.models.php';
  require_once 'models/usuario.models.php';
  require_once 'models/offers.models.php';

  $inicio = new navegation_controller();
  $inicio = $inicio->ctrPlantilla();
  
?>