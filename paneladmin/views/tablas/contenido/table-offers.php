<?php
    $offerts= $mostrarDatos['ofertas'];
?>
<div class="row justify-content-center">
<div class="col-12 col-sm-6 col-md-3">
  <div class="info-box mb-3">
    <span class="info-box-icon bg-success elevation-1"><i class="fas fa-plus"></i></span>

    <div class="info-box-content">
    <a href="#"  data-toggle="modal" data-target="#addoffers">Añadir nueva oferta </a>
    </div>
  </div>
</div>
    <?php
        $registerOffers = new OffersController();
        $registerOff = $registerOffers->ctrRegistroOffers();
    ?>

<table id="example2" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Id</th>
            <th>Titulo</th>
            <th>Descripcion</th>
            <th>Precio</th>
            <th>Imagen</th>
            <th>Fecha Subida</th>
            <th>Contenido</th>
          </tr>
        </thead>
        <tbody>
          <?php  foreach ($offerts as $datosofertas) { ?>
            <tr>
              <td><?= $datosofertas['id'] ?></td>
              <td><?= $datosofertas['titulo'] ?></td>
              <td><?= $datosofertas['descripcion'] ?></td>
              <td><?= $datosofertas['precio']."€" ?></td>
              <td><?= $datosofertas['imagen'] ?></td>
              <td><?= $datosofertas['fecha_subida'] ?></td>
              <td>
                <button class="btn btn-danger btnEliminarOferta" cod_oferta="<?= $datosofertas['id'] ?>">
                  <i class="fa fa-trash"></i>
                </button>
                <button class="btn btn-primary btnEditarUsuario" 
                  data-toggle="modal" data-target="#modificarUsuario">
                  <i class="fa fa-pencil-alt"></i>
                </button>
              </td>

            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

  <script>
        $(document).on("click", ".btnEliminarOferta", function() {
      var cod_oferta = $(this).attr("cod_oferta");

      Swal.fire({
        title: "¿Estás seguro que deseas eliminar la oferta?",
        text: "¡No podrás recuperar la oferta que elimines!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, eliminar"
      }).then((result) => {
        if (result.isConfirmed) {
          window.location = 'index.php?ruta=paneladmin&cod_oferta=' + cod_oferta;
        }
      });
    });
  </script>