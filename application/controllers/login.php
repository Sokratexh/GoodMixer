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
    public function verificar_sessao() {
        if ($this->session->userdata('logado') == true) {
            redirect('ppasso');
        }
    }

    public function index() {
        $this->verificar_sessao();
        $this->load->view('includes/header');
        $this->load->view('includes/navBarlogin');
        $this->load->view('includes/footer');
        $this->load->view('login');
    }

    public function logar() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
      //  $_SESSION['email'];

       // $query = $this->db->query('SELECT email FROM cadusuario LIMIT 1');
        $query = $this->db->get_where('cadusuario ', array('email' => $email));
        $row = $query->row_array();

        echo $row['password'];
        echo "<hr>";
        var_dump($row);
        echo "<hr>";

        if ($email && password_verify($password, $row['password'])){
            //echo "Valid ID!";
            //echo "<hr>";
            $_SESSION['loginpasso'] = $_POST;
            $dados['nome'] = $row['nome'];
            $dados['id'] = $row['id'][0];
            $dados['logado'] = true;
            $this->session->set_userdata($dados);
            redirect('ppasso');
        } else {
             $loginInvalido = $_SESSION['msn'] = "<div class='alert alert-danger'> E-mail ou senha inválido!";
             redirect('login');;
        }

 }

}