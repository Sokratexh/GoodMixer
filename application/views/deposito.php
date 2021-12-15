<?php
header("HTTP/1.1 200 OK");
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    echo "---------------------------O metodo eh POST-------------------------";
    $urlValor = file_get_contents('php://input');
    $listaValor = json_decode($urlValor, true);

    /*
    $notification_id = $listaValor['notification_id'];
    $endereco = $listaValor['data']['address'];
    $valorRecebido = $listaValor['data']['amount_received'];
    $confirmacoes = $listaValor['data']['confirmations'];

    echo "\n Id-Notificacoes: " . $notification_id;
    echo "\n Endereco: " .$endereco;
    echo "\n Valor recebido: " .$valorRecebido;
    echo "\n Confirmacoes: " .$confirmacoes;
    */

    $conta_id = $listaValor['accountId'];
    $valorRecebido = $listaValor['amount'];
    $referencia = $listaValor['reference'];
    $moeda = $listaValor['currency'];
    $txId = $listaValor['txId'];
    $blockHeight = $listaValor['blockHeight'];
    $blockhash = $listaValor['blockHash'];
    $from = $listaValor['from'];
    $endereco = $listaValor['to'];
    $dataEnvio = $listaValor['date'];

    echo "\n Id-Conta: " . $conta_id;
    echo "\n Valor recebido: " .$valorRecebido;
    echo "\n referencia: " .$referencia;
    echo "\n Moeda: " .$moeda;
    echo "\n txId: " .$txId;
    echo "\n Endereco: " .$endereco;
    echo "\n Data: " .$dataEnvio;

//--------------------------------------Conversao para metical-----------------------------------------


    error_reporting(0);
    ini_set('display_errors', 0);
    $urlbtc = "https://www.bitstamp.net/api/ticker/";
    $fgcbtc = file_get_contents($urlbtc);
    $jsonbtc = json_decode($fgcbtc, true);
    $pricebtc = $jsonbtc["last"];

    
   // $taxa = $valorRecebido - ($valorRecebido * 0.07);
    $taxa = $valorRecebido - 0.0002; // $taxa = amout received menos a taxa de 0.0002.
    $valorEnvio = $pricebtc * $taxa * 65;
   // $valorEnvio = $valorEnvio - $taxa;
    echo "\n Valor a enviar em metical: " .$valorEnvio;
    echo "\n valor a enviar em btc: " .$taxa;


//-----------------------------------------------Taxas---------------------------------------------------

    $query = $this->db->get_where('cadusuario', array('enderecoBlockIo' => $endereco));

    foreach ($query->result() as $value) 
        $telefone = $value->telefone;
        $email = $value->email;

    $date = date("Y-m-d H:i:s");
    $data['conta_id'] = $conta_id;
    $data['email'] = $email;
    $data['valormzn'] = $valorEnvio;
    $data['valorbtc'] = $valorRecebido;
    $data['telefone'] = $telefone;
    $data['endereco'] = $endereco;
    $data['referencia'] = $referencia;
    $data['moeda'] = $moeda;
    $data['txId'] = $txId;
    $data['blockHeight'] = $blockHeight;
    $data['blockHash'] = $blockhash;
    $data['Rec_doEndereco'] = $from;
    $data['dataEnvio'] = $dataEnvio;
    $data['data'] = $date;

    $this->db->insert('venda', $data);
/*
    $valorMinimo = (0.001);
    $conf = intval(3);
    if ($valorRecebido >= $valorMinimo){
        if ($confirmacoes == 3) {
            require_once('includes/Transaction.php');
            $MpesaTest = new Transaction();
            $valorEnvio = floatval($valorEnvio).round($valorEnvio,2);
            $rlst = $MpesaTest->b2c($valorEnvio, '258'.$telefone,'T12344C', '11114');

            $response_data = json_decode($rlst);
            print_r($response_data);
            $user_data = $response_data->output_ThirdPartyReference;

            $stdInstance = json_decode($rlst);
            echo "<p>Resultado: ". $stdInstance->output_ResponseCode . PHP_EOL;
            $idTransacao = $stdInstance->output_TransactionID;
            $descricaoResposta = $stdInstance->output_ResponseDesc;
            $resultado = $stdInstance->output_ResponseCode;

            $date = date("Y-m-d H:i:s");
            $data['email'] = $email;;
            $data['telefone'] = $telefone;
            $data['valormzn'] = $valormzn;
            $data['codigo_resposta'] = $resultado;
            $data['descricao_resposta'] = $descricaoResposta;
            $data['id_transacao'] = $idTransacao;
            $data['data'] = $date;

            $this->db->insert('mpesaresp_b2c', $data);
        }
    }
*/


//-----------------------------------------------Mpesa B2C-----------------------------------------------


}  




if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    echo "---------------------------O metodo eh GET-------------------------\n"; 

}  

?>
------------------------------------------------------------------------------------



