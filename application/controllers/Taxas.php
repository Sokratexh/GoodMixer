<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Taxas extends CI_Controller {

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
        $this->load->view('includes/header');
        $this->load->view('includes/navBarlogout');
        $this->load->view('Taxas');
        $this->xtaxas();
    }

    public function xtaxas(){
        //$taxa_gm = ($valormzn - ($valormzn * 0.07 )) - 35;

        $dataCompra = date("Y-m-d H:i:s");
        $data['email'] ='aa2@aa.com'; //$_SESSION['loginpasso']['email'];
        $data['valormzn'] = '2100'; // $_SESSION['formularioVenda']['metical'];
        $data['valorbtc']= '0.00123'; //$_SESSION['formularioVenda']['valor'];
        $data['taxa_rede']= '0.003'; //$TaxaEnvioRedeBtc;
        $data['taxa_gm'] = '4909';//$taxa_gm;
        $data['data'] = $dataCompra;

        $this->db->insert('taxas', $data);
    }

}
