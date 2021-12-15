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
//-----------------------------------------------------------------------------

        error_reporting(0);
        ini_set('display_errors', 0);

        $endereco = $_SESSION['formularioVenda']['address'];
        strval($endereco); 

/*
        if ($valormzn <= 1000) {
          $TaxaEnvioRedeBtc = 0.0000105;
        }else{
          if ($valormzn > 1000 && $valormzn <= 3000 ) {
            $TaxaEnvioRedeBtc = 0.00007000;
          }else{
            if ($valormzn > 3000) {
              $TaxaEnvioRedeBtc = 0.00008270;
            }
          }
        }
*/
        require_once APPPATH.'vendor/tatumio/tatum-php/src/Tatum.php';
        $Tatum = new Tatum\Tatum();

        $body = array(
          '', 
          array(
            'privateKeys' => array(
              'cVGFsdmB6ybzTLVc91v4khbez5BH3GEZrHRWJB87B8kbbbZrcE6Y', 
            ), 
            'addresses' => array(
              'muGQ9HP6rctDrfXqc5ecBctxWLhCQUXEPj',
            ),
          ),

          array(
            'fee' => 0.0001,
            'addresses' => array(
              array('address' => $endereco, 'value' => $valorbtc),
            )
          )
        );

        echo "<textarea>".$Tatum->prepareSignedBitcoinTransaction($body)."</textarea>";
        echo $Tatum->sendBitcoinTransaction($body);





        //------------------------Gravar taxas----------------------------------------
        $lpercentagem = floatval(0.36);
        $lfixo = intval(35);

        $valormzn = $_SESSION['formularioVenda']['metical'];
        $taxa_gm = ($valormzn - ($valormzn * $lpercentagem )) - $lfixo;
        $taxa_gm = $valormzn - $taxa_gm;

        $dataCompra = date("Y-m-d H:i:s");
        $data['email'] = $_SESSION['loginpasso']['email'];
        $data['valormzn'] = $valormzn;
        $data['valorbtc'] = $_SESSION['formularioVenda']['valor'];
        $data['taxa_rede'] = floatval(0.0001);
        $data['taxa_gm'] = $taxa_gm;
        $data['data'] = $dataCompra;

        $this->db->insert('taxas', $data);
        //-----------------------------------------------------------------------------

        redirect('transacoes');

      }else{
        $reverter = $MpesaTest->reversal($valormzn, $idTransacao,'T12344C', '11114');
        $CompraInvalida = $_SESSION['msnmpesa'] = "<div class='alert alert-danger'> Ocorreu um Erro no Processamento!";
        redirect('spasso');
      }
    }

    public function xtaxas(){
      $lpercentagem = floatval(0.36);
      $lfixo = intval(35);
      $TaxaEnvioRedeBtc = floatval(0.0001);

      $valormzn = $_SESSION['formularioVenda']['metical'];
      $taxa_gm = ($valormzn - ($valormzn * $lpercentagem )) - $lfixo;
      $taxa_gm = $valormzn - $taxa_gm;

      $dataCompra = date("Y-m-d H:i:s");
      $data['email'] = $_SESSION['loginpasso']['email'];
      $data['valormzn'] = $valormzn;
      $data['valorbtc']= $_SESSION['formularioVenda']['valor'];
      $data['taxa_rede']= $TaxaEnvioRedeBtc;
      $data['taxa_gm'] = $taxa_gm;
      $data['data'] = $dataCompra;

      $this->db->insert('taxas', $data);
    }


  }
