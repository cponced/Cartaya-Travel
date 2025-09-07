<style>
  body{
    background-color: #FFFDF9

;
  }
  .form-input{
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
</style>
<center>
<div>
    <a href="index"><img src="images/logos/logo-largo.png" alt="" style="width:50%; margin-top:20%;"></a>
</div>
<form method="POST" action="" class="form-fix" style="width:30%;">
  <div class="row row-20 row-fix">
    <div class="col-sm-12">
      <label class="form-label-outside" style="font-size: 18px;">Usuario</label>
      <div class="form-wrap form-wrap-inline">
        <input type="text" class="form-input" name="usuario" placeholder="Introduce el usuario">
      </div>
    </div>
    <div class="col-sm-12">
      <label class="form-label-outside" style="font-size: 18px;">Contraseña</label>
      <div class="form-wrap form-wrap-inline">
        <input type="password" class="form-input" name="password" placeholder="Introduce la contraseña">
      </div>
    </div>
  </div>
  <div class="form-wrap form-button">
    <button class="button button-block button-secondary" type="submit">Iniciar Sesión</button>
    <a href="register" style="margin-top:7%;">¿Desesas Registrarte?</a>
  </div>
</form>
<?php
    $login= new UsuarioController();
    $log=$login->ctrIngresoUsuario();
    //var_dump($respuesta);
  ?>
</center>
