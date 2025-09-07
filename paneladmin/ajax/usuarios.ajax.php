<?php 
require_once "../controllers/datos.controller.php";
require_once "../models/datos.models.php";

class AjaxUsuarios {
    public $cod_usuario;

    public function ajaxEditarUsuario() {
        $campo = "id";
        $valor = $this->cod_usuario;

        $editarUsuario = new AdminDatosController();
        $respuesta = $editarUsuario->ctrObtenerModificarDatosUsuario($campo, $valor);

        if ($respuesta) {
            echo json_encode($respuesta);
        } else {
            echo json_encode(array("error" => "No se encontró el usuario"));
        }
    }
}

if (isset($_POST["cod_usuario"])) {
    $editar = new AjaxUsuarios();
    $editar->cod_usuario = $_POST["cod_usuario"];
    $editar->ajaxEditarUsuario();
} else {
    echo json_encode(array("error" => "No se recibió el cod_usuario"));
}
?>
