    <?php include('views/modulos/menus/header.php') ?>
    <!-- Contact info-->
    <section class="section section-lg bg-default text-center">
        <div class="container container-wide">
          <div class="row row-fix row-50 row-custom-bordered">
            <div class="col-sm-6 col-lg-3">
              <!-- Box minimal-->
              <article class="box-simple">
                <div class="box-simple-icon novi-icon mdi mdi-map-marker"></div>
                <h6>DIRECCION</h6>
                <div class="box-simple-text"><a href="#">C/ Ermita de las Reliquias N:1 LOCAL</div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-3">
              <!-- Box simple-->
              <article class="box-simple">
                <div class="box-simple-icon novi-icon mdi mdi-phone"></div>
                <h6>TELEFONO</h6>
                <div class="box-simple-text">
                  <ul class="list-comma list-0">
                    <li><a href="tel:693911843">693-911-843</a></li>
                  </ul>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-3">
              <!-- Box simple-->
              <article class="box-simple">
                <div class="box-simple-icon novi-icon mdi mdi-email-open"></div>
                <h6>E-mail</h6>
                <div class="box-simple-text">
                  <ul class="list-comma list-0">
                    <li><a href="mailto:#">info@cartayatravel.es</a></li>
                  </ul>
                </div>
              </article>
            </div>
            <div class="col-sm-6 col-lg-3">
              <!-- Box simple-->
              <article class="box-simple">
                <div class="box-simple-icon novi-icon mdi mdi-calendar-clock"></div>
                <h6>HORARIO</h6>
                <div class="box-simple-text">
                  <ul class="list-0">
                    <li>DE LUNEAS A VIERNES: 10:00 - 14:00 / 17:00 - 20:00</li>
                    <li>LOS SABADOS: 11:00 - 13:00</li>
                  </ul>
                </div>
              </article>
            </div>
          </div>
        </div>
      </section>

      <!-- Contact us-->
      <section class="section section-wrap bg-gray-lighter novi-background bg-cover">
  <div class="section-wrap-inner">
    <div class="container container-bigger">
      <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">
          <div class="section-wrap-content section-lg text-center">
            <h3>Contactanos</h3>
            <hr class="divider divider-left divider-secondary">
            <p class="big">Puedes contactarnos de cualquier manera que te sea conveniente. Estamos disponibles las 24 horas del día, los 7 días de la semana, vía Whatsapp o correo electrónico. También puedes usar el formulario de contacto rápido a continuación o visitar nuestra oficina personalmente.</p>
            <!-- RD Mailform-->
            <form method="POST" action="" class="form-fix">
              <div class="row row-20">
                <div class="col-md-6">
                  <div class="form-wrap form-wrap-validation">
                    <label class="form-label-outside" for="form-1-name">Nombre</label>
                    <input class="form-input" id="form-1-name" type="text" name="name" data-constraints="@Required" required/>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-wrap form-wrap-validation">
                    <label class="form-label-outside" for="form-1-last-name">Apellidos</label>
                    <input class="form-input" id="form-1-last-name" type="text" name="last-name" data-constraints="@Required" required/>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-wrap form-wrap-validation">
                    <label class="form-label-outside" for="form-1-email">E-mail</label>
                    <input class="form-input" id="form-1-email" type="email" name="email" data-constraints="@Email @Required" required/>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-wrap form-wrap-validation">
                    <label class="form-label-outside" for="form-1-phone">Telefono</label>
                    <input class="form-input" id="form-1-phone" type="tel" name="phone" data-constraints="@Numeric @Required" pattern="[0-9]{9}" required>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="form-wrap form-wrap-validation">
                    <label class="form-label-outside" for="form-1-message">Mensaje</label>
                    <textarea class="form-input" id="form-1-message" name="message" data-constraints="@Required" required></textarea>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="form-button">
                    <button class="button button-block button-secondary" type="submit">Enviar Mensaje</button>
                  </div>
                </div>
              </div>
              <?php
                $send = new SendMailContactController();
                $send -> SendMailContact();
              ?>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
