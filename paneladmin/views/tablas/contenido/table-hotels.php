<style>
  .table-flight{
    width: 100%;
  }
</style>
<?php
    $reservavuelos= $mostrarDatosReservas['reservas_vuelos'];
    //var_dump($reservavuelos);
?>
<div class="table-responsive">
<table id="example3" class="table table-bordered table-striped table-flight">
    <thead>
        <tr>
            <th>Id</th>
            <th>Numero de Vuelo</th>
            <th>Operador</th>
            <th>Hora salida</th>
            <th>Hora llegada</th>
            <th>Id usuario</th>
            <th>Fecha de la reserva</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservavuelos as $datos) { ?>
            <tr>
                <td><?= "RV0000".$datos['id'] ?></td>
                <td><?= $datos['numerovuelo'] ?></td>
                <td><?= $datos['operador'] ?></td>
                <td><?= $datos['check_in'] ?></td> 
                <td><?= $datos['check_out'] ?></td> 
                <td><?= $datos['clienteid'] ?></td>
                <td><?= $datos['fecha_inicio'] ?></td> 
                <td>

                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>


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