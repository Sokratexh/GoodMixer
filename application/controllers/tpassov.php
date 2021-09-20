<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tpassov extends CI_Controller {

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     * 	- or -
     * 		http://example.com/index.php/welcome/index
     * 	- or -
     * Since this controller is set as the default controller in
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see https://codeigniter.com/user_guide/general/urls.html
     */
    public function verificar_sessao() {
      if ($this->session->userdata('logado') == false) {
        redirect('login');
      }
    }

    public function index() {
      $this->verificar_sessao();
      $this->load->view('includes/header');
      $this->load->view('includes/navBarlogout');
      $this->load->view('tpassov');
    }

//------------------------------------------Gravar pedido MZN-BTC-------------------------------------------

    public function enviarCompra(){
      $_SESSION['ultimopasso'] = $_POST;
      $dataCompra = date("Y-m-d H:i:s");
      $data['valormzn'] = $_SESSION['formularioVenda']['metical'];
      $data['valorbtc']= $_SESSION['formularioVenda']['valor'];
      $data['endereco']= $_SESSION['formularioVenda']['address'];
      $data['telefone'] = $_SESSION['ultimopasso']['telefone'];
      $data['email'] = $_SESSION['loginpasso']['email'];
      $data['dataCompra'] = $dataCompra;

      $this->db->insert('ultimocadcompra', $data);
      $this->mpesaC2B();
      //$this->enviarC();


    }
    public function mpesaC2B(){
      $valormzn = $_SESSION['formularioVenda']['metical'];
      $telefone = $_SESSION['ultimopasso']['telefone'];
      $valorbtc = $_SESSION['formularioVenda']['valor'];
      $stelefone = strval($telefone);

      include("mpesa/Transaction.php"); 

      $MpesaTest = new Transaction();
      $Rsl = $MpesaTest->c2b($valormzn, '258'.$stelefone,'T12344C', '11114');

      $response_data = json_decode($Rsl);
      print_r($response_data);
      $user_data = $response_data->output_ThirdPartyReference;


      $stdInstance = json_decode($Rsl);
      echo "<p>Resultado: ". $stdInstance->output_ResponseCode . PHP_EOL;
      $idTransacao = $stdInstance->output_TransactionID;
      $descricaoResposta = $stdInstance->output_ResponseDesc;
      $resultado = $stdInstance->output_ResponseCode;
      $valorSucesso = "INS-0";

//------------------------------------------Gravar Resposta Mpesa------------------------------------------
      $date = date("Y-m-d H:i:s");
      $data['email'] = $_SESSION['loginpasso']['email'];
      $data['telefone'] = $telefone;
      $data['valormzn'] = $valormzn;
      $data['codigo_resposta'] = $resultado;
      $data['descricao_resposta'] = $descricaoResposta;
      $data['id_transacao'] = $idTransacao;
      $data['data'] = $date;

      $this->db->insert('mpesaresp', $data);

//------------------------------------------------Enviar BTC-----------------------------------------------
      if (1==1) {//$resultado == $valorSucesso
        require_once APPPATH.'vendor/autoload.php';
        require_once('mpesa/Client.php');
        $apiKey = "8631-dbe2-7b57-689f";
        $version = 2; // API version
        $pin = "JtrdxddfvbKJtrdxddfvbK1";
        $block_io = new \BlockIo\Client ($apiKey, $pin, $version);
        //-----------------------------------------------------------------------------
/*
            error_reporting(0);
            ini_set('display_errors', 0);
            
            $montante = ($valormzn - ($valormzn * 0.07)) - 76;
            $valorEnvio = ($montante / 76) / $valorbtc;
            $valorEnvio = $valorEnvio - $taxa;





$valorMeticalResultante = ($valormetical - ($valormetical * 0.07 )) - 76;
        $taxa = $valormetical - $valorMeticalResultante;
       // $valorbtc = (($valorMeticalResultante / 76 / btcdolar);

*/

        $endereco = $_SESSION['formularioVenda']['address'];
        strval($endereco);
            //strval($valorEnvio);  

        if ($valormzn <= 1000) {
          $TaxaEnvioRedeBtc = 0.00001050;
        }else{
          if ($valormzn > 1000 && $valormzn <= 3000 ) {
            $TaxaEnvioRedeBtc = 0.00007000;
          }else{
            if ($valormzn > 3000) {
              $TaxaEnvioRedeBtc = 0.00008270;
            }
          }
        }

        

/*

        //------------------------Gravar taxas----------------------------------------
        $taxa_gm = ($valormzn - ($valormzn * 0.07 )) - 35;

        $dataCompra = date("Y-m-d H:i:s");
        $data['email'] = $_SESSION['loginpasso']['email'];
        $data['valormzn'] = $_SESSION['formularioVenda']['metical'];
        $data['valorbtc']= $_SESSION['formularioVenda']['valor'];
        $data['taxa_rede']= $TaxaEnvioRedeBtc;
        $data['taxa_gm'] = $taxa_gm;
        $data['data'] = $dataCompra;

        $this->db->insert('taxas', $data);
        //-----------------------------------------------------------------------------


        $TaxaEnvioRedeBtc = number_format($TaxaEnvioRedeBtc, 8, '.', "");

        $getbalance = $block_io->get_balance();

        //$Preparar = $block_io->prepare_transaction(array('amounts' => '0.0002', 'to_addresses' => 'mkHS9ne12qx9pS9VojpwU5xtRd4T7X7ZUt'));

        $Preparar = $block_io->prepare_transaction(array('amounts' =>$valorbtc, 'to_addresses' =>$endereco, 'priority' => 'custom', 'custom_network_fee' => $TaxaEnvioRedeBtc));



        $Sumarizar = $block_io->summarize_prepared_transaction($Preparar);

        $Criar = $block_io->create_and_sign_transaction($Preparar);

        $Submeter = $block_io->submit_transaction(array('transaction_data' => $Criar));


        

        var_dump($getbalance); 
        echo "<p>"; 

        echo "<p>"; 
        var_dump($Preparar); 

        echo "<p>Sumarizar<p>";
        var_dump ($Sumarizar);

        echo "<p>Criar<p>";
        var_dump ($Criar);

        echo "<p>Submeter<p>";
        var_dump ($Submeter); 

*/
            redirect('home');





 /*



  $notification = $block_io->create_notification(array('type' => 'address', 'address' => '2N134SdCx4N3ptckmN8UikwwaQYobmo8ERf', 'url' => 'http://gmixertest-env.eba-bynuwdm4.us-east-2.elasticbeanstalk.com'));

  $listaNoitificacoes = $block_io->list_notifications();
  echo "Notificaoes de Balanco:";
  var_dump ($notification);
  echo "<p>";
  echo "Lista de Notificaoes:";
  var_dump($listaNoitificacoes);


   */     

}else{

 $CompraInvalida = $_SESSION['msnmpesa'] = "<div class='alert alert-danger'> Ocorreu um Erro no Processamento!";
 redirect('spasso');
}
}
public function enviarV(){


 return redirect('home');
}

public function enviarC(){

 return redirect('home');
}

}
