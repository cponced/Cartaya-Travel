<?php

//Todas las apis son proporcionadas por la pagina Rapidapi, es como una especia de 
// biblioteca que cuenta con miles de Apis.
class ApiControllerVuelo{

    //Para la busqueda de vuelos, en realidad no buscamos por nombres, buscamos por codigos, entonces para hacer la experiencia
    // del usuario mas comoda, con esta api le pasamos el nombre de la ciudad, y nos devuelve el codigo correspondiente
public function ctrCodeFlight(){
    $curl = curl_init();

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $datos = $_POST;
        $codeCityArray=[];
        
    for ($i=1; $i < 3; $i++) { 
        $city = filter_var($datos['city'.$i], FILTER_SANITIZE_STRING);    
       // echo $city;
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://booking-com15.p.rapidapi.com/api/v1/flights/searchDestination?query=$city",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10, 
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "X-RapidAPI-Host: booking-com15.p.rapidapi.com",
                "X-RapidAPI-Key: 060dce10bbmshd055b7b71fac19bp133620jsn17f63eedca6c"
            ],
        ]);
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {

            $code= json_decode($response, true);
           $codeCity = $code['data'][0]['id'];
           $codeCityArray[] = $codeCity;
        }       
    }
    $this->ctrSearchflight($datos,$codeCityArray);
    }

}

    // Aqui recibimos un array con los codigos de amabas ciudades, y acompañado de los parametros propocionados por el usuario
    // realizamos la busqueda, esta api nos devuelve una lista de vuelos, esta dependera de los parametros recibidos por el ususario
public function ctrSearchflight($datos,$codeCityArray){
    $_SESSION['numbersadults'] = $_POST['adults'];
    $adults = $datos['adults'];
    $children = $datos['children'];
    $fromId = $codeCityArray[0];
    $toId = $codeCityArray[1];
    $arrival_date_formatted = $datos['departDate'];
    $departure_date_formatted = $datos['returnDate'];
    
    $url = "https://booking-com15.p.rapidapi.com/api/v1/flights/searchFlights?";
    $url .= "fromId=$fromId&toId=$toId&departDate=$arrival_date_formatted&returnDate=$departure_date_formatted";
    $url .= "&pageNo=1&adults=$adults&children=$children%2C17&sort=CHEAPEST&currency_code=EUR";    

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
            "x-rapidapi-host: booking-com15.p.rapidapi.com",
            "x-rapidapi-key: 060dce10bbmshd055b7b71fac19bp133620jsn17f63eedca6c"
        ],
    ]);
    
    $response = curl_exec($curl);
    $err = curl_error($curl);
    
    curl_close($curl);
    
    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        $_SESSION['listflight'] = $response;
        echo '<script>window.location.href = "vervuelos";</script>';
    }
}
}
?>