<?php

class UsuarioController {
    public function ctrIngresoUsuario(){
        
        //echo $_POST["usuario"];
        if(isset($_POST["usuario"])){
            if(preg_match('/^[a-zA-Z0-9]+$/', $_POST["usuario"]) &&
            preg_match('/^[a-zA-Z0-9]+$/', $_POST['password'])) {

                $tabla="usuarios";
                $campo="usuario";
                $valor=$_POST["usuario"];

                $respuesta= ModeloUsuario::mdlIniciarSesion($tabla,$campo,$valor);
                //var_dump($respuesta);

                if($respuesta["rol"]=="Admin"){
                    echo  "<script>
                            Swal.fire({
                                icon: 'success',
                                title: '¡Bienvenido Administrador!',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Ir al Panel',
                                cancelButtonText: 'Cerrar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Redirigir a la página de Usuarios
                                    window.location = 'paneladmin';
                                }
                            });
                        </script>";

                    $_SESSION["usuario"] = $_POST['usuario'];

                    echo $respuesta["rol"];
                } else {
                    if($respuesta["usuario"]==$_POST["usuario"] && $respuesta["password"]==$_POST["password"]){
                        $_SESSION["usuario"]=$valor;
                        $_SESSION["id"]=$respuesta["cod_usuario"];
                        echo '<script>window.location="index";</script>';
                    } else {
                        echo '<br><div class="alert alert-danger">Error en el login, vuelve a intentarlo</div>';             
                    }
                }
                

            }
        }
    }


    static public function  ctrRegistroUsuario(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tabla="usuarios";          

            $usuario = filter_var($_POST["usuario"], FILTER_SANITIZE_STRING);
            $pass = filter_var($_POST["password"], FILTER_SANITIZE_STRING);
            $pass2 = filter_var($_POST["password2"], FILTER_SANITIZE_STRING);
            $nombre = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $telefono = filter_var($_POST["telefono"], FILTER_SANITIZE_NUMBER_INT);
            $pais = $_POST["pais"];
            $fecha_nacimiento = $_POST["fecha_nacimiento"];

            // echo $usuario."<br>";
            // echo $pass."<br>";
            // echo $nombre."<br>";
            // echo $email."<br>";
            // echo $telefono."<br>";
            // echo $pais."<br>";
            // echo $fecha_nacimiento."<br>";

    
            // if (empty($usuario) || empty($pass) || empty($pass2) || empty($email) || empty($telefono) || empty($pais) || empty($fecha_nacimiento)) {
            //     echo '<script>RegistroCorrecto();</script>';
            //     return;
            // }
    
           $registro = ModeloUsuario::mdlRegistroUsuario($tabla, $usuario, $pass, $nombre, $email, $telefono, $pais, $fecha_nacimiento);

            if($registro == 'SI'){
                echo '<script>RegistroCorrecto();</script>';
            } else {
                echo '<script>RegistroRepetido();</script>';
            }
        }
    }

    static public function ctrSacardatosUsuario(){
        $id = $_SESSION['id'];
        $tabla = 'usuarios';
        $datos = ModeloUsuario::mdlSacarDatosUsuario($id,$tabla);
        return $datos;
    }

    public function ctrEliminarDatosUsuario($id){
        $resultado = ModeloUsuario::mdlliminarDatosUsuario($id);
    
         if ($resultado) {
            echo '<script>window.location="admin";</script>';

         } else {
             echo "Error al eliminar la categoría";
         }
    }
}  
?>