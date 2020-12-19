<div class="espaco1"></div>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="lead">Comprar (Mzn-Btc)<hr></div>
      <form method="post" action="<?php base_url();?>tpassov/enviarCompra">
        <div class="row justify-content-center">
          <div class="col-4">
            <label  for="inlineFormInputGroup">Telefone</label>
            <div class="input-group mb-2">
              <div class="input-group-prepend">
                <div class="input-group-text">+258</div>
                <input type="text" class="form-contro mb-20" id="telefone" name="telefone" pattern="84\d{7}" placeholder="" required="" oninvalid="this.setCustomValidity('Verifique se digitou corretamente o número de telefone')" oninput="setCustomValidity('')">
              </div>
            </div>
          </div>
          <div class="col-md-4 ml-3">
            <hr>
            <button type="submit" id="btx" class="btn btn-info btn-block">Efectuar pedido!</button>
            <hr>
          </div>
        </div>  
      </form>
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
</footer>
</script>
</body>
</html>
