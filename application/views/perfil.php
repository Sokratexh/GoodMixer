<div class="espaco1"></div>
<div class="container">
 <form method="post" action="<?php base_url(); ?>singup/cadastrar">
    <div class="form-row justify-content-center">
        <div class="form-group col-md-6">
           <?php
           $this->load->library('form_validation');
           echo validation_errors("<div class='alert alert-danger'>","</div>");
           ?>
           <label for="inputEmail4">Email</label>
           <input type="email" class="form-control" id="email" name="email" placeholder="Good@exemplo.com" required="" oninvalid="this.setCustomValidity('Verifique se digitou corretamente o email')" oninput="setCustomValidity('')">
       </div>
   </div>
   <div class="form-row justify-content-center">
    <div class="form-group col-md-6">
        <label for="inputPassword4">Password</label>
        <input type="password" class="form-control mb-2" id="password" name="password" placeholder="Password" required>
    </div>
</div>
<div class="form-row justify-content-center">
    <div class="form-group col-md-6">
        <label for="inputPassword4">Repita o Password</label>
        <input type="password" class="form-control mb-2" id="confirm_password" name="password" placeholder="Password" required>
    </div>
</div>
<div class="form-row align-items-center justify-content-center">
    <div class="col-md-3">
        <label for="inlineFormInput">Nome</label>
        <input type="text" class="form-control mb-2" id="nome" name="nome" pattern="^[a-zA-Z][a-zA-Z0-9-_\.]{1,20}$" placeholder="Jane Doe" required="" oninvalid="this.setCustomValidity('Verifique se digitou corretamente o nome')" oninput="setCustomValidity('')">
    </div>
    <div class="col-md-3">
        <label  for="inlineFormInputGroup">Telefone</label>
        <div class="input-group mb-2">
            <div class="input-group-prepend">
                <div class="input-group-text">+258</div>
                <input type="text" class="form-contro mb-20" id="telefone" name="telefone" pattern="8[4-5]{1}\d{7}" placeholder=" Vodacom (Conta Mpesa)" required="" oninvalid="this.setCustomValidity('Verifique se digitou corretamente o número de telefone')" oninput="setCustomValidity('')">
            </div>
        </div>
    </div>
</div>
<div class="row justify-content-center">
    <div class="col-md-6">
        <hr>
        <button type="submit" class="btn btn-info btn-block" disabled>Gravar alterações</button>
        <hr>
    </div> 
</div>
</form>
<div class="lead col-7 mt-3  mx-auto justify-content-center">
    <?php 
    error_reporting(0);
    ini_set('display_errors', 0);
    $CadInvalido = $_SESSION['msncad'];
    strval($CadInvalido);
    echo $CadInvalido;
    ?>
</div>
</div>

<footer class="navbar fixed-bottom navbar-expand-lg text-white"  style="background-color: #1282A2">
    <div class="container mt-2">
        <div class="col-md-12">
            <div class="text-center mb-1">
                <a>GoodMixer 2021</a>
            </div>
        </div>
    </div>
</footer>
<script >
    var password = document.getElementById("password")
    , confirm_password = document.getElementById("confirm_password");

    function validatePassword(){
      if(password.value != confirm_password.value) {
        confirm_password.setCustomValidity("Senha diferente");
    } else {
        confirm_password.setCustomValidity('');
    }
}

password.onchange = validatePassword;
confirm_password.onkeyup = validatePassword;
</script>
</body>
</html>