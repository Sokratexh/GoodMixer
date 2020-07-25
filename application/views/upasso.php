<div class="espaco1"></div>
<div class="container">
    <form method="post" action="<?php base_url();?>upasso/cad_envio">
        <div class="form-row justify-content-center">
            <div class="form-group col-md-6">
                <label for="inputEmail4"><strong>Conta Mpesa</strong></label>
                <input type="number" class="form-control" id="telefone" name="telefone" placeholder="Telefone (Vodacom)">
            </div>
        </div>
                      
        <div class="row justify-content-center">
            <div class="col-md-6">
                <hr>
                <button type="submit" class="btn btn-info btn-block" onclick="location.href = 'tpassov';">Continuar</button>
                <hr>
                
            </div> 
        </div>
    </form>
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
</body>
</html>