<?php
/*Cargamos los datos de la base de datos, para asignar x datos para cada seccion se hara en el fichero
  de cada seccion.*/
    $nuestrossercicios= $ind['nuestrosservicios'];
?>

<section class="section section-lg bg-gray-lighter novi-background bg-cover text-center">
  <div class="container container-wide">
    <h3>Nuestros servicios</h3>
    <div class="divider divider-decorate"></div>
    <div class="row row-50 justify-content-sm-center text-left">
      <?php foreach ($nuestrossercicios as $datos) { ?>
          <div class="col-sm-10 col-md-6 col-xl-3">
          <article class="box-minimal box-minimal-border">
            <div class="box-minimal-icon novi-icon mdi <?php echo $datos['imagen']?>"></div>
            <p class="big box-minimal-title"><?= $datos['titulo']?></p>
            <hr>
            <div class="box-minimal-text text-spacing-sm"><?= $datos['descripcion']?></div>
          </article>
        </div>
      <?php }?>
    </div>
  </div>
</section>
