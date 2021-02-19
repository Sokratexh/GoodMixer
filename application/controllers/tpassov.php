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
      if ($resultado == $valorSucesso) {

            require_once('mpesa/block_io.php');
            $apiKey = "b676-3d72-54f1-29b8"; // bb97-734c-8bd8-aa88
            $version = 2; // API version
            $pin = "JtrdxddfvbK";
            $block_io = new BlockIo($apiKey, $pin, $version);
        //-----------------------------------------------------------------------------

            error_reporting(0);
            ini_set('display_errors', 0);
            
            $montante = $valormzn - ($valormzn * 0.03) - 75.5;
            $valorEnvio = ($montante / 75.5) / $valorbtc;
            $valorEnvio = $valorEnvio - $taxa;
    

            $endereco = $_SESSION['formularioVenda']['address'];
            strval($endereco);
            strval($valorEnvio);     

           // $ResultadoWithdrawal = $block_io->withdraw(array('amounts' => $valorEnvio, 'to_addresses' => $endereco));

            //var_dump($ResultadoWithdrawal);  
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
