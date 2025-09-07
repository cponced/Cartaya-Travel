<?php
class UsuarioController {
    public function ctrIngresoUsuario(){
        if(isset($_POST["usuario"])){
            //Validamos los datos recogidos por POST
            if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["usuario"]) &&
            preg_match('/^[a-zA-Z0-9]+$/', $_POST['password'])) {

                $tabla="usuarios";
                $campo="usuario";
                $valor=$_POST["usuario"];

                // Enviamos los datos al modelo
                $respuesta= ModeloUsuario::mdlIniciarSesion($tabla,$campo,$valor);
                //var_dump($respuesta);

                //Recogemos el rol del usuario, y en caso de que sea admin 
                //lo enviamos directamente al panel administrativo

                if($respuesta["rol"]=="Admin"){      
                    //Guardamos en sesiones datos que mas adelante nos pueden servir     
                    $_SESSION["usuario"] = $_POST['usuario'];
                    $_SESSION["id"]=$respuesta["cod_usuario"];
                    $_SESSION["rol"]= $respuesta["rol"];
                    echo '<script>window.location="paneladmin";</script>';
                    } else {
                    if($respuesta["usuario"]==$_POST["usuario"] && $respuesta["password"]==$_POST["password"]){
                        //Lo mismo, guardamos en sesiones los datos que nos pueden llegar a servir en otro momento
                        $_SESSION["usuario"]=$valor;
                        $_SESSION["id"]=$respuesta["cod_usuario"];
                        $_SESSION["rol"]= $respuesta["rol"];
                        echo '<script>window.location="index";</script>';
                    } else {
                        echo '<br><div class="custom-alert custom-alert-danger">Error en el login, vuelve a intentarlo</div>';             
                    }
                }
                
            }
        }
    }
    // Este metodo controla el registro del usuario
    public function ctrRegistroUsuario() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tabla = "usuarios";
            $rutaImagenes = "images/userperfil/";
            $tipo="perfil";
    
            // Manejar la carga de la imagen
            $image = new ImageController();
            $rutaImagenBD = $image->manejarImagen($tipo, $rutaImagenes, $_FILES['imagen']);
    
            if ($rutaImagenBD === false) {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Error al cargar la imagen</center></div>';
                return;
            }
    
            // Sanitizar los datos
            $usuario = filter_var($_POST["usuario"], FILTER_SANITIZE_STRING);
            $dni = filter_var($_POST["dni"], FILTER_SANITIZE_STRING);
            $direccion = filter_var($_POST["direccion"], FILTER_SANITIZE_STRING);
            $pass = filter_var($_POST["password"], FILTER_SANITIZE_STRING);
            $pass2 = filter_var($_POST["password2"], FILTER_SANITIZE_STRING);
            $nombre = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $telefono = filter_var($_POST["telefono"], FILTER_SANITIZE_NUMBER_INT);
            $pais = filter_var($_POST["pais"], FILTER_SANITIZE_STRING);
            $fecha_nacimiento = filter_var($_POST["fecha_nacimiento"], FILTER_SANITIZE_STRING);
    
            if (empty($usuario) || empty($dni) || empty($direccion) || empty($pass) || empty($pass2) || empty($email) || empty($telefono) || empty($pais) || empty($fecha_nacimiento)) {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Rellene los campos vacíos</center></div>';
                return;
            }
    
            // Validar el formato del correo electrónico, aunque ya lo hacemos en html
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Correo electrónico no válido</center></div>';
                return;
            }
    
            // Verificar que las contraseñas coincidan
            if ($pass !== $pass2) {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Las contraseñas no coinciden</center></div>';
                return;
            }
    
            // Llamar al método en el modelo para registrar el usuario
            $registro = ModeloUsuario::mdlRegistroUsuario($tabla, $usuario, $dni, $direccion, $pass, $nombre, $email, $telefono, $pais, $fecha_nacimiento, $rutaImagenBD);
    
            if ($registro == 'SI') {
                echo '<br><div class="custom-alert custom-alert-success"><center>Registro Exitoso <a href="index">Volver al inicio</a></center></div>';
            } else {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Registro Fallido</center></div>';
            }
        }
    }
    

    
    static public function ctrSacardatosUsuario(){
        if (isset($_SESSION['id'])) {
            $id = $_SESSION['id'];
            $tabla = 'usuarios';
            $datos = ModeloUsuario::mdlSacarDatosUsuario($id,$tabla);
            if ($datos) {
                return $datos;
            } else {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Error al obtener los datos del usuario</center></div>';
            }
        } else {
            echo '<br><div class="custom-alert custom-alert-danger"><center>No hay usuario identificado en la sesión</center></div>';
        }
    }

    public function ctrModifyUser() {
        $tabla = 'usuarios';
        $id = $_SESSION['id'];
    
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = filter_input_array(INPUT_POST, [
                'dni' => FILTER_SANITIZE_STRING,
                'nombre' => FILTER_SANITIZE_STRING,
                'email' => FILTER_VALIDATE_EMAIL,
                'fecha_nacimiento' => FILTER_SANITIZE_STRING,
                'telefono' => FILTER_SANITIZE_STRING,
                'pais' => FILTER_SANITIZE_STRING,
                'direccion' => FILTER_SANITIZE_STRING,
            ]);
    
            // Verificar que los campos requeridos no están vacíos
            if (!$datos['email'] || !$datos['dni'] || !$datos['nombre'] || !$datos['fecha_nacimiento'] || !$datos['telefono'] || !$datos['pais'] || !$datos['direccion']) {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Por favor, complete todos los campos requeridos.</center></div>';
                return;
            }
    
            // Verificar si se subió una imagen
            $rutaImagenBD = null;
            if (!empty($_FILES['imagen']['name'])) {
                // Ruta donde se guardarán las imágenes de perfil
                $rutaImagenes = "images/userperfil/";
                $tipo = "perfil";
    
                // Función para manejar la carga de la imagen
                $image = new ImageController();
                $rutaImagenBD = $image->manejarImagen($tipo, $rutaImagenes, $_FILES['imagen']);
    
                if ($rutaImagenBD === false) {
                    echo '<br><div class="custom-alert custom-alert-danger"><center>Error al cargar la imagen</center></div>';
                    return;
                }
            }
    
            if (!$datos['email']) {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Error: El email proporcionado no es válido.</center></div>';
                return;
            }
    
            $dni = $datos['dni'];
            $nombre = $datos['nombre'];
            $email = $datos['email'];
            $fecha_nacimiento = $datos['fecha_nacimiento'];
            $telefono = $datos['telefono'];
            $pais = $datos['pais'];
            $direccion = $datos['direccion'];
    
            // Llamar a la función para modificar los datos del usuario
            $resultado = ModeloUsuario::mdlModificarUsuario($tabla, $rutaImagenBD, $id, $dni, $nombre, $email, $fecha_nacimiento, $telefono, $pais, $direccion);
    
            if ($resultado) {
                echo '<br><div class="custom-alert custom-alert-success"><center>La modificación fue realizada con éxito</center></div>';
            } else {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Error al modificar los datos de perfil</center></div>';
            }
        }
    }
    
    public function ctrCompletarReserva(){
        if(isset($_POST["usuario"])){
            //VALIDAMOS LOS VALORES REGOCIDOS POR POST
            if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["usuario"]) &&
            preg_match('/^[a-zA-Z0-9]+$/', $_POST['password'])) {

                $tabla="usuarios";
                $campo="usuario";
                $valor=$_POST["usuario"];

                // ENVIAMOS LOS DATOS AL MODELO
                $respuesta= ModeloUsuario::mdlIniciarSesion($tabla,$campo,$valor);
                //var_dump($respuesta);

                // RECOGEMOS EL ROL DEVUELTO POR $RESPUESTA Y EN CASO DE QUE SEA ADMIN, SALDRA UNA VENTANA EMERGENTE
                // DONDE PODREMOS ELEGIR SI IR AL PANEL O NO
                    if($respuesta["usuario"]==$_POST["usuario"] && $respuesta["password"]==$_POST["password"]){
                        // METEMOS EL NOMBRE DEL USUARIO Y LA ID EN SESIONES, PARA ASI PORDER FACILITARNOS 
                        // ALGUNOS MOVIMIENTOS.
                        $_SESSION["usuario"]=$valor;
                        $_SESSION["id"]=$respuesta["cod_usuario"];
                        echo '<script>window.location="completarreserva";</script>';
                    } else {
                        echo '<br><div class="alert alert-danger">Error en el login, vuelve a intentarlo</div>';             
                    }
                }
                

            }
        }
}  
?>