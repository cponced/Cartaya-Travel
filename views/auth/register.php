<style>
  body{
    background-color: #FFFDF9;
  }
  .form-input{
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
</style>
<center>
    <div>
        <a href="index"><img src="images/logos/logo-largo.png" alt="" style="width:50%; "></a>
    </div>
    
    <form method="POST" action="" class="form-fix" style="width:60%;" enctype="multipart/form-data" >
        <div class="row">
            <!-- Columna izquierda -->
            <div class="col-sm-6">
                <div class="row row-20 row-fix">
                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Nombre Completo</label>
                        <div class="form-wrap form-wrap-inline">
                            <input type="text" class="form-input" name="nombre" placeholder="Introduce tu nombre" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">DNI</label>
                        <div class="form-wrap form-wrap-inline">
                            <input class="form-input" id="form-1-dni" type="text" name="dni"  placeholder="Documento de identidad" pattern=".{9}" data-constraints="@Required" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Fecha de nacimiento</label>
                        <div class="form-wrap form-wrap-inline">
                            <input class="form-input" id="dateDeparture" name="fecha_nacimiento" type="date" required>
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Teléfono</label>
                        <div class="form-wrap form-wrap-inline">
                            <input class="form-input" id="form-1-phone" type="tel" name="telefono" data-constraints="@Numeric @Required" pattern="[0-9]{9}" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">País</label>
                        <div class="form-wrap form-wrap-inline">
                            <input type="text" class="form-input" name="pais" placeholder="Introduce tu país"  required>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Columna derecha -->
            <div class="col-sm-6">
                <div class="row row-20 row-fix">
                <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Correo electrónico</label>
                        <div class="form-wrap form-wrap-inline">
                            <input type="email" class="form-input" name="email" placeholder="Introduce tu correo electrónico"  required>
                        </div>
                    </div>
                <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Nombre de usuario</label>
                        <div class="form-wrap form-wrap-inline">
                            <input type="text" class="form-input" name="usuario" placeholder="Introduce el nombre de usuario"  required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Contraseña</label>
                        <div class="form-wrap form-wrap-inline">
                            <input type="password" class="form-input" name="password" placeholder="Introduce la contraseña" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <label class="form-label-outside" style="font-size: 18px;">Confirmar contraseña</label>
                        <div class="form-wrap form-wrap-inline">
                            <input type="password" class="form-input" name="password2" placeholder="Confirma la contraseña" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">Foto de perfil</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="file" class="form-input" name="imagen" accept="image/*" required>
                            </div>
                        </div>
                    </div>
            </div>
                </div>
            </div>
            <div class="col-sm-12">
                    <div class="row row-20 row-fix">
                        <!-- Otros campos de información personal -->
                        <div class="col-sm-12">
                            <label class="form-label-outside" style="font-size: 18px;">Direccion</label>
                            <div class="form-wrap form-wrap-inline">
                                <input type="text" class="form-input" name="direccion" placeholder="Introduce tu direccion">
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        <div class="form-wrap form-button">
            <button class="button button-block button-secondary" type="submit">Registrarse</button>
        </div>
    </form>
    <?php
        $register = new UsuarioController();
        $registro = $register->ctrRegistroUsuario();
    ?>
</center>
