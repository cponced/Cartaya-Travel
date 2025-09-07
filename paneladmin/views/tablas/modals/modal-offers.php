<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
        <div class="modal-header">
            <center>
                <img src="../images/logos/logo-largo.png" alt="" style="width:50%;" class="justify-content-center">
            </center>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form id="offerForm" method="POST" action="" class="form-fix" style="width: 100%;" enctype="multipart/form-data">
                <div class="row">
                    <!-- Primera columna -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="titulo">Titulo</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Introduce tu titulo" required>
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripcion</label>
                            <input type="text" class="form-control" id="descripcion" name="descripcion" placeholder="Introduce tu descripcion" required>
                        </div>
                        <div class="form-group">
                            <label for="precio">Precio</label>
                            <input type="text" class="form-control" id="precio" name="precio" placeholder="Introduce tu precio" required>
                        </div>
                        <div class="form-group">
                            <label for="imagen">Subir imagen</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" required>
                        </div>
                        <div class="form-group">
                            <label for="num_personas">Número de personas</label>
                            <input type="number" class="form-control" id="num_personas" name="num_personas" min="1" max="100" required>
                        </div>
                        <div class="form-group">
                                <label for="fecha_llegada">Fecha de llegada</label>
                                <input class="form-control" id="fecha_llegada" name="fecha_llegada" type="date" required>
                            </div>
                            <div class="form-group">
                                <label for="fecha_salida">Fecha de salida</label>
                                <input class="form-control" id="fecha_salida" name="fecha_salida" type="date" required>
                            </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Añadir nueva oferta</button>
                <?php
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $registerOffers = new OffersController();
                        $registerOff = $registerOffers->ctrRegistroOffers();
                    }
                ?>
            </form>
        </div>
    </div>
</div>

