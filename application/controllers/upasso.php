<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Upasso extends CI_Controller {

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
    public function index() {
        $this->load->view('includes/header');
        $this->load->view('includes/navBar');
        $this->load->view('Upasso');
    }

    public function cad_Envio() {
        $_SESSION['ultimopasso'] = $_POST;
        $email = $this->session->email;
        $data['nome'] = $email;
        $data['email'] = $email;
        $data['valor'] = $this->input->post(0);
        $data['telefone'] = $this->input->post('telefone');

        if ($this->db->insert('cad_Envio', $data)) {
            redirect('tpassov');
        }
    }
    
}
