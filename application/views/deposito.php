<?php
header("HTTP/1.1 200 OK");
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "---------------------------O metodo eh POST-------------------------";
    $urlValor = file_get_contents('php://input');
    $listaValor = json_decode($urlValor, true);

    $notification_id = $listaValor['notification_id'];
    $endereco = $listaValor['data']['address'];
    $valorRecebido = $listaValor['data']['amount_received'];
    $confirmacoes = $listaValor['data']['confirmations'];

    echo "\n Id-Notificacoes: " . $notification_id;
    echo "\n Endereco: " .$endereco;
    echo "\n Valor recebido: " .$valorRecebido;
    echo "\n Confirmacoes: " .$confirmacoes;

//--------------------------------------Conversao para metical-----------------------------------------


    error_reporting(0);
    ini_set('display_errors', 0);
    $urlbtc = "https://www.bitstamp.net/api/ticker/";
    $fgcbtc = file_get_contents($urlbtc);
    $jsonbtc = json_decode($fgcbtc, true);
    $pricebtc = $jsonbtc["last"];

    
    //echo "\n Valor a enviar: " .$valorEnvio;

//-----------------------------------------------Taxas---------------------------------------------------

    if ($valorRecebido >= 0.002) {
        $valorRecebido = $valorRecebido - ($valorRecebido * 0.07)
        $valorEnvio = $pricebtc * $valorRecebido * 74.3;

        require_once('includes/Transaction.php');
        $MpesaTest = new Transaction();
        $valorEnvio = floatval($valorEnvio);
        $rlst = $MpesaTest->b2c($valorEnvio, '258840166268','T12344C', '11114');
    }

//-----------------------------------------------Mpesa B2C-----------------------------------------------


}  


}

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo "---------------------------O metodo eh GET-------------------------\n"; 
    
    require_once('includes/Transaction.php');
    $MpesaTest = new Transaction();
    $valorEnvio = '9200';
    $valorEnvio = floatval($valorEnvio);
    $rlst = $MpesaTest->b2c($valorEnvio, '258840166268','T12344C', '11114');
}  
?>
------------------------------------------------------------------------------------



