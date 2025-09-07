<?php
class IndexController{
        public function ctrMostrarDatosIndex(){
            // Lamamos al modelo como hacemos siempre, y ponemos entre los parentesis el nombre de la tabla
            $nuestrosservicios = IndexModels::mdlMostrarDatosIndex('nuestrosservicios'); 
            $redessociales = IndexModels::mdlMostrarDatosIndex('redessociales');
            $datosempresa = IndexModels::mdlMostrarDatosIndex('datosempresa');


            // En este caso como usamos el mismo codigo para varias secciones, haremos un array,para mostrar las diferentes resuestaws
        
            return array(
                'nuestrosservicios' => $nuestrosservicios,
                'redessociales' => $redessociales,
                'datosempresa' => $datosempresa,

            );
        }

    }
    
?>