<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Singup extends CI_Controller {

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
        $this->load->view('singup');
    }

    public function cadastrar() {

        $this->load->library('form_validation');
        $this->load->helper('form');
        $this->form_validation->set_rules('email','email','required');

        if ($this->form_validation->run() == False) {
          // redirect('singup');
            $this->index();

        }else{

          //$newAddress = "https://block.io/api/v2/get_new_address/?api_key=93c8-5ad9-085c-ea70";
            //$novoEndereco = file_get_contents($newAddress);
            //$jsonEndereco = json_decode($novoEndereco, true);
           // $listarEndereco = $jsonEndereco['data']['address'];

            $data['email'] = $this->input->post('email');
            $data['password'] = $this->input->post('password');
            $data['nome'] = $this->input->post('nome');
            $data['telefone'] = $this->input->post('telefone');
            //$data['enderecoBlockIo'] = $listarEndereco;
            
            if ($this->db->insert('cadusuario', $data)) {
              redirect('login');

          }
      }
  }




}
