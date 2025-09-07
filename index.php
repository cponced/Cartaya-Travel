<?php  
//CONEXION INDEX
    require_once 'controllers/navegation.controller.php';

//CONTROLADORES
    require_once 'controllers/user.controller.php';
    require_once 'controllers/index.controller.php';
    require_once 'controllers/apisHotels.controller.php';
    require_once 'controllers/bookhotels.controller.php';
    require_once 'controllers/apisFlights.controller.php';
    require_once 'controllers/bookflights.controller.php';
    require_once 'controllers/sendmailcontact.controller.php';
    require_once 'controllers/sendmailreserve.controller.php';
    require_once 'controllers/oferts.controller.php';
    require_once 'controllers/image.controller.php';
    require_once 'controllers/paypal/paypal.controller.php';
    

//MODELOS
    require_once 'models/usuario.models.php';
    require_once 'models/index.models.php';
    require_once 'models/bookhotels.models.php';
    require_once 'models/bookflights.models.php';
    require_once 'models/oferts.models.php';


$inicio= new navegation_controller();
$index = $inicio->ctrPlantilla();

?>