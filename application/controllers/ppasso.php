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
        $address = strval($address);
        strval($valorbtc);
        //redirect('tpasso');

//--------------------Calculo da Taxa e envio------------------------------
        //require_once APPPATH.'vendor/autoload.php';
        //require_once('mpesa/Client.php');

        $curl = curl_init();

        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api-eu1.tatum.io/v3/security/address/$address",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_HTTPHEADER => [
            "x-api-key: 1539f184-7e96-4af6-990a-6904abcd18b2"
        ],
    ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        $EstadoEndereco = json_decode($response, true);
        $status = $EstadoEndereco['status'];
        $status = strval($status);
      
      if ($status == "valid") {
        redirect('tpasso');
    }else{
        $EnderecoInvalido = $_SESSION['msnEnd'] = "<div class='alert alert-danger'> Endereço inválido!";
        redirect('ppasso');
    }
    
    if ($err) {
          echo "cURL Error #:" . $err;
        } 
}

public function logout() {
   $this->session->sess_destroy();
   redirect('home');
}

}
