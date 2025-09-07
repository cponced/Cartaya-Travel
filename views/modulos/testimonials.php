<?php
$testimonios = $ind['testimonios'];
$photoController = new TestimonialsController();
?>

<section class="section section-lg text-center bg-gray-lighter novi-background bg-cover">
  <div class="container container-bigger">
    <h3>Testimonios</h3>
    <div class="divider divider-decorate"></div>
    <!-- Carrusel de Owl -->
    <div class="owl-carousel owl-layout-1" data-items="1" data-dots="true" data-nav="true" data-stage-padding="0" data-loop="true" data-margin="30" data-mouse-drag="false" data-autoplay="true">
      <?php foreach ($testimonios as $datos) { 
          $photoUser = $photoController->photoUser($datos['id_usuario']);
          $photoUrl = !empty($photoUser) && isset($photoUser[0]['img_perfil']) ? $photoUser[0]['img_perfil'] : 'images/user.png'; // Ruta de imagen por defecto si no hay foto
      ?>
      <article class="quote-boxed">
        <div class="quote-boxed-aside">
          <img class="quote-boxed-image" src="<?= htmlspecialchars($photoUrl) ?>" alt="User Photo" width="210" height="210"/>
        </div>
        <div class="quote-boxed-main">
          <div class="quote-boxed-text">
            <p><?= htmlspecialchars($datos['testimonio']) ?></p>
          </div>
          <div class="quote-boxed-meta">
            <p class="quote-boxed-cite">Ann McMillan</p>
          </div>
        </div>
      </article>
      <?php } ?>
    </div>
  </div>
</section>
