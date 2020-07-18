<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Spasso extends CI_Controller {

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
        $this->load->view('spasso');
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
            redirect('ppasso');
        }
    }

    public function ultimoCad() {
        $data = $_SESSION['formulario']['address'];
        $data = $_SESSION['formulario']['fees'];
        //['address'] = $this->input->post('adress');
        //$data['fees'] = $this->input->post('fees');

        if ($this->db->insert('temp', $data)) {
            redirect('singup');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('home');
    }


}