
<section class="section section-variant-1 bg-default novi-background bg-cover"> 
        <div class="container container-wide">
          <div class="row row-fix justify-content-xl-end row-30 text-center text-xl-left">
            <div class="col-xl-8">
              <div class="parallax-text-wrap">
                <h3>Nuestras mejores Ofertas</h3><span class="parallax-text">OFERTON!!!</span>
              </div>
              <hr class="divider divider-decorate">
            </div>
            <div class="col-xl-3 text-xl-right"><a class="button button-secondary button-nina" href="ofertas">Ver todas las Ofertas</a></div>
          </div>
          <?php 
            $offersindex = new OfertsController();
            $offers = $offersindex ->ctrShowOffersIndex();
          ?>
          <div class="row row-50">
            <?php foreach ($offers as $datos) { ?>
              <div class="col-md-6 col-xl-4">
                <article class="event-default-wrap">
                  <div class="event-default">
                    <figure class="event-default-image"><img src="images/ofertas_viajes/<?= $datos['imagen'] ?>" alt="" width="570" height="370"/>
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
