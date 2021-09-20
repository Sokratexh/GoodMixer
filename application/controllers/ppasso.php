<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Ppasso extends CI_Controller {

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
        $this->load->view('ppasso');
    }

    public function armazenar() {

        $_SESSION['formularioVenda'] = $_POST;
        $data['address'] = $_SESSION['formularioVenda']['address'];
        $data['valormzn'] = $_SESSION['formularioVenda']['metical'];
        $data['valorbtc']= $_SESSION['formularioVenda']['valor'];
        $address = $_SESSION['formularioVenda']['address'];
        $valormzn = $_SESSION['formularioVenda']['metical'];
        $valorbtc = $_SESSION['formularioVenda']['valor'];
        strval($address);
        strval($valorbtc);
        redirect('tpasso');

//--------------------Calculo da Taxa e envio------------------------------

       $VerificarEndereco = "https://block.io/api/v2/is_valid_address/?api_key=8631-dbe2-7b57-689f&address=$address";

        $Estado =  file_get_contents($VerificarEndereco);
        $jsonEstado = json_decode($Estado, true);
        $EstadoEndereco = $jsonEstado['data']['is_valid'];

         if ($EstadoEndereco == true) {
            redirect('tpasso');
        }else{
            $EnderecoInvalido = $_SESSION['msn'] = "<div class='alert alert-danger'> Endereço inválido!";
           redirect('ppasso');
       }

         /*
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

        $TaxaEnvioRedeBtc = number_format($TaxaEnvioRedeBtc, 8, '.', "");
        */
        
        /*  require_once('mpesa/block_io.php');
            $apiKey = "8e65-430b-128d-6ac8"; // bb97-734c-8bd8-aa88 // Main btc: b676-3d72-54f1-29b8
            $version = 2; // API version
            $pin = "JtrdxddfvbK";
            $block_io = new BlockIo($apiKey, $pin, $version);

            $custom_fee = "https://block.io/api/v2/get_network_fee_estimate/?api_key=$apiKey&amounts=$valorbtc&to_addresses=$address&priority=custom&custom_network_fee=$TaxaEnvioRedeBtc";
          
         
            $TaxaRede = file_get_contents($custom_fee);
            $jsonTaxaRede = json_decode($TaxaRede, true);
            $MostrarTaxaRede = $jsonTaxaRede['data']['estimated_network_fee'];
        */

           // redirect('tpasso');
        }

        public function logout() {
            $this->session->sess_destroy();
            redirect('home');
        }

    }
