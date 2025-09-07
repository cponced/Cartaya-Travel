<?php
class OfertsController {

    public function ctrOferts() {
        $tabla = 'ofertas';
        $oferts = OfertsModels::mdlOferts($tabla);

        if (!$oferts) {
            // Si hay error mostramos una noticiacion
            echo '<br><div class="custom-alert custom-alert-danger"><center>Error al obtener las ofertas</center></div>';
        }

        return $oferts;
    }

    public function ctrShowOffers($id) {
        $tabla = 'ofertas';
        $oferts = OfertsModels::mdlShowOffers($tabla, $id);

        if (!$oferts) {
            echo '<br><div class="custom-alert custom-alert-danger"><center>Error al obtener la oferta con ID: ' . htmlspecialchars($id) . '</center></div>';
        }

        return $oferts;
    }

    public function ctrShowOffersIndex() {
        $tabla = 'ofertas';
        $oferts = OfertsModels::mdlShowOffersIndex($tabla);

        if (!$oferts) {
            echo '<br><div class="custom-alert custom-alert-danger"><center>Error al obtener las ofertas para la página principal</center></div>';
        }
        return $oferts;
    }
}
?>
