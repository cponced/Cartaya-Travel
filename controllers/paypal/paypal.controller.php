<?php



use PayPal\Api\Payer;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Amount;
use PayPal\Api\Transaction;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Payment;

class PaypalController {
    public function ctrPayPal() {
        
         $datos = $_POST;
        $precio = str_replace(',', '.', $datos['precio']);
        require 'config.php';

        $payer = new Payer();
        $payer->setPaymentMethod('paypal');

        $item = new Item();
        $item->setName('Mi producto')
            ->setCurrency('EUR')
            ->setQuantity(1)
            ->setPrice($precio);
        
        $itemList = new ItemList();
        $itemList->setItems(array($item));

        $amount = new Amount();
        $amount->setCurrency('EUR')
            ->setTotal($precio);

        $transaction = new Transaction();
        $transaction->setAmount($amount)
                    ->setItemList($itemList)
                    ->setDescription('RESERVA');

        $redirectUrls = new RedirectUrls();
        $redirectUrls->setReturnUrl(generarReturnUrl($datos))
                    ->setCancelUrl('http://localhost/site/controllers/paypal/cancel.php');

        $payment = new Payment();
        $payment->setIntent('sale')
                ->setPayer($payer)
                ->setRedirectUrls($redirectUrls)
                ->setTransactions(array($transaction));

        try {
            $payment->create($apiContext);
        } catch (Exception $ex) {
            // Manejo de errores
            exit(1);
        }

        $approvalUrl = $payment->getApprovalLink();

        echo "<script>window.location='{$approvalUrl}';</script>";

     }
    
}


function generarReturnUrl($datos) {
    if ($datos['tipo']=="vuelo") {
        $ingreso= new bookFlightsController();
        $ingresovuelo=$ingreso->ctrFlightReservationEntry($datos);
    }elseif ($datos['tipo']=="hotel") {
        $hotels = new bookHotelController();
        $hotels->ctrReservationEntry($datos);
    };
    return 'http://localhost/site/controllers/paypal/success.php';
}

?>
