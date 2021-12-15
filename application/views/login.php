<div class="espaco1 mt-5">
  <div class="container">
    <form method="post" action="<?php base_url(); ?>login/logar">
      <div class="text-center text-info josefin">
        <h3>GoodMixer</h3>
      </div>
      <div class="row justify-content-center mt-3">
        <div class="card  card-columns mx-auto d-flex justify-content-center col-4" style="width: 21rem;">
          <div class="card-body mt-3">
            <input type="email" class="form-control mb-3" id="email" name="email" placeholder="Email" required>
            <input type="password" class="form-control mb-5" id="password" name="password" placeholder="Palavra-Passe" required> 
            <button type="submit" class="btn btn-info btn-block mb-3" id="btx">Sign in</button>
            <div class="justify-content-center">Não tens uma conta?<a class="pacifico text-info" href="singup"> Regista-te</a></div>
          </div>
        </div>
      </div>
      <div class="lead col-5 mt-3  mx-auto justify-content-center">
        <?php 
        error_reporting(0);
        ini_set('display_errors', 0);
        $loginInvalido = $_SESSION['msn'];
        strval($loginInvalido);
        echo $loginInvalido;
        ?>
      </div>
    </form>
  </div>
</div> 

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
<script>

</script>
</body>
</html>