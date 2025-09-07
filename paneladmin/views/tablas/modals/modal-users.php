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
                    <button type="submit" class="btn btn-primary btn-block">Añadir nuevo usuario</button>
                </form>
                <?php
                  $register = new UsuarioController();
                  $registro = $register->ctrRegistroUsuario();
                ?>
            </div>
        </div>
    </div>