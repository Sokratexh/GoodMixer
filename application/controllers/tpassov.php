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
        // $this->verificar_sessao();
        //  $this->load->database();
        //$this->db->where('idCadastro', '1');
        //$dados['pedidos'] = $this->db->insert_id()->result();
        //$dados['cadusuario'] = $this->db->get('cadusuario')->result();
      $this->load->view('includes/header');
      $this->load->view('includes/navBarlogout');
      $this->load->view('tpassov');
    }

    public function logar() {
      $email = $this->input->post('email');
      $password = $this->input->post('password');

      $this->db->where('email', $email);
      $this->db->where('password', $password);
      $data['cadusuario'] = $this->db->get('cadusuario')->result();

      if (count($data['cadusuario']) == 1) {
        $dados['email'] = $data['cadusuario'][0]->nome;
        $dados['password'] = $data['cadusuario'][0]->IdCadastro;
        $dados['logado'] = true;
        $this->session->set_userdata($dados);
        redirect('tpasso');
      }
    }


    public function enviarCompra(){
      $_SESSION['ultimopasso'] = $_POST;
      $data['valormzn'] = $_SESSION['formulario']['fees'];
      $data['valorbtc']= $_SESSION['formulario']['valor'];
      $data['endereco']= $_SESSION['formulario']['address'];
      $data['telefone'] = $_SESSION['ultimopasso']['telefone'];
      $data['email'] = $_SESSION['loginpasso']['email'];

      $this->db->insert('UltimoCadCompra', $data);
      $this->mpesaC2B();
       // $this->enviarC();


    }

    public function mpesaC2B(){
      $valormzn = $_SESSION['formulario']['fees'];
      $telefone = $_SESSION['ultimopasso']['telefone'];
      $stelefone = strval($telefone);

      include("mpesa/Transaction.php"); 

      $MpesaTest = new Transaction();
      $Rsl = $MpesaTest->c2b($valormzn, $stelefone,'T12344C', '11114');

      $response_data = json_decode($Rsl);
      print_r($response_data);
      $user_data = $response_data->output_ThirdPartyReference;


      $stdInstance = json_decode($Rsl);
      echo "<p>Resultado: ". $stdInstance->output_ResponseCode . PHP_EOL;
      $resultado = $stdInstance->output_ResponseCode;
      $valorSucesso = "INS-0";

      if ($resultado == $valorSucesso) {

        echo "<p>*******Valido*******";
        require_once('mpesa/block_io.php');
            $apiKey = "8e65-430b-128d-6ac8"; // bb97-734c-8bd8-aa88
            $version = 2; // API version
            $pin = "JtrdxddfvbK";
            $block_io = new BlockIo($apiKey, $pin, $version);

     //  $getbalance = $block_io->get_balance();

//        var_dump($getbalance); 

       // $this->enviarC(); 
            echo "<p> Teste!";
        //-----------------------------------------------------------------------------
        //$newAddress = $block_io->get_new_address();
            $getbalance = $block_io->get_balance();

  //$ResultWithdrawal = $block_io->withdraw(array('amounts' => '0.00213329', 'to_addresses' => 'mv4rnyY3Su5gjcDNzbMLKBQkBicCtHUtFB'));

            $balancehistory = $block_io->get_address_balance(array('type' => 'sent'));


  //var_dump($newAddress);  
            var_dump($getbalance); 
            echo "<p>"; 
  //var_dump($ResultWithdrawal);  
            echo "<p>"; 
            var_dump($balancehistory);  




 /*



  $notification = $block_io->create_notification(array('type' => 'address', 'address' => '2N134SdCx4N3ptckmN8UikwwaQYobmo8ERf', 'url' => 'http://gmixertest-env.eba-bynuwdm4.us-east-2.elasticbeanstalk.com'));

  $listaNoitificacoes = $block_io->list_notifications();
  echo "Notificaoes de Balanco:";
  var_dump ($notification);
  echo "<p>";
  echo "Lista de Notificaoes:";
  var_dump($listaNoitificacoes);


   */     

}
}
public function enviarV(){


 return redirect('home');
}

public function enviarC(){

 return redirect('home');
}

}
