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
      //$this->mpesaC2B();
      
    }

    public function mpesaC2B(){
      $valormzn = $_SESSION['formularioVenda']['metical'];
      $telefone = $_SESSION['ultimopasso']['telefone'];
      $valorbtc = $_SESSION['formularioVenda']['valor'];
      $stelefone = strval($telefone);

      include("mpesa/Transaction.php"); 

      $MpesaTest = new Transaction();
      $Rsl = $MpesaTest->c2b($valormzn, '258'.$stelefone,'T12344C', '11114');

      $stdInstance = json_decode($Rsl);
      //echo "<p>Resultado: ". $stdInstance->output_ResponseCode . PHP_EOL;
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
//-----------------------------------------------------------------------------

        error_reporting(0);
        ini_set('display_errors', 0);

        $endereco = $_SESSION['formularioVenda']['address'];
        strval($endereco); 

        require_once APPPATH.'vendor/tatumio/tatum-php/src/Tatum.php';
        $Tatum = new Tatum\Tatum();

        $body = array(
          '', 
          array(
            'privateKeys' => array(
              'L4w4og9nPDkCmfWYwE2iXMStGkTQyFYKEsTnFAkKJQRcHyPqrV1S', 
            ), 
            'addresses' => array(
              '1DGPpvZMQ9ugszb64bgy8QqiAiscmkWX68',
            ),
          ),

          array(
            'fee' => 0.0001,
            'addresses' => array(
              array('address' => $endereco, 'value' => $valorbtc),
            )
          )
        );

        $Tatum->prepareSignedBitcoinTransaction($body);
        $Tatum->sendBitcoinTransaction($body);
        
        //------------------------Gravar taxas----------------------------------------
        $lpercentagem = floatval(0.20);
        $lfixo = intval(35);
        
        $taxa_gm = ($valormzn - ($valormzn * $lpercentagem )) - $lfixo;
        $taxa_gm = $valormzn - $taxa_gm;

        $dataCompra = date("Y-m-d H:i:s");
        $dados['email'] = $_SESSION['loginpasso']['email'];
        $dados['valormzn'] = $valormzn;
        $dados['valorbtc'] = $_SESSION['formularioVenda']['valor'];
        $dados['taxa_rede'] = floatval(0.0001);
        $dados['taxa_gm'] = $taxa_gm;
        $dados['data'] = $dataCompra;
        $dados['endereco'] = $endereco;

        $this->db->insert('taxas', $dados);
        //-----------------------------------------------------------------------------


        redirect('transacoes');

      }else{
        $reverter = $MpesaTest->reversal($valormzn, $idTransacao,'T12344C', '11114');
        $CompraInvalida = $_SESSION['msnmpesa'] = "<div class='alert alert-danger'> Ocorreu um Erro no Processamento! ";
        redirect('spasso');
      }

    }
  }