<style>
  .oferta {
    margin-top: 2%; /* Ajusta este valor según tus necesidades */
    margin-bottom: 2%;
}
</style>
<?php include('views/modulos/menus/header.php'); 
  $ofert= new OfertsController();
  $oferta=$ofert ->ctrOferts();

  //var_dump($oferta);
?>
<section class="oferta"> 
        <div class="container container-wide">
          <div class="row row-fix justify-content-xl-end row-30 text-center text-xl-left">
            <div class="col-xl-8">
              <div class="parallax-text-wrap">
                <h3>Nuestras mejores Ofertas</h3><span class="parallax-text">OFERTON!!!</span>
              </div>
              <hr class="divider divider-decorate">
            </div>
          </div>
          <div class="row row-50">
            <?php foreach ($oferta as $datos) { ?>
              <div class="col-md-6 col-xl-4">
                <article class="event-default-wrap">
                  <div class="event-default">
                    <figure class="event-default-image"><img src="images/ofertas_viajes/<?php echo $datos['imagen'] ?>" alt="" width="570" height="370"/>
                    </figure>
                    <div class="event-default-caption"><a class="button button-xs button-secondary button-nina" href="index.php?ruta=detallesoferta&id=<?php echo $datos['id']; ?>">Leer Mas</a></div>
                  </div>
                  <div class="event-default-inner">
                    <h5><a class="event-default-title" href="#"><?= $datos['titulo'] ?></a></h5><span class="heading-5"><?= $datos['precio']." €" ?></span>
                  </div>
                </article>
              </div>
            <?php } ?>
          </div>
        </div>
      </section>