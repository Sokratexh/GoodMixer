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
        $data['valormzn'] = $_SESSION['formularioVenda']['fees'];
        $data['valorbtc']= $_SESSION['formularioVenda']['valor'];

        redirect('tpasso');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('home');
    }

}
