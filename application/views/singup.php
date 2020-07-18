<div class="espaco1"></div>
<div class="container">
    <form method="post" action="<?php base_url(); ?>singup/cadastrar">
        <div class="form-row justify-content-center">
            <div class="form-group col-md-6">
                <label for="inputEmail4">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Good@exemplo.com">
            </div>
        </div>
        <div class="form-row justify-content-center">
            <div class="form-group col-md-6">
                <label for="inputPassword4">Password</label>
                <input type="password" class="form-control mb-2" id="password" name="password" placeholder="Password">
            </div>
        </div>
        <div class="form-row justify-content-center">
            <div class="form-group col-md-6">
                <label for="inputPassword4">Repita o Password</label>
                <input type="password" class="form-control mb-2" id="password" name="password" placeholder="Password">
            </div>
        </div>
        <div class="form-row align-items-center justify-content-center">
            <div class="col-md-3">
                <label for="inlineFormInput">Nome</label>
                <input type="text" class="form-control mb-2" id="nome" name="nome" placeholder="Jane Doe">
            </div>
            <div class="col-md-3">
                <label  for="inlineFormInputGroup">Telefone</label>
                <div class="input-group mb-2">
                    <div class="input-group-prepend">
                        <div class="input-group-text">+258</div>
                        <input type="text" class="form-contro mb-20" id="telefone" name="telefone" placeholder="Vodacom">
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <hr>
                <button type="submit" class="btn btn-info btn-block">Continuar</button>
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
                <a>GoodMixer 2019</a>
            </div>
        </div>
    </div>
    <!-- Footer Links -->
</footer>
</body>
</html>