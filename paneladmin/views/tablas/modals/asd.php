
            <form method="POST" action="" class="form-fix" style="width: 100%;" enctype="multipart/form-data">
                <div class="row">
                    <!-- Primera columna -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="titulo">Titulo de la oferta</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Introduce un titulo" required="" autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label for="descripcion">Descripcion</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="5" placeholder="Escribe la descripción de la oferta aquí..." required autocomplete="off"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="precio">Precio</label>
                            <input type="text" class="form-control" id="precio" name="precio" placeholder="Introduce un precio" required="" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="imagen">Imagen</label>
                            <input type="file" class="form-control" id="imagen" name="imagen" required="" autocomplete="off">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Añadir nueva oferta</button>
                <?php
                        $register = new OffersController();
                        $registro = $register->ctrRegistroOffers();
                    ?>
            </form>
