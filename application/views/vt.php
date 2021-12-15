<div class="espaco1"></div>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="lead"><h1>BTC-MZN</h1><hr></div>
      <div class="card mx-auto mt-5" style="width: 44rem;">
        <div class="card-header">
          <div class="row">
            <div class="col-md-4 text-left ml-4">Data</div>
            <div class="col-md-3 text-center mr-4">Quantia</div>
            <div class=" col-md-4 text-center ml-2">Confirmações</div>
          </div>
          <thead>
            <tr>
            </thead>
          </div>
          <ul class="list-group list-group-flush">
            <?php
            $i=0;
            $email = $_SESSION['loginpasso']['email'];
            $query = $this->db->order_by("dataCompra", "DESC")->get_where('ultimocadcompra');
            foreach ($query->result() as $value): 
              if ($i==10)break; 
              $i++;
              ?>
              <div class="row">
                <div class="col-md-4 text-center mt-3 ml-3"><?php echo $value->dataCompra; ?></div>
                <div class="col-md-3 text-center mt-3 ml-3" ><?php echo $value->valorbtc; ?></div>
                <div class="col-md-4 text-center mt-3 ml-3"><a href="chain.so/<?php echo $value->endereco;?>">so.chain</a></div>
              </div>
            </ul>
          <?php endforeach; ?>
        </div>
<!-------------------------------Segundo Card------------------------------------------->
<div class="justify-content-center mt-5"><h1>MZN-BTC</h1><hr></div>
<div class="card mx-auto mt-5" style="width: 64rem;">
        <div class="card-header">
          <div class="row">
            <div class="col-md-3 text-left ml-4">Data</div>
            <div class="col-md-2 text-center mr-4">Email</div>
            <div class=" col-md-2 text-center ml-2">Valor Btc</div>
            <div class=" col-md-2 text-center ml-2">Valor mzn</div>
            <div class=" col-md-2 text-center ml-2">Taxa</div>
          </div>
          <thead>
            <tr>
            </thead>
          </div>
          <ul class="list-group list-group-flush">
            <?php
            $i=0;
            
            $query = $this->db->order_by("data", "DESC")->get_where('taxas');
            foreach ($query->result() as $value): 
              if ($i==10)break; 
              $i++;
              ?>
              <div class="row">
                <div class="col-md-3 text-center mt-3 ml-3"><?php echo $value->data; ?></div>
                <div class="col-md-2 text-center mt-3 ml-3"><?php echo $value->email; ?></div>
                <div class="col-md-2 text-center mt-3 ml-3" ><?php echo $value->valorbtc; ?></div>
                <div class="col-md-2 text-center mt-3 ml-3" ><?php echo $value->valormzn; ?></div>
                <div class="col-md-2 text-center mt-3 ml-3"><?php echo $value->taxa_gm; ?></div>
              </div>
            </ul>
          <?php endforeach; ?>
        </tr>
        </div>



      </div>
    </div>
  </div>
  <div class="mb-5"></div>
<!--
  <footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
    <div class="container mt-2">
      <div class="col-md-12">
        <div class="text-center mb-1">
          <a>GoodMixer 2020</a>
        </div>
      </div>
    </div>
  </footer>
-->
</body>
</html>