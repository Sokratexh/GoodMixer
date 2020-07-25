<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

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
        $this->load->view('includes/navBarlogin');
        $this->load->view('includes/footer');
        $this->load->view('login');
    }

    public function logar() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $_SESSION['email'];

        $this->db->where('email', $email);
        $this->db->where('password', $password);
        $data['cadusuario'] = $this->db->get('cadusuario')->result();
        $_SESSION['loginpasso'] = $_POST;



        if (count($data['cadusuario']) == 1) {
            $dados['email'] = $data['cadusuario'][0]->nome;
            $dados['password'] = $data['cadusuario'][0]->IdCadastro;
            $dados['logado'] = true;
            $this->session->set_userdata($dados);
            redirect('ppasso');
            $this->session->set_flashdata('msg',"Email enviado com sucesso!");
            $this->session->set_flashdata('msg_class','alert_sucess');

            
        } else {

           $this->session->set_flashdata('msg',"Email enviado com sucesso!");
           $this->session->set_flashdata('msg_class','alert_sucess');

           $_SESSION['msn'] = "<div class='alert alert-danger'> E-mail ou senha invalido!";
           redirect('login');
       }
   }

}
