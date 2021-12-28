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
                <input type="text" class="form-contro mb-20" id="telefone" name="telefone" pattern="8[4-5]{1}\d{7}" placeholder="" required="" oninvalid="this.setCustomValidity('Verifique se digitou corretamente o número de telefone')" oninput="setCustomValidity('')">
              </div>
            </div>
          </div>
          <div class="col-md-4 ml-3">
            <hr>
            <button type="submit" id="btx" class="btn btn-info btn-block" disabled  onclick="dec()" onclick="blockB()">Efectuar pedido!</button>
            <hr>
          </div>
        </div>  
      </form>
      <div class="lead col-10 mt-3  mx-auto justify-content-center">
        <div class="lead ml-5">Após Efectuar o pedido, verifique a tela do seu telefone e conclua a transação.</div>
        <div class="col-md-4 lead mb-1 mx-auto justify-content-center" id="countdown"></div>
        <?php 
        error_reporting(0);
        ini_set('display_errors', 0);
        $CadInvalido = $_SESSION['msnmpesa'];
        strval($CadInvalido);
        echo $CadInvalido;
        ?>
      </div>
    </div>
  </div>
</div>
<script>
  function dec() {
    var teste1 = document.getElementById('telefone').value;

    if (!teste1 && !teste1.value) {
      console.log(teste1);
    }else{
      var inputVal = 120;
      var seconds = inputVal, $seconds = document.querySelector('#countdown');
      (function countdown() {
       $seconds.textContent = 'Aguarde: ' + seconds + ' Segundo' + (seconds == 1 ?  '' :  's')
       if(seconds --> 0) setTimeout(countdown, 1000)
     })();
 }
}

function blockB(){
setTimeout(function(){ 
     //disable the button with id="submitbutton"
     document.getElementById('btx').disabled = true;
    }, 90);
}
</script>
<footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
  <!-- Footer Links -->
  <div class="container mt-2">
    <div class="col-md-12">
      <div class="text-center mb-1">
        <a>GoodMixer 2021</a>
      </div>
    </div>
  </div>
</footer>
</script>
</body>
</html>
