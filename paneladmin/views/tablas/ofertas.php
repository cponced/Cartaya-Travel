



<?php
    if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['ruta']) && $_GET['ruta'] == 'paneladmin' && isset($_GET['cod_usuario'])) {
      $id = $_GET['cod_usuario'];
      $datos = new AdminDatosController();
      $datos->ctrEliminarDatosAdminUsuario($id);
  }
  
  $usuarios= $mostrarDatos['usuarios'];
?>

<div id="tabla-ofertas" class="show">
  
<div class="row" style="margin-left:20%;">
  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

      <div class="info-box-content">
        <span class="info-box-text">Nuevos usuarios este mes</span>
        <span class="info-box-number">2,000</span>
      </div>
    </div>
  </div>

  <div class="col-12 col-sm-6 col-md-3">
    <div class="info-box mb-3">
      <span class="info-box-icon bg-success elevation-1"><i class="fas fa-plus"></i></span>

      <div class="info-box-content">
      <a href="#"  data-toggle="modal" data-target="#anadirusuario">Añadir Usuario</a>
      </div>
    </div>
  </div>
  <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Usuarios Inactivos</span>
                <span class="info-box-number">41,410</span>
              </div>
            </div>
          </div>
</div>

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
          <?php  foreach ($usuarios as $datos) { ?>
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
              data-toggle="modal" data-target="#anadirusuario">
                <i class="fa fa-pencil-alt"></i>
              </button>

              <!-- <button class="btn btn-primary btnModificarUsuario" cod_usuario="<?= $datos['cod_usuario'] ?>">
                <i class="fa fa-pencil-alt"></i>
              </button> -->

              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
    <button type="button" class="btn btn-success">
    Launch Success Toast
</button>


    <div class="modal fade" id="anadirusuario">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
              <center>
                <img src="../images/logos/logo-largo.png" alt="" style="width:50%;" class="justify-content-center">
              </center>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="POST" action="" class="form-fix" style="width: 100%;">
                    <div class="row">
                        <!-- Primera columna -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombre">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                placeholder="Introduce tu nombre" required="">
                            </div>
                            <div class="form-group">
                                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                <input class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" type="date" required>
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="Introduce tu teléfono" required>
                            </div>
                            <div class="form-group">
                                <label for="pais">País</label>
                                <input type="text" class="form-control" id="pais" name="pais" placeholder="Introduce tu país" required>
                            </div>
                        </div>
                        <!-- Segunda columna -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Correo electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="Introduce tu correo electrónico" required>
                            </div>
                            <div class="form-group">
                                <label for="usuario">Nombre de Usuario</label>
                                <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Introduce el nombre de usuario" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Contraseña</label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Introduce la contraseña" required>
                            </div>
                            <div class="form-group">
                                <label for="password2">Confirmar Contraseña</label>
                                <input type="password" class="form-control" id="password2" name="password2" placeholder="Confirma la contraseña" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Registrar Usuario</button>
                </form>
                <?php
                  $register = new UsuarioController();
                  $registro = $register->ctrRegistroUsuario();
                ?>
            </div>
        </div>
    </div>
</div>







