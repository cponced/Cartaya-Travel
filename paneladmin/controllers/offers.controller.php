<?php

class OffersController {
    private function manejarImagen($rutaImagenes, $imagen) {
        // Verificar si la carpeta de destino existe, si no, crearla
        if (!is_dir($rutaImagenes)) {
            mkdir($rutaImagenes, 0777, true);
        }
    
        // Verificar si se ha enviado un archivo
        if (isset($imagen) && $imagen['error'] === UPLOAD_ERR_OK) {
            // Obtener información de la imagen
            $nombreImagen = $imagen['name'];
            $tipoImagen = $imagen['type'];
            $tamanoImagen = $imagen['size'];
            $tmpImagen = $imagen['tmp_name'];
    
            // Verificar si es una imagen válida (png o jpg) y su tamaño es menor a 2MB
            $permitidos = array("image/jpg", "image/jpeg", "image/png");
            $tamanoMaximo = 2 * 1024 * 1024; // 2MB en bytes
    
            if (in_array($tipoImagen, $permitidos) && $tamanoImagen <= $tamanoMaximo) {
                // Generar un nombre único para la imagen
                $nombreArchivo = uniqid("oferta") . "_" . basename($nombreImagen);
                // Mover la imagen a la carpeta de destino
                if (move_uploaded_file($tmpImagen, $rutaImagenes . $nombreArchivo)) {
                    // Devolver el nombre de la imagen para guardarla en la base de datos
                    return $nombreArchivo;
                } else {
                    echo '<br><div class="alert alert-danger"><center>Error: No se pudo mover el archivo a la carpeta de destino.</center></div>';
                    return false;
                }
            } else {
                echo '<br><div class="alert alert-danger"><center>Error: La imagen debe ser en formato JPG o PNG y pesar menos de 2MB.</center></div>';
                return false;
            }
        } else {
            // Si no se envió ninguna imagen, devolver false
            return false;
        }
    }
    

    public function ctrRegistroOffers() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tabla = "ofertas";
            $rutaImagenes = "../images/ofertas_viajes/";
    
            $titulo = filter_var($_POST["titulo"], FILTER_SANITIZE_STRING);
            $descripcion = filter_var($_POST["descripcion"], FILTER_SANITIZE_STRING);
            $precio = filter_var($_POST["precio"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            $numperson = filter_var($_POST["num_personas"], FILTER_SANITIZE_NUMBER_INT);
            $fechasalida = filter_var($_POST["fecha_llegada"], FILTER_SANITIZE_STRING);
            $fechallegada = filter_var($_POST["fecha_salida"], FILTER_SANITIZE_STRING);
            
            $rutaImagenBD = null; // Inicializar la ruta de la imagen como nula
    
            // Verificar si se ha subido una imagen
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $imagen = $_FILES['imagen'];
                $rutaImagenBD = $this->manejarImagen($rutaImagenes, $imagen); // Manejar la carga de la imagen
    
                if ($rutaImagenBD === false) {
                    // Manejar el error de carga de imagen aquí
                    return;
                }
            }
    
            $registro = OffersModels::mdlRegistroOffers($tabla, $titulo, $descripcion, $rutaImagenBD, $precio, $numperson,$fechasalida ,$fechallegada);
    
            if ($registro) {
                echo '<br><div class="alert alert-success"><center>Oferta registrada exitosamente.</center></div>';
            } else {
                echo '<br><div class="alert alert-danger"><center>Error al registrar la oferta. Por favor, intenta de nuevo.</center></div>';
            }
    
            // Redireccionar o recargar la página para evitar reenvíos de formulario

        }
    }
    

    static public function ctrSacardatosUsuario(){
        $id = $_SESSION['id'];
        $tabla = 'usuarios';
        $datos = ModeloUsuario::mdlSacarDatosUsuario($id,$tabla);
        return $datos;
    }
}  
?>