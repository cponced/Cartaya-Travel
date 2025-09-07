<?php
require 'vendor/autoload.php';

$apiContext = new \PayPal\Rest\ApiContext(
    new \PayPal\Auth\OAuthTokenCredential(
        'AdPpOwR0eIUNsOiK5sfjaGkUiYe8WGmJYwoUywQv0VHv-Ccd9T5PUYBQrToGuURZ6A_KM1fBFGqyHYNV',     // ClientID
        'EMmhWJm-ZMauWQ44XvGOb9YycpZHgNTugwPPzboDHiIOGKibtI9jZ--KDNaFG51LuiN1_8k67O-3l-Uo'  // ClientSecret
    )
);

$apiContext->setConfig(
    array(
        'mode' => 'sandbox', // 'sandbox' or 'live'
        'http.ConnectionTimeOut' => 30,
        'log.LogEnabled' => true,
        'log.FileName' => '../PayPal.log',
        'log.LogLevel' => 'FINE', // PLEASE USE `INFO` LEVEL FOR LOGGING IN LIVE ENVIRONMENTS
        'validation.level' => 'log'
    )
);
