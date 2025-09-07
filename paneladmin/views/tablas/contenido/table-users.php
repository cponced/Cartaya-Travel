<div class="row justify-content-center">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Usuarios esta semana</span>
        <span class="info-box-number"><?= $usuariosSemana['total_nuevos_usuarios']; ?></span>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-plus"></i></span>

      <div class="info-box-content">
        <a href="#"  data-toggle="modal" data-target="#anadirusuario">Añadir nuevo usuario </a>
      </div>
    </div>
  </div>
</div>

<div class="table-responsive">
  <table id="example1" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>Id</th>
        <th>Nombre Completo</th>
        <th>Email</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php  foreach ($usuarios as $datos) { 
          if($datos['rol']!="Admin"){?>
        <tr>
          <td><?= $datos['cod_usuario'] ?></td>
          <td><?= $datos['nombre'] ?></td>
          <td><?= $datos['email'] ?></td>
          <td><?= $datos['usuario'] ?></td>
          <td><?= $datos['rol'] ?></td>
          <td>
            <button class="btn btn-danger btnEliminarUsuario" cod_usuario="<?= $datos['cod_usuario'] ?>">
              <i class="fa fa-trash"></i>
            </button>

            <button class="btn btn-primary btnEditarUsuario" cod_usuario="<?= $datos['cod_usuario'] ?>" 
              data-toggle="modal" data-target="#modificarUsuario">
              <i class="fa fa-pencil-alt"></i>
            </button>
          </td>
        </tr>
      <?php }} ?>
    </tbody>
  </table>
</div>

<script>
        $(document).on("click", ".btnEliminarOferta", function() {
      var cod_oferta = $(this).attr("cod_oferta");

      Swal.fire({
        title: "¿Estás seguro que deseas eliminar este usuario?",
        text: "¡No podrás recuperar sus datos",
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
