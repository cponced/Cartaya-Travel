<?php include('views/modulos/menus/header.php');
  $user = new UsuarioController();
  $userinfo = $user->ctrSacardatosUsuario();
?>

<section style="background-color: #eee; padding-top: 0; display: flex; align-items: center; justify-content: center; min-height: 100vh;">
  <div class="container py-5" style="padding-top: 0;">
    <div class="d-flex justify-content-center">
      <div class="col-lg-8">
        <div class="card mb-4">
        <form id="userInfoForm" action="" method="POST" enctype="multipart/form-data">
          <div class="card-body text-center">
            <img src="images/userperfil/<?= $userinfo[0]['img_perfil'] ?>" alt="avatar" class="rounded-circle img-fluid" style="width: 150px;" id="profileImage">
            <h5 class="my-3"><?= $userinfo[0]['usuario'] ?></h5>
            <input type="file" class="form-control" id="imagen" name="imagen" style="display: none;" accept="image/*">
          </div>
        </div>
          <div class="card mb-4">
            <div class="card-body">
              <?php
              $fields = [
                'Nombre Completo' => 'nombre',
                'Dni' => 'dni',
                'Email' => 'email',
                'Telefono' => 'telefono',
                'Pais' => 'pais',
                'Fecha Nacimiento' => 'fecha_nacimiento',
                'Direccion' => 'direccion'
              ];

              foreach ($fields as $label => $field) {
                echo "<div class='row'>
                        <div class='col-sm-3'>
                          <p class='mb-0'>$label</p>
                        </div>
                        <div class='col-sm-9'>";
                
                if ($field === 'fecha_nacimiento') {
                  $formattedDate = date('d-m-Y', strtotime($userinfo[0][$field]));
                  $dateValue = date('Y-m-d', strtotime($userinfo[0][$field]));
                  echo "<p class='text-muted mb-0' id='text-$field'>$formattedDate</p>
                        <input type='date' class='form-control' id='input-$field' name='$field' value='$dateValue' style='display: none;'>";
                } else {
                  echo "<p class='text-muted mb-0' id='text-$field'>{$userinfo[0][$field]}</p>
                        <input type='text' class='form-control' id='input-$field' name='$field' value='{$userinfo[0][$field]}' style='display: none;'>";
                }

                echo "  </div>
                      </div>
                      <hr>";
              }
              ?>
            </div>
          </div>
          <div class="d-flex justify-content-center">
            <button id="editButton" type="button" class="btn btn-primary">Modificar</button>
            <button id="saveButton" type="button" class="btn btn-success" style="display: none;">Confirmar Cambios</button>
          </div>
          <?php
            $modify = new UsuarioController();
            $mod = $modify->ctrModifyUser();
            //var_dump($respuesta);
          ?>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
  document.getElementById('editButton').addEventListener('click', function() {
    // Mostrar campos de entrada y ocultar textos
    <?php
    foreach ($fields as $field) {
      echo "document.getElementById('text-$field').style.display = 'none';";
      echo "document.getElementById('input-$field').style.display = 'block';";
    }
    ?>
    // Mostrar campo de entrada para la imagen
    document.getElementById('profileImage').style.display = 'none';
    document.getElementById('imagen').style.display = 'block';
    
    // Mostrar botón de guardar y ocultar botón de editar
    document.getElementById('editButton').style.display = 'none';
    document.getElementById('saveButton').style.display = 'block';
  });

  document.getElementById('saveButton').addEventListener('click', function() {
    // Enviar el formulario
    document.getElementById('userInfoForm').submit();
  });

  // Mostrar la nueva imagen seleccionada
  document.getElementById('imagen').addEventListener('change', function(event) {
    const [file] = event.target.files;
    if (file) {
      document.getElementById('profileImage').src = URL.createObjectURL(file);
      document.getElementById('profileImage').style.display = 'block';
    }
  });
</script>
