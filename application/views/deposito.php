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

    
    $taxa = $valorRecebido - ($valorRecebido * 0.08);
    $valorEnvio = $pricebtc * $taxa * 74.6;
    $valorEnvio = $valorEnvio - $taxa;
    echo "\n Valor a enviar: " .$valorEnvio;
    echo "\n Taxa: " .$taxa;


//-----------------------------------------------Taxas---------------------------------------------------

    $query = $this->db->get_where('cadusuario', array('enderecoBlockIo' => $endereco));

    foreach ($query->result() as $value) 
        $telefone = $value->telefone;
        $email = $value->email;
   
    $date = date("Y-m-d H:i:s");
    $data['email'] = $email;
    $data['valormzn'] = $valorEnvio;
    $data['valorbtc'] = $valorRecebido;
    $data['telefone'] = $telefone;
    $data['endereco'] = $endereco;
    $data['confirmacoes'] = $confirmacoes;
    $data['data'] = $date;

    $this->db->insert('venda', $data);

    $valorMinimo = (0.002);
    $conf = intval(3);
    if ($valorRecebido >= $valorMinimo){
        if ($confirmacoes == 3) {
            require_once('includes/Transaction.php');
            $MpesaTest = new Transaction();
            $valorEnvio = floatval($valorEnvio).round($valorEnvio,2);
            $rlst = $MpesaTest->b2c($valorEnvio, '258'.$telefone,'T12344C', '11114');
        }
    }



//-----------------------------------------------Mpesa B2C-----------------------------------------------


}  




if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo "---------------------------O metodo eh GET-------------------------\n"; 

}  

?>
------------------------------------------------------------------------------------



