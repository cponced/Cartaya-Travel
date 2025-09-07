              
                    <h4>Busca Tu Hotel</h4>
                    <form method="POST" action="" class="form-fix">
                      <div class="row row-10">
                        <div class="col-sm-12">
                          <label class="form-label-outside">Introduce el nombre de la ciudad</label>
                          <div class="form-wrap form-wrap-inline">
                            <input class="form-input" type="text" name="destino" placeholder="Ej. Madrid">
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <label class="form-label-outside">Fecha de Ida</label>
                          <div class="form-wrap form-wrap-validation">
                            <input class="form-input" id="dateDeparture" name="arrival_date" type="text" data-time-picker="date">
                            <label class="form-label" for="dateDeparture">Seleccionar fecha de ida</label>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <label class="form-label-outside">Fecha de Vuelta</label>
                          <div class="form-wrap form-wrap-validation">
                            <input class="form-input" id="dateReturn" name="departure_date" type="text" data-time-picker="date">
                            <label class="form-label" for="dateReturn">Seleccionar fecha de vuelta</label>
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <label class="form-label-outside">Adultos</label>
                          <div class="form-wrap form-wrap-modern">
                            <input class="form-input input-append" id="adultCount" type="number" min="0" max="300" value="1" name="adults">
                          </div>
                        </div>
                        <div class="col-sm-3">
                          <label class="form-label-outside">Habitaciones</label>
                          <div class="form-wrap form-wrap-modern">
                            <input class="form-input input-append" id="roomCount" type="number" min="0" max="300" value="1" name="room_qty">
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
