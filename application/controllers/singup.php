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

        //$contarBd = $this->db->count_all('cadusuario');
        //$contarBd += 2;

        $curl = curl_init();

        curl_setopt_array($curl, [
          CURLOPT_URL => "https://api-eu1.tatum.io/v3/offchain/account/61c187468fab9b623277c578/address?",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "POST",
          CURLOPT_HTTPHEADER => [
            "x-api-key: 276342f0-363d-457a-97a2-a5d53ce61823"
        ],
    ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
          echo "cURL Error #:" . $err;
      } else {
            /*
            echo $response;
            echo "<hr>";
            print_r($response);
            echo "<hr>";
           */

            $tel = $this->input->post('telefone');
            $isValid = preg_match('/^((84|85)\d{7})$/', $tel);
            if ($isValid) {
                $telefone = $tel;
            }
 
            $testex = json_decode($response, true);
            $enderecoT = $testex['address'];

            $password =  $this->input->post('password');
            $passwordhased = password_hash($password, PASSWORD_DEFAULT);

            $dataCadastro = date("Y-m-d H:i:s");
            $data['email'] = $this->input->post('email');
            $data['password'] = $passwordhased;
            $data['nome'] = $this->input->post('nome');
            $data['telefone'] = $telefone;
            $data['enderecoBlockIo'] = $enderecoT;
            $data['dataCadastro'] = $dataCadastro;

            if ($this->db->insert('cadusuario', $data)) {
              redirect('login'); 

          }else{

           $CadInvalido = $_SESSION['msncad'] = "<div class='alert alert-danger'> Erro ao Cadastrar!". $err;
           redirect('singup');

       }
   }

}
}