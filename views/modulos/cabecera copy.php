
<style>
  .tabcontent {
  display: none;
}

.tablinks {
  background-color: #ccc;
  border: none;
  cursor: pointer;
  padding: 10px 20px;
}

.tablinks:hover {
  background-color: #ddd;
}
</style>

<section class="section">
        <div class="swiper-form-wrap">
          <!-- Swiper-->
          <div class="swiper-container swiper-slider swiper-slider_height-1 swiper-align-left swiper-align-left-custom context-dark bg-gray-darker" data-loop="false" data-autoplay="5500" data-simulate-touch="false" data-slide-effect="fade">
            <div class="swiper-wrapper">
              <div class="swiper-slide" data-slide-bg="images/cabecera/cabecera1.png">
                <div class="swiper-slide-caption">
                  <div class="container container-bigger swiper-main-section">
                    <div class="row row-fix justify-content-sm-center justify-content-md-start">
                      <div class="col-md-6 col-lg-5 col-xl-4 col-xxl-5">
                        <h3>Cientos de destinos increíbles</h3>
                        <div class="divider divider-decorate"></div>
                        <p class="text-spacing-sm">Ofrecemos una variedad de destinos para viajar, desde exóticos hasta algunos extremos. Incluyen países y ciudades muy populares como París, Río de Janeiro, El Cairo y muchos otros.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide" data-slide-bg="images/cabecera/cabecera2.png">
                <div class="swiper-slide-caption">
                  <div class="container container-bigger swiper-main-section">
                    <div class="row row-fix justify-content-sm-center justify-content-md-start">
                      <div class="col-md-6 col-lg-5 col-xl-4 col-xxl-5">
                        <h3>El viaje de tu sueño</h3>
                        <div class="divider divider-decorate"></div>
                        <p class="text-spacing-sm">Nuestra agencia de viajes está lista para ofrecerle unas vacaciones emocionantes diseñadas para satisfacer sus propias necesidades y deseos. Ya sea un crucero exótico o un viaje a tu resort favorito, seguramente tendrás la mejor experiencia.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="swiper-slide" data-slide-bg="images/cabecera/cabecera3.png">
                <div class="swiper-slide-caption">
                  <div class="container container-bigger swiper-main-section">
                    <div class="row row-fix justify-content-sm-center justify-content-md-start">
                      <div class="col-md-6 col-lg-5 col-xl-4 col-xxl-5">
                        <h3>Ideas de viajes únicas</h3>
                        <div class="divider divider-decorate"></div>
                        <p class="text-spacing-sm">Nuestro equipo está listo para brindarle información semanal única sobre viajes que incluye fotos, videos y artículos sobre rutas turísticas no transitadas. ¡Sabemos todo sobre los lugares en los que nunca has estado!</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Swiper controls-->
            <div class="swiper-pagination-wrap">
              <div class="container container-bigger">
                <div class="row">
                  <div class="col-sm-12">
                    <div class="swiper-pagination"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <div class="container form-request-wrap form-request-wrap-modern">
              <div class="row row-fix justify-content-end">
                <div class="col-md-6">
                  <div class="form-request form-request-modern bg-gray-lighter novi-background">
                    
                    <h4>Busca Tu Hotel</h4>
                    <form method="POST" action="" class="form-fix">
                      <div class="row row-10">
                        <div class="col-sm-12">
                          <label class="form-label-outside">Introduce el nombre de la ciudad</label>
                          <div class="form-wrap form-wrap-inline">
                            <input class="form-input" type="text" name="destino" placeholder="Ej. Madrid">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <label class="form-label-outside">Fecha de Ida</label>
                          <div class="form-wrap form-wrap-validation">
                            <input class="form-input" id="dateDeparture" name="arrival_date" type="text" data-time-picker="date">
                            <label class="form-label" for="dateDeparture">Seleccionar fecha de ida</label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <label class="form-label-outside">Fecha de Vuelta</label>
                          <div class="form-wrap form-wrap-validation">
                            <input class="form-input" id="dateReturn" name="departure_date" type="text" data-time-picker="date">
                            <label class="form-label" for="dateReturn">Seleccionar fecha de vuelta</label>
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <label class="form-label-outside">Adultos</label>
                          <div class="form-wrap form-wrap-modern">
                            <input class="form-input input-append" id="adultCount" type="number" min="0" max="300" value="1" name="adults">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <label class="form-label-outside">Habitaciones</label>
                          <div class="form-wrap form-wrap-modern">
                            <input class="form-input input-append" id="roomCount" type="number" min="0" max="300" value="1" name="room_qty">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <label class="form-label-outside">Precio Mínimo</label>
                          <div class="form-wrap form-wrap-modern">
                            <input class="form-input" type="number" min="0" step="any" name="price_min" placeholder="Ej. 100">
                          </div>
                        </div>
                        <div class="col-sm-6">
                          <label class="form-label-outside">Precio Máximo</label>
                          <div class="form-wrap form-wrap-modern">
                            <input class="form-input" type="number" min="0" step="any" name="price_max" placeholder="Ej. 500">
                          </div>
                        </div>
                      </div>
                      <div class="form-wrap form-button">
                        <button class="button button-block button-secondary" type="submit">BUSCAR</button>
                      </div>
                      <?php
                      if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        $ap = new ApiController();
                        $api = $ap->ctrApiCoordenadas();
                      }
                      ?> 
                    </form>
                  </div>
                </div>
              </div>
            </div>

        </div>
      </section>