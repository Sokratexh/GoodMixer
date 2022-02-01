<div class="espaco"></div>
<div class="container ">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="lead">Vender (Btc-Mzn)<hr></div>
      <form method="post" action="<?php base_url();?>ppassov/gravarVar">
        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="texto5 mt-5 mb-1 lead"><label><strong>Envie fundos para o endereço abaixo. VALOR MÍNIMO: 0.0003</strong></label></div>
            <div class="input-group mb-3">
              <input type="text" class="form-control" value="<?php
              $email = $_SESSION['loginpasso']['email'];
              $query = $this->db->get_where('cadusuario', array('email' => $email));
              foreach ($query->result() as $value) 
              $endereco = $value->enderecoBlockIo;
              echo($endereco); 
              ?>" placeholder="Bitcoin address" aria-label="Recipient's username" aria-describedby="basic-addon2" id="address" name="address" onkeydown="return false;" required="">
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button"  onclick="myFunction()">Copiar</button>
              </div>
            </div>
          </div>
          <div class="col-md-4 mt-5 ml-5">
            <hr>
            <button type="submit" class="btn btn-primary  btn-block btn-group-sm btn-info" >Continuar</button>
            <hr>
          </div>
        </div>  
      </form>
      <div class="lead col-12 mt-3  mx-auto justify-content-center">
        <div class="lead ml-5">As transações de venda podem ser efectuadas a qualquer momento, mas o envio será efeito no período das 18h as 6h após uma revisão feita pela equipe.</div>
      </div>
    </div>
  </div>
</div>

<footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
  <!-- Footer Links -->
  <div class="container mt-2">
    <div class="col-md-12">
      <div class="text-center mb-1">
        <a>GoodMixer 2022</a>
      </div>
    </div>
  </div>
  <!-- Footer Links -->
</footer>
<script >
  function myFunction() {
    var copyText = document.getElementById("address");
    copyText.select();
    copyText.setSelectionRange(0, 99999);
    document.execCommand("copy");
  //alert("Copied the text: " + copyText.value);
} 
</script>
</body>
</html>