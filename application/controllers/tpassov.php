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
        // $this->verificar_sessao();
        //  $this->load->database();
        //$this->db->where('idCadastro', '1');
        //$dados['pedidos'] = $this->db->insert_id()->result();
        //$dados['cadusuario'] = $this->db->get('cadusuario')->result();
        $this->load->view('includes/header');
        $this->load->view('includes/navBarlogout');
        $this->load->view('tpassov');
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
            redirect('tpasso');
        }
    }


    public function enviarCompra(){
        $data['valormzn'] = $_SESSION['formulario']['fees'];
        $data['valorbtc']= $_SESSION['formulario']['valor'];
        $data['endereco']= $_SESSION['formulario']['address'];
       // $data['telefone'] = $_SESSION['ultimopasso']['telefone'];
        $data['email'] = $_SESSION['loginpasso']['email'];

        $this->db->insert('UltimoCadCompra', $data);
        $this->enviarC();


    }

    public function enviarVenda(){
        $data['valormzn'] = $_SESSION['formulario']['fees'];
        $data['valorbtc']= $_SESSION['formulario']['valor'];
        $data['endereco']= $_SESSION['formulario']['address'];
        $data['telefone'] = $_SESSION['ultimopasso']['telefone'];
        $data['email'] = $_SESSION['loginpasso']['email'];

        $this->db->insert('UltimoCadVenda', $data);
        $this->enviarV();


    }

    
    public function enviarV(){
     $data = $_SESSION['formulario']['address'];
     $data = $_SESSION['formulario']['fees'];
     $email = $_SESSION['loginpasso']['email'];
     $endereco = $_SESSION['formulario']['address'];
     $valormzn = $_SESSION['formulario']['fees'];
     $valorbtc = $_SESSION['formulario']['valor'];
     $telefone = $_SESSION['ultimopasso']['telefone'];


     $to = "criptostuffs@gmail.com";
     $subject = ("Novo Pedido Venda");
     $message = "Endereco: $endereco -- valorMetical: $valormzn -- Valorbtc$valorbtc -- Telefone: $telefone -- Email: $email";

     $from = "finemix0@gmail.com";

     $config['protocol'] = 'smtp';
     $config['smtp_host'] = 'ssl://smtp.gmail.com';
     $config['smtp_port'] = '465';
     $config['smtp_timeout'] = '60';

     $config['smtp_user'] = 'finemix0@gmail.com';
     $config['smtp_pass'] = 'orlandoran42';

     $config['charset'] = 'utf-8';
     $config['newline'] = "\r\n";
     $config['mailtype'] = 'html';
     $config['validation'] = TRUE;

     $this->email->initialize($config);
     $this->email->set_mailtype("html");
     $this->email->from($from);
     $this->email->to($to);
     $this->email->subject($subject);
     $this->email->message($message);
     $this->email->send();

     $this->session->set_flashdata('msg',"Email enviado com sucesso!");
     $this->session->set_flashdata('msg_class','alert_sucess');
     return redirect('home');
 }

 public function enviarC(){
     $data = $_SESSION['formulario']['address'];
     $data = $_SESSION['formulario']['fees'];
     $email = $_SESSION['loginpasso']['email'];
     $endereco = $_SESSION['formulario']['address'];
     $valormzn = $_SESSION['formulario']['fees'];
     $valorbtc = $_SESSION['formulario']['valor'];
     $telefone = $_SESSION['ultimopasso']['telefone'];


     $to = "criptostuffs@gmail.com";
     $subject = ("Novo Pedido Compra");
     $message = "Endereco: $endereco -- valorMetical: $valormzn -- Valorbtc$valorbtc -- Telefone: $telefone -- Email: $email";

     $from = "finemix0@gmail.com";

     $config['protocol'] = 'smtp';
     $config['smtp_host'] = 'ssl://smtp.gmail.com';
     $config['smtp_port'] = '465';
     $config['smtp_timeout'] = '60';

     $config['smtp_user'] = 'finemix0@gmail.com';
     $config['smtp_pass'] = 'orlandoran42';

     $config['charset'] = 'utf-8';
     $config['newline'] = "\r\n";
     $config['mailtype'] = 'html';
     $config['validation'] = TRUE;

     $this->email->initialize($config);
     $this->email->set_mailtype("html");
     $this->email->from($from);
     $this->email->to($to);
     $this->email->subject($subject);
     $this->email->message($message);
     $this->email->send();

     $this->session->set_flashdata('msg',"Email enviado com sucesso!");
     $this->session->set_flashdata('msg_class','alert_sucess');
     return redirect('home');
 }

}
