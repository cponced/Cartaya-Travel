<?php

//Todas las apis son proporcionadas por la pagina Rapidapi, es como una especia de 
// biblioteca que cuenta con miles de Apis.
class ApiController{

    //Aqui recibimos los datos y la latitud y longitud proporcionador por el usuario
    // para realizar una busqueda acorde a lo que necesita el usuario

    public function ctrApiBuscarHotel($latitude2,$longitude2, $datos){
        //Recogemos latitud y longitud
        $latitude = $latitude2; 
        $longitude = $longitude2;

        $adults = filter_var($datos['adults'], FILTER_SANITIZE_NUMBER_INT);
        $room_qty = filter_var($datos['room_qty'], FILTER_SANITIZE_NUMBER_INT);
        $destino = filter_var($datos['destino'], FILTER_SANITIZE_STRING);
        $departure_date_formatted = $datos['departure_date'];
        $arrival_date_formatted = $datos['arrival_date'];
        $_SESSION['checkout_date'] = $departure_date_formatted;
        $_SESSION['checkin_date'] =$arrival_date_formatted;

        $url = "https://booking-com.p.rapidapi.com/v2/hotels/search-by-coordinates?";
        $url .= "checkin_date=$arrival_date_formatted&room_number=$room_qty&checkout_date=$departure_date_formatted&latitude=$latitude&";
        $url .= "adults_number=$adults&units=metric&filter_by_currency=EUR&order_by=popularity&";
        $url .= "locale=es&longitude=$longitude&page_number=0&children_number=2&include_adjacency=true&children_ages=5%2C0";    

         $curl = curl_init();

         curl_setopt_array($curl, [
             CURLOPT_URL => "$url",
             CURLOPT_RETURNTRANSFER => true,
             CURLOPT_ENCODING => "",
             CURLOPT_MAXREDIRS => 10,
             CURLOPT_TIMEOUT => 30,
             CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
             CURLOPT_CUSTOMREQUEST => "GET",
             CURLOPT_HTTPHEADER => [
                "X-RapidAPI-Host: booking-com.p.rapidapi.com",
                "X-RapidAPI-Key: 4d6aacd7afmsh5e5743452569769p1748c1jsn7370797ea2aa"
            ],
        ]);
        
         $response = curl_exec($curl);
         $err = curl_error($curl);
        
         curl_close($curl);
        
         if ($err) {
             echo "cURL Error #:" . $err;
         } else {
            $_SESSION['hoteles'] = $response; 
           echo '<script>window.location.href = "verhoteles";</script>';
         }
} 
    // Le pasamos la fecha de ida y la fecha de vuelta acompañado de la id del hotel para tener informacion basica sobre el hotel
    public function hoteldetails($id){
            $checkout_date=$_SESSION['checkout_date'];
            $checkin_date=$_SESSION['checkin_date'];
            $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://booking-com.p.rapidapi.com/v2/hotels/details?currency=EUR&locale=es&checkout_date=$checkout_date&hotel_id=$id&checkin_date=$checkin_date",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
            "X-RapidAPI-Host: booking-com.p.rapidapi.com",
            "X-RapidAPI-Key: 4d6aacd7afmsh5e5743452569769p1748c1jsn7370797ea2aa"
            ],
        ]);

        $hoteldetails = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            $_SESSION['hoteldetails']=$hoteldetails;
        }
    }

    // Esta api es sobre todo para pagina de detalles, ya que en dicha pagina se muestra una informacion mas detallada del hotel.
    // Es simple, se le pasa una id, y esta api nos devuelve una descripcion mas detallada sobre el hotel
    public function DetallesHotel($id){
        $curl = curl_init();
          
          curl_setopt_array($curl, [
              CURLOPT_URL => "https://booking-com.p.rapidapi.com/v2/hotels/description?hotel_id=$id&locale=es",
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "GET",
              CURLOPT_HTTPHEADER => [
              "X-RapidAPI-Host: booking-com.p.rapidapi.com",
              "X-RapidAPI-Key: 4d6aacd7afmsh5e5743452569769p1748c1jsn7370797ea2aa"
              ],
          ]);
          
          $infohotel = curl_exec($curl);
          $err = curl_error($curl);
          
          curl_close($curl);
          
          if ($err) {
              echo "cURL Error #:" . $err;
          } else {
              $infohotel_array = json_decode($infohotel, true);
              $descripcion = $infohotel_array['description'];
              echo $descripcion;
          }
      }
      // Caso muy parecido al de los vuelos, para realizar una busqueda de hoteles en una ciudad, nos hace falta saber longitud y latitud.
      // El funcionamiento de esta api es recoger el nombre de la ciudad dado por el ususario, para asi mandar a la api de
      // busqueda de hoteles las coordenadas correspondientes de dicha ciudad por el usuario
    public function ctrApiCoordenadas(){
        $datos= $_POST;
    
        if (isset($datos['destino'])) {
            $ciudad = filter_var($datos['destino'], FILTER_SANITIZE_STRING);

            $url = "https://nominatim.openstreetmap.org/search?q=" . urlencode($ciudad) . "&format=json";
        
            $options = [
                'http' => [
                    'header' => "User-Agent: My-App\r\n"
                ]
            ];
            
            $context = stream_context_create($options);
            $response = file_get_contents($url, false, $context);
            
            $data = json_decode($response, true);
            
    
            if (!empty($data)) {
                $latitude2 = $data[0]["lat"];
                $longitude2 = $data[0]["lon"];
                $this->ctrApiBuscarHotel($latitude2,$longitude2, $datos);
            } 
        }
    }
    //La misma api de busqueda de hoteles nos porpocionaba unas imagenes, pero estas eran de muy poca resolucion, por lo que
    // tuve que buscar esta api, donde pasadole el id del hotel, nos devuelve una galeria extensa de imagenes y de buena calidad
    public function FotoHotelId($id){
        $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://booking-com.p.rapidapi.com/v1/hotels/photos?hotel_id=$id&locale=es",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => [
                    "X-RapidAPI-Host: booking-com.p.rapidapi.com",
                            "X-RapidAPI-Key: 4d6aacd7afmsh5e5743452569769p1748c1jsn7370797ea2aa"
                ],
            ]);

            $fotohotel = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                echo "cURL Error #:" . $err;
            } else {
                //echo $fotohotel; 
                $_SESSION['phohohotels']=$fotohotel;
            }
     }

    public function idhotel(){
        
        $id=$_POST['id'];
        $_SESSION['idhotel']= $id;
        echo '<script>window.location.href = "detalles";</script>';

    }

    //Api que nos devuelve comentarios de los clientes sobre el hotel
    public function reviewhotel($id){
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://booking-com.p.rapidapi.com/v1/hotels/reviews?locale=es&sort_type=SORT_MOST_RELEVANT&hotel_id=$id&customer_type=solo_traveller%2Creview_category_group_of_friends&language_filter=es",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
            "X-RapidAPI-Host: booking-com.p.rapidapi.com",
            "X-RapidAPI-Key: 4d6aacd7afmsh5e5743452569769p1748c1jsn7370797ea2aa"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            $_SESSION['review_hotel'] = $response;
        }
    }

    public function localitation_hotel($id){

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://booking-com.p.rapidapi.com/v1/hotels/map-markers?hotel_id=$id&locale=es",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
            "X-RapidAPI-Host: booking-com.p.rapidapi.com",
            "X-RapidAPI-Key: 4d6aacd7afmsh5e5743452569769p1748c1jsn7370797ea2aa"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
        $_SESSION['localitation'] = $response;
        }
}

}
?>