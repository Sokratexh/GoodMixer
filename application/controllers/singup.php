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

        $contarBd = $this->db->count_all('cadusuario');
        $contarBd += 2;

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api-eu1.tatum.io/v3/bitcoin/address/tpubDF5wWioN9zXSBRJYCa3ZppyYpcQAtzhw4VvZALizfoU4WdxPT6gf3GwqgQdTVYUkpFxjGJExaMCZTnhrQFc6rtPdi6XBMtcoXYqxY7VeA4B/$contarBd",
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

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            /*
            echo $response;
            echo "<hr>";
            print_r($response);
            echo "<hr>";
            */

            $testex = json_decode($response, true);
            $enderecoT = $testex['address'];

            $password =  $this->input->post('password');
            $passwordhased = password_hash($password, PASSWORD_DEFAULT);

            $dataCadastro = date("Y-m-d H:i:s");
            $data['email'] = $this->input->post('email');
            $data['password'] = $passwordhased;
            $data['nome'] = $this->input->post('nome');
            $data['telefone'] = $this->input->post('telefone');
            $data['enderecoBlockIo'] = $enderecoT;
            $data['dataCadastro'] = $dataCadastro;

            if ($this->db->insert('cadusuario', $data)) {
              redirect('login'); 

          }else{

           $CadInvalido = $_SESSION['msncad'] = "<div class='alert alert-danger'> Erro ao Cadastrar!";
           redirect('singup');

       }
   }

}
}