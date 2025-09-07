<?php
 session_start();
?>
<!DOCTYPE html>
<html class="wide wow-animation" lang="en"> 
  <head>
    <!-- Site Title-->
    <title>Home</title>
    <meta name="format-detection" content="telephone=no">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="//fonts.googleapis.com/css?family=Oswald:200,400%7CLato:300,400,300italic,700%7CMontserrat:900">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    
    <link rel="stylesheet" href="css/fonts.css">
    <!-- Detalles hotel-->
      <link rel="stylesheet" href="css/hotels-details.css">
    <!-- Header-->
      <link rel="stylesheet" href="css/header.css">
    <!-- Ver mis reservas-->
      <link rel="stylesheet" href="css/vermisreservas.css">
    <!-- Reserva iniciar sesion -->
      <link rel="stylesheet" href="css/iniciarsesionreserva.css">
    <!-- Completar reservas-->
      <link rel="stylesheet" href="css/completarreservas.css">
    <!-- Completar reservas-->
      <link rel="stylesheet" href="css/detalles.css">
    <!-- Alertas -->
      <link rel="stylesheet" href="css/stylecarmelo.css">

    <!-- CSS ADMINLTE -->
      <!-- Font Awesome -->
        <link rel="stylesheet" href="../all/plugins/fontawesome-free/css/all.min.css">
      <!-- DataTables -->
        <link rel="stylesheet" href="../all/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
        <link rel="stylesheet" href="../all/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
        <link rel="stylesheet" href="../all/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
      <!-- Theme style -->
        <link rel="stylesheet" href="../all/dist/css/adminlte.min.css">
        <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

      <!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>-->
      <script src="../all/js/alertas.js"></script>
     
    <!--Alertas -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-----TABS---->
		<!-- Fav Icon -->
		<link rel="icon" type="image/png" href="./dist/images/favicon.png" />
		<!-- Icon Fonts -->
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />
		<!-- CSS Files -->
		<link rel="stylesheet" href="css/tabs.css" type="text/css" media="all" />
    
		<!--[if lt IE 10]>
    <div style="background: #212121; padding: 10px 0; box-shadow: 3px 3px 5px 0 rgba(0,0,0,.3); clear: both; text-align:center; position: relative; z-index:1;"><a href="http://windows.microsoft.com/en-US/internet-explorer/"><img src="images/ie8-panel/warning_bar_0000_us.jpg" border="0" height="42" width="820" alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today."></a></div>
    <script src="js/html5shiv.min.js"> </script>
		<![endif]--> 
  </head>

  <body id="page-top">
    
    <?php 
     include('views/modulos/preloader.php');
      //HACEMOS LA LLAMADO AL CONTROLADOR PARA MOSTRAR LOS DATOS DE LA PAGINA PRINCIPAL
      $index= new IndexController();
      $ind=$index->ctrMostrarDatosIndex();
      //var_dump($respuesta);

      //CONTROLAMOS LAS RUTAS
      if(isset($_GET['ruta'])){
            if($_GET['ruta']=='index'){
                include('views/index/'.$_GET['ruta'].'.php');
            }
            elseif (  $_GET['ruta']=='prueba' || $_GET['ruta']=='iniciarsesionreserva' 
            || $_GET['ruta']=='operacionrealizadaconexito' ) {
                include('views/paginas/'.$_GET['ruta'].'.php');
            }
             elseif($_GET['ruta']=='detallesoferta' || $_GET['ruta']=='ofertas' ){
              include('views/paginas/ofertas/'.$_GET['ruta'].'.php');
            }
            elseif($_GET['ruta']=='completarreservahotel' || $_GET['ruta']=='completarreservavuelo' || $_GET['ruta']=='completarreservaoferta' ){
              include('views/paginas/completarreservas/'.$_GET['ruta'].'.php');
            }
            elseif ($_GET['ruta']=='verhoteles' ||  $_GET['ruta']=='detalles') {
              include('views/paginas/hoteles/'.$_GET['ruta'].'.php');
            }
            elseif ($_GET['ruta']=='vervuelos') {
              include('views/paginas/vuelos/'.$_GET['ruta'].'.php');
            }
            elseif ( $_GET['ruta']=='contacto' || $_GET['ruta']=='sobrenosotros') {
              include('views/paginas/inicio/'.$_GET['ruta'].'.php');
            }
            elseif($_GET['ruta']=='login' || $_GET['ruta']=='register' || $_GET['ruta']=='logout'){
              include('views/auth/'.$_GET['ruta'].'.php');
            }
            elseif($_GET['ruta']=='perfil' ||  $_GET['ruta']=='vermisreservas' ){
              include('views/paginas/usuarios/'.$_GET['ruta'].'.php');
            }
            elseif($_GET['ruta']=='prueba2'){
              include('views/'.$_GET['ruta'].'.php');
            }
            elseif($_GET['ruta']=='receptor'){
              include('api/paypal/'.$_GET['ruta'].'.php');
            }
            elseif($_GET['ruta']=='admin'){ 
              if(isset($_SESSION['rol']) && $_SESSION['rol'] == 'Admin') {
                // COMPROBAMOS TANTO SI EL USUARIO COMO SU ROL SON DE ADMIN, PARA QUE PUEDA ACCEDER AL PANEL
                echo '<script>window.location.href = "paneladmin/index.php";</script>';
                } else {
                  $mensajeError = "Para acceder a esta seccion, necesitas ser ADMIN";
                  $encodedMensajeError = urlencode($mensajeError);
                  
                  echo '<script type="text/javascript">
                      // Usamos PHP para pasar la variable a JavaScript
                      var mensajeError = "' . $encodedMensajeError . '";
                      // Redirigimos utilizando window.location.href
                      window.location.href = "views/paginas/error.php?mensajeError=" + mensajeError;
                  </script>';
                }
              }
            else{
              $mensajeError = "Esa ruta no existe, vuelve al inicio";
              $encodedMensajeError = urlencode($mensajeError);
              
              echo '<script type="text/javascript">
                  // Usamos PHP para pasar la variable a JavaScript
                  var mensajeError = "' . $encodedMensajeError . '";
                  // Redirigimos utilizando window.location.href
                  window.location.href = "views/paginas/error.php?mensajeError=" + mensajeError;
              </script>';
            }
          }else{
                  echo '<script>window.location="index";</script>';
              }

    //CON ESTE IF HACEMOS QUE EL PIE SE MUESTRE EN TODAS LAS PAGINAS EXCEPTO EN EL LOGIN Y EL REGISTER
    if (isset($_GET['ruta']) &&  $_GET['ruta']!='login' && $_GET['ruta']!='register' && $_GET['ruta']!='operacionrealizadaconexito')  {       
    ?> 
      <?php include('views/modulos/footer.php') ?> 
  <?php }?>
    </div>
      
    <script src="js/header.js"></script>
    <!-- Global Mailform Output-->
    <div class="snackbars" id="form-output-global"> </div>
    <!-- Javascript-->
    <script src="js/core.min.js"></script>
    <script src="js/script.js"></script>
    <script src="js/hotels-details.js"></script>

<!-- Scripts ADMINLTE -->
      <script>
        $(document).on("click",".btnEliminarReserva", function(){
        var cod_reserva = $(this).attr("cod_reserva");

      Swal.fire({
          title: "¿Estas Seguro que deseas cancelar esta reserva?",
          text: "¡No podras recuperarla!",
          icon: "warning",
          showCancelButton: true,
          confirmButtonColor: "#3085d6",
          cancelButtonColor: "#d33",
          confirmButtonText: "Si, cancelar esta reserva"
        }).then((result) => {
          if (result.isConfirmed) {      
            window.location = 'index.php?ruta=vermisreservas&cod_reserva='+cod_reserva;
          }
        });
      })
      </script>
      <!-- jQuery -->
      <script src="../all/plugins/jquery/jquery.min.js"></script>
      <!-- Bootstrap 4 -->
      <script src="../all/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
      <!-- DataTables  & Plugins -->
      <script src="../all/plugins/datatables/jquery.dataTables.min.js"></script>
      <script src="../all/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
      <script src="../all/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
      <script src="../all/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
      <script src="../all/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
      <script src="../all/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
      <script src="../all/plugins/jszip/jszip.min.js"></script>
      <script src="../all/plugins/pdfmake/pdfmake.min.js"></script>
      <script src="../all/plugins/pdfmake/vfs_fonts.js"></script>
      <script src="../all/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
      <script src="../all/plugins/datatables-buttons/js/buttons.print.min.js"></script>
      <script src="../all/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
      <!-- AdminLTE App -->
      <script src="../all/dist/js/adminlte.min.js"></script>

      <!-- Page specific script -->
      
        <!-- coded by barber-->
  </body>
</html>


