<div class="espaco1"></div>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="lead">Transações<hr></div>
      <div class="card mx-auto mt-5" style="width: 44rem;">
        <div class="card-header">
          <div class="row">
            <div class="col-4 ml-4 ">Data da transação</div>
            <div class="col-3 ml-3">Quantia</div>
            <div class=" col-4 ml-3 ">Confirmações</div>
          </div>
          <thead>
            <tr>
            </thead>
          </div>
          <ul class="list-group list-group-flush">
            <?php
            $i=0;
            $email = $_SESSION['loginpasso']['email'];
            $query = $this->db->order_by("data", "DESC")->get_where('taxas', array('email' => $email));
            foreach ($query->result() as $value): 
              if ($i==5)break; 
              $i++;
              ?>
              <div class="row">
                <div class="col-md-4  mt-3 ml-5"><?php echo $value->data; ?></div>
                <div class="col-md-3  mt-3 " ><?php echo $value->valorbtc; ?></div>
                <div class="col-md-4  mt-3 ml-1"><a href="" onclick = "novoEndereco()">Sochain</a>
                  <script>
                    function novoEndereco() {
                      window.open('https://chain.so/address/BTCTEST/<?php echo $value->endereco; ?>', '_balnk')
                    }
                  </script>

                </div>
              </div>
            </ul>
          <?php endforeach; ?>
          <div class="mt-2"></div>
        </div>
      </div>
    </div>
  </div>

  <footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
    <div class="container mt-2">
      <div class="col-md-12">
        <div class="text-center mb-1">
          <a>GoodMixer 2020</a>
        </div>
      </div>
    </div>
  </footer>
</body>
</html>