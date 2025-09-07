<?php 
require_once "../controllers/datos.controller.php";
require_once "../models/datos.models.php";
echo "hola";
class AjaxUsuarios{
    
    public $cod_usuario;

    public function ajaxEditarUsuario(){
        $campo = "id";
        $valor = $this->cod_usuario;

        $editarUsuario = new AdminDatosController();
        $respuesta = $editarUsuario -> ctrObtenerModificarDatosUsuario($campo, $valor);

        echo json_encode($respuesta);
    }
}

if(isset($_POST["cod_usuario"])){
    $editar = new AjaxUsuarios();
    $editar -> cod_usuario = $_POST['cod_usuario'];
    $editar -> ajaxEditarUsuario();
}
?>