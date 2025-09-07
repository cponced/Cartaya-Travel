<?php
class ImageController{
    public function manejarImagen($tipo, $rutaImagenes, $imagen) {
        // Verificar si se ha enviado un archivo
        if(isset($imagen) && $imagen['error'] === UPLOAD_ERR_OK) {
            // Obtener información de la imagen
            $nombreImagen = $imagen['name'];
            $tipoImagen = $imagen['type'];
            $tamanoImagen = $imagen['size'];
            $tmpImagen = $imagen['tmp_name'];

            // Verificar si es una imagen válida (png o jpg) y su tamaño es menor a 2MB
            $permitidos = array("image/jpg", "image/jpeg", "image/png");
            $tamanoMaximo = 2 * 1024 * 1024; // 2MB en bytes

            if(in_array($tipoImagen, $permitidos) && $tamanoImagen <= $tamanoMaximo) {
                // Generar un nombre único para la imagen
                $nombreArchivo = uniqid($tipo) . "_" . $nombreImagen;
                // Mover la imagen a la carpeta de destino
                move_uploaded_file($tmpImagen, $rutaImagenes . $nombreArchivo);
                // Devolver la ruta de la imagen para guardarla en la base de datos
                return $nombreArchivo;
            } else {
                echo '<br><div class="custom-alert custom-alert-danger"><center>Error: La imagen debe ser en formato JPG o PNG y pesar menos de 2MB</center></div>';
            }
        } 
    }
}

?>