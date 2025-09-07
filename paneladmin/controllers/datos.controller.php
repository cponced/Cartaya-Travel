<?php

Class AdminDatosController{
    //Mostramos los datos de los usuarios
    public function ctrMostrarDatosAdmin(){
        $usuarios=AdminDatosModels::mdlMostrarDatosAdmin('usuarios'); 
        $ofertas=AdminDatosModels::mdlMostrarDatosAdmin('ofertas'); 
        return array(
            'usuarios'=>$usuarios,
            'ofertas'=>$ofertas,
        );
    }

    // Mostramos los datos de las reservas
    public function ctrMostrarDatosAdminReserva(){
        $reservas_hoteles=AdminDatosModels::mdlMostrarDatosAdminReserva('reserva_hoteles'); 
        $reservas_vuelos=AdminDatosModels::mdlMostrarDatosAdminReserva('reservas_vuelos'); 
        $reservas_ofertas=AdminDatosModels::mdlMostrarDatosAdminReserva('ofertas'); 
        return array(
            'reserva_hoteles'=> $reservas_hoteles,
            'reservas_vuelos' => $reservas_vuelos,
            'reservas_ofertas' => $reservas_ofertas,
        );
    }

    public function ctrContarDatosAdminUsuarios(){
        $usuarioscont=AdminDatosModels::mdlContarDatosAdminUsuarios('usuarios');
        return $usuarioscont;
        
    }

    public function ctrContarDatosAdminUsuariosSemanas(){
        $usuarioscontsem = AdminDatosModels::mdlContarDatosAdminUsuariosSemanas('usuarios');
        return $usuarioscontsem;
    }
    
    // public function ctrEliminarDatosAdminUsuario($id){
    //     $resultado = AdminDatosModels::mdlEliminarDatosAdminUsuario($id);
    
    //      if ($resultado) {
    //         echo '<script>window.location="admin";</script>';
    //      } else {
    //          echo "Error al eliminar la categoría";
    //      }
    // }

    public function ctrEliminarDatosOferta($id){
        $resultado = AdminDatosModels::mdlEliminarDatosOferta($id);
    
         if ($resultado) {
            echo '<script>window.location="admin";</script>';
         } else {
             echo "Error al eliminar la categoría";
         }
    }

    public function ctrEliminarDatosReservas($id){
        $resultado = AdminDatosModels::mdlEliminarDatosReservas($id);
    
         if ($resultado) {
            echo '<script>window.location="admin";</script>';
         } else {
             echo "Error al eliminar la categoría";
         }
    }

    public function ctrObtenerModificarDatosUsuario($campo, $id){
        $tabla = "usuarios";
        $resultado = AdminDatosModels::ctrObtenerModificarDatosUsuario($campo, $id, $tabla);
        return $resultado;
    }

    public function ctrContarDatosReservaVuelo() {
        // Llama al método del modelo para contar los datos de reserva de vuelo
        $flightscont = AdminDatosModels::mdlContarDatosReserva('reservas');
        return $flightscont;
    }
    

}

?>