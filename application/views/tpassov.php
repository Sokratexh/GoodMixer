<div class="espaco">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="lead">Detalhes da transação<hr></div>
        <div class="text-center josefin">
          <label><h5>Detalhes da transação</h5></label>

        </div>
               <!-- <div class="text-center mt-5">
                    <strong>QR code  
                    </strong>
                </div>
              -->
              <?php

            //$endereco = $_SESSION['formulario']['address'];
           // $valormzn = $_SESSION['formulario']['fees'];
            //$valorbtc = $_SESSION['formulario']['valor'];
            //$telefone = $_SESSION['']['telefone'];
              $email = $_SESSION['loginpasso']['email'];

              $query = $this->db->get_where('cadusuario', array('email' => $email));
              
              foreach ($query->result() as $value) 
                $telefone = $value->telefone;
                $endereco = $value->enderecoBlockIo;
                $nome = $value->nome;
              ?>
              <div class="detalhes mt-4">
                <p> <strong>Nome:</strong> <?php echo ($nome); ?></p>
                <p> <strong>Email:</strong> <?php echo ($email); ?></p>
                <p> <strong>Telefone:</strong> <?php echo ($telefone); ?></p>
                
              </div>
              <div class="d-flex justify-content-center mt-5">
                <div class="col-md-4">
                  <button type="button" id="btx" class="btn btn-primary btn-block   btn-group-sm btn-info"  onclick="location.href = '<?php base_url();?>Tpassov/enviarV';">Efectuar pedido!</button>
                </div>
              </div>
            </div>
          </div>


        </div>
      </div>
    </div>

    <footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
      <!-- Footer Links -->
      <div class="container mt-2">
        <div class="col-md-12">
          <div class="text-center mb-1">
            <a>GoodMixer 2020</a>
          </div>
        </div>
      </div>
      <!-- Footer Links -->
    </footer>
    <script>
      $('#btx').on('click', function(){

        Swal.fire({
          icon: 'success',
          title: 'Bad!',
          text: '!Pedido Submetido Com Sucesso!',

        })

      })

    </script>
    <body>
      </html>

