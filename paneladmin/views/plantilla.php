<?php 
  session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../all/plugins/fontawesome-free/css/all.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../all/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../all/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../all/plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../all/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="../all/js/alertas.js"></script>

  <title>PANEL DE ADMINISTRACIÓN DE CARTAYA TRAVEL</title>
</head>
<body>
<?php include('views/navbar.php') ?>
  <?php
      $index = new AdminDatosController();
      $mostrarDatos = $index->ctrMostrarDatosAdmin();
      $mostrarDatosReservas = $index->ctrMostrarDatosAdminReserva();
      
      include('views/index/index.php'); 
  ?>
  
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
  <script src="../all/js/js.js"></script>

  <script>
    $(function () {
      // Configuración común de DataTables
      var commonDataTableSettings = {
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      };

      // Inicializa DataTable si no ha sido inicializada aún
      function initializeDataTable(tableId) {
        if (!$.fn.dataTable.isDataTable(tableId)) {
          $(tableId).DataTable(commonDataTableSettings).buttons().container().appendTo(tableId + '_wrapper .col-md-6:eq(0)');
        }
      }

      // Inicializa las tablas
      initializeDataTable('#example1');
      initializeDataTable('#example2');
      initializeDataTable('#example3');
      initializeDataTable('#example4');
    });

  //   function mostrarOfertas() {
  //     var tablaOfertas = document.getElementById("tabla-ofertas");
  //     var tablaUsuarios = document.getElementById("tabla-usuarios");
  //     if (tablaOfertas.classList.contains("show")) {
  //       tablaOfertas.classList.remove("show");
  //     } else {
  //       tablaOfertas.classList.add("show");
  //       tablaUsuarios.classList.remove("show");
  //     }
  //   }

  //   function mostrarUsuarios() {
  //     var tablaUsuarios = document.getElementById("tabla-usuarios");
  //     var tablaOfertas = document.getElementById("tabla-ofertas");
  //     if (tablaUsuarios.classList.contains("show")) {
  //       tablaUsuarios.classList.remove("show");
  //     } else {
  //       tablaUsuarios.classList.add("show");
  //       tablaOfertas.classList.remove("show");
  //     }
  //   }
  // </script>

<!-- <script>
      $(".btnEditarUsuario").click(function(){
    var cod_usuario = $(this).attr("cod_usuario");
    console.log("cod_usuario", cod_usuario); 
  }
)
    </script>  -->
    <script src="js/usuario.js"></script>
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

    // Mostrar la primera pestaña por defecto cuando la página se carga
    document.addEventListener("DOMContentLoaded", function() {
        // Simular un clic en el primer botón de la pestaña
        var defaultTab = document.getElementsByClassName("tab-button")[0];
        if (defaultTab) {
            defaultTab.click();
        }
    });
</script>

</body>
</html>
